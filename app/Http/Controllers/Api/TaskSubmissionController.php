<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TestTemplate;
use App\Models\Submission;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class TaskSubmissionController extends Controller
{
    public function getBrief(Request $request)
    {
        $template = TestTemplate::first();
        return response()->json($template, 200);
    }

    public function submitTask(Request $request)
    {
        $candidate = $request->attributes->get('candidate');

        // Validation rules
        $validated = $request->validate([
            'test_template_id' => 'required|uuid|exists:test_templates,id',
            'github_url' => 'required_without:attachment_path|url|nullable',
            'attachment_path' => 'required_without:github_url|string|nullable',
            'duration_minutes' => 'required|integer|min:1',
            'candidate_notes' => 'nullable|string|max:5000',
            'blockers_faced' => 'nullable|string|max:5000',
        ]);

        $hasAlreadySubmitted = Submission::where('candidate_id', $candidate->id)
                            ->where('test_template_id', $validated['test_template_id'])
                            ->exists();

        if ($hasAlreadySubmitted) {
            return response()->json([
                'error' => 'Conflict: An active submission already exists for this candidate.'
            ], 409);
        }

        // Using safe keys fallback 
        $submission = Submission::create([
            'candidate_id' => $candidate->id,
            'test_template_id' => $validated['test_template_id'],
            'github_url' => $validated['github_url'] ?? null,
            'attachment_path' => $validated['attachment_path'] ?? null,
            'duration_minutes' => $validated['duration_minutes'],
            'candidate_notes' => $validated['candidate_notes'] ?? null,
            'blockers_faced' => $validated['blockers_faced'] ?? null,
        ]);

        AuditLog::create([
            'event_type' => 'SUBMISSION_CREATED',
            'actor_id' => $candidate->id,
            'actor_type' => 'candidate',
            'target_resource_id' => $submission->id,
            'meta_payload' => json_encode($submission->only(['id', 'duration_minutes'])),
            'origin_ip' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'Assessment successfully queued and submitted for review.', 
            'submission' => $submission
        ], 201);
    }
}