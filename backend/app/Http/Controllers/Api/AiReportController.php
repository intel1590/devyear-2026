<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiReport;
use App\Services\AnalyticsService;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Throwable;

class AiReportController extends Controller
{
    public function show(Request $request) { $year = $request->integer('year', 2026); return AiReport::where('year', $year)->first() ?? response()->json(['message' => 'No report generated yet.'], 404); }
    public function generate(Request $request, AnalyticsService $analytics, GeminiService $gemini)
    {
        $year = $request->validate(['year' => 'nullable|integer|between:2000,2100'])['year'] ?? 2026;
        try {
            $result = $gemini->generate($analytics->build($year));
            $saved = AiReport::updateOrCreate(['year' => $year], ['content' => $result['report'], 'model' => $result['model']]);
            return response()->json($saved);
        } catch (Throwable $e) { report($e); return response()->json(['message' => 'AI report generation failed. Check the server-side Gemini configuration and try again.'], 502); }
    }
}
