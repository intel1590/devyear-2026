<?php

namespace App\Services;

use App\Models\Commit;
use App\Models\LearningRecord;
use App\Models\Milestone;
use App\Models\Repository;
use Illuminate\Support\Carbon;

class AnalyticsService
{
    public function build(int $year): array
    {
        $commits = Commit::with('repository')->whereBetween('committed_at', ["$year-01-01 00:00:00", "$year-12-31 23:59:59"])->get();
        $repositories = Repository::whereYear('created_at_github', $year)->orWhereYear('pushed_at_github', $year)->orderByDesc('pushed_at_github')->get();
        $months = [];
        for ($m = 1; $m <= 12; $m++) $months[] = ['month' => Carbon::create($year, $m, 1)->format('M'), 'commits' => 0];
        foreach ($commits as $commit) { $index = (int) $commit->committed_at->format('n') - 1; $months[$index]['commits']++; }
        $languages = Repository::whereNotNull('language')->where(function ($q) use ($year) { $q->whereYear('created_at_github', $year)->orWhereYear('pushed_at_github', $year); })->selectRaw('language, COUNT(*) as total')->groupBy('language')->orderByDesc('total')->limit(8)->get()->map(fn($r) => ['language' => $r->language, 'repositories' => $r->total])->values();
        $milestones = Milestone::whereYear('occurred_on', $year)->orderBy('occurred_on')->get();
        $learning = LearningRecord::whereYear('learned_on', $year)->orderBy('learned_on')->get();
        return [
            'year' => $year, 'total_commits' => $commits->count(), 'active_days' => $commits->pluck('committed_at')->map(fn($d) => $d->toDateString())->unique()->count(),
            'repositories' => $repositories->count(), 'repository_stars' => $repositories->sum('stars'), 'months' => $months,
            'languages' => $languages, 'top_repositories' => $repositories->take(10)->map(fn($r) => ['name' => $r->full_name, 'language' => $r->language, 'stars' => $r->stars, 'url' => $r->html_url])->values(),
            'milestones' => $milestones, 'learning_records' => $learning,
        ];
    }
}
