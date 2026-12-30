<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commit;
use App\Models\Repository;
use App\Services\GitHubService;
use Illuminate\Http\Request;
use Throwable;

class GitHubController extends Controller
{
    public function sync(Request $request, GitHubService $github)
    {
        $data = $request->validate(['username' => ['nullable', 'string', 'regex:/^[a-zA-Z0-9-]{1,39}$/'], 'year' => ['nullable', 'integer', 'between:2000,2100']]);
        $username = $data['username'] ?? config('services.github.username');
        if (!$username) return response()->json(['message' => 'Enter a GitHub username.'], 422);
        try { return response()->json($github->sync($username, $data['year'] ?? 2026)); }
        catch (Throwable $e) { report($e); return response()->json(['message' => 'GitHub sync failed. Check the username, token permissions, network connection, and API rate limit.'], 502); }
    }

    public function repositories() { return Repository::orderByDesc('pushed_at_github')->paginate(50); }
    public function commits(Request $request) { $year = $request->integer('year', 2026); return Commit::with('repository:id,name,full_name,html_url')->whereYear('committed_at', $year)->orderByDesc('committed_at')->paginate(50); }
}
