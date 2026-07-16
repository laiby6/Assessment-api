<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskSubmissionController;
use App\Http\Controllers\Api\EvaluationController;

// Candidate Protected Routes with 5 req/min limit
Route::middleware(['candidate.auth', 'throttle:submissions'])->group(function () {
    Route::get('/assessments/brief', [TaskSubmissionController::class, 'getBrief']);
    Route::post('/assessments/submit', [TaskSubmissionController::class, 'submitTask']);
});

// Evaluator/HR Dashboard Routes with 60 req/min limit
Route::middleware('throttle:evaluation-api')->prefix('reviewer')->group(function () {
    Route::get('/submissions', [EvaluationController::class, 'index']);
    Route::post('/submissions/{id}/review', [EvaluationController::class, 'review']);
});