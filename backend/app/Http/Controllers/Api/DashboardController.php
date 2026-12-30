<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AnalyticsService $analytics)
    {
        $year = $request->integer('year', 2026);
        abort_unless($year >= 2000 && $year <= 2100, 422, 'Invalid year.');
        return response()->json($analytics->build($year));
    }
}
