<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiService
{
    public function generate(array $analytics): array
    {
        $key = config('services.gemini.key');
        if (!$key) throw new RuntimeException('GEMINI_API_KEY is not configured.');
        $model = config('services.gemini.model', 'gemini-2.5-flash');
        $prompt = "You are a careful developer-yearbook editor. Create a useful, encouraging annual developer review from the JSON data below. Do not invent facts or infer skill level, productivity, employment, or achievements beyond the supplied data. Explicitly label limitations. Return valid JSON with keys: headline (string), summary (string), highlights (array of strings), growth_areas (array of strings), lessons (array of strings), goals_for_next_year (array of strings), data_limitations (array of strings). Keep it concise and specific. DATA:\n".json_encode($analytics, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $response = Http::timeout(60)->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=".urlencode($key), [
            'contents' => [['parts' => [['text' => $prompt]]]],
            'generationConfig' => ['responseMimeType' => 'application/json', 'temperature' => 0.4],
        ]);
        if ($response->failed()) throw new RuntimeException('Gemini API error '.$response->status().': '.$response->json('error.message', 'Request failed'));
        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
        $decoded = json_decode((string) $text, true);
        if (!is_array($decoded)) throw new RuntimeException('Gemini returned an invalid JSON report.');
        return ['report' => $decoded, 'model' => $model];
    }
}
