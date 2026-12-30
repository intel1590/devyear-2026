<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function index(Request $request) { return Milestone::whereYear('occurred_on', $request->integer('year', 2026))->orderBy('occurred_on')->get(); }
    public function store(Request $request) { $data = $request->validate(['title' => 'required|string|max:160', 'description' => 'nullable|string|max:3000', 'category' => 'nullable|string|max:50', 'occurred_on' => 'required|date', 'url' => 'nullable|url|max:2000']); return response()->json(Milestone::create($data), 201); }
    public function destroy(Milestone $milestone) { $milestone->delete(); return response()->json(['deleted' => true]); }
}
