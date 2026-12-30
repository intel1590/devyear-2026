<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LearningRecord;
use Illuminate\Http\Request;

class LearningRecordController extends Controller
{
    public function index(Request $request) { return LearningRecord::whereYear('learned_on', $request->integer('year', 2026))->orderBy('learned_on')->get(); }
    public function store(Request $request) { $data = $request->validate(['title' => 'required|string|max:160', 'description' => 'nullable|string|max:3000', 'technology' => 'nullable|string|max:100', 'learned_on' => 'required|date', 'resource_url' => 'nullable|url|max:2000']); return response()->json(LearningRecord::create($data), 201); }
    public function destroy(LearningRecord $learningRecord) { $learningRecord->delete(); return response()->json(['deleted' => true]); }
}
