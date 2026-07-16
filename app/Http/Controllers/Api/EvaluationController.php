<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Review;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        // Solved N+1 query loading by "with" 
        $query = Submission::with([
            'candidate:id,full_name,email', 
            'template:id,title,target_role', 
            'review'
        ]);

        if ($request->filled('role')) {
            $query->whereRelation('template', 'target_role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('review_status', $request->status);
        }

        $submissions = $query->latest()->paginate($request->get('per_page', 15));
        return response()->json($submissions, 200);
    }

    public function review(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'score_given' => 'required|integer|between:0,100',
            'final_decision' => 'required|string|in:accepted,rejected,under_review',
            'internal_notes' => 'nullable|string|max:1000',
            'evaluator_id' => 'required|uuid'
        ]);

        $submission = Submission::findOrFail($submissionId);

        $review = DB::transaction(function () use ($submission, $validated, $request) {
            
            $review = Review::updateOrCreate(
                ['submission_id' => $submission->id],
                [
                    'evaluator_id' => $validated['evaluator_id'],
                    'score_given' => $validated['score_given'],
                    'final_decision' => $validated['final_decision'],
                    'internal_notes' => $validated['internal_notes']
                ]
            );

            $submission->update(['review_status' => $validated['final_decision']]);

            AuditLog::create([
                'event_type' => 'SUBMISSION_REVIEWED',
                'actor_id' => $validated['evaluator_id'],
                'actor_type' => 'evaluator',
                'target_resource_id' => $submission->id,
                'meta_payload' => json_encode([
                    'score' => $review->score_given, 
                    'decision' => $review->final_decision
                ]),
                'origin_ip' => $request->ip(),
            ]);

            return $review;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Review recorded and system status synchronized.', 
            'review' => $review
        ], 200);
    }
}