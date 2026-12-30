<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json(['app' => 'DevYear API', 'health' => url('/api/health')]));
