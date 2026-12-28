<?php

use App\Http\Controllers\OpsController;
use Illuminate\Support\Facades\Route;

// For hosts with no terminal and no lasting disk (Vercel).
// No session or cache here: /ops/reset must work before the tables exist.
Route::get('/ops/reset', [OpsController::class, 'reset']);

if (config('filesystems.in_database')) {
    Route::get('/storage/{path}', [OpsController::class, 'file'])->where('path', '.*');
}
