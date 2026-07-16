<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Candidate;
use App\Models\TestTemplate;
use App\Models\Evaluator;
use App\Models\Submission;
use Tests\TestCase;

class AssessmentTest extends TestCase
{
    use RefreshDatabase;

    private $candidate;
    private $candidate2;
    private $candidate3;
    private $template;
    private $evaluator;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Template context
        $this->template = TestTemplate::create([
            'title' => 'Senior Backend Developer Assessment',
            'target_role' => 'Laravel Developer',
            'instructions' => 'Build an organic recruitment API'
        ]);

        // 2. Setup All Candidates in Database
        $this->candidate = Candidate::create([
            'full_name' => 'Alex Mercer',
            'email' => 'alex.mercer.dev@example.com',
            'access_key' => 'candidate-sandbox-token-xyz'
        ]);

        $this->candidate2 = Candidate::create([
            'full_name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'access_key' => 'token-john-sandbox-456'
        ]);

        $this->candidate3 = Candidate::create([
            'full_name' => 'Sarah Connor',
            'email' => 'sarah.c@example.com',
            'access_key' => 'token-sarah-elite-789'
        ]);

        // 3. Setup Evaluator with a Fixed TOKEN for testing
        $this->evaluator = Evaluator::create([
            'id' => '01a2b3c4-4567-89ab-cdef-0123456789ab',
            'work_email' => 'evaluator.core@example.com',
            'password' => bcrypt('securepass123'),
            'access_level' => 'reviewer'
        ]);
    }

    // 1. Missing Token Auth Test
    public function test_candidate_endpoint_requires_valid_bearer_access_key()
    {
        $response = $this->getJson('/api/assessments/brief');
        $response->assertStatus(401);
    }

    // 2. Input Validation Test
    public function test_submission_fails_on_corrupt_payload_validation()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer candidate-sandbox-token-xyz'
        ])->postJson('/api/assessments/submit', [
            'test_template_id' => $this->template->id,
            'github_url' => 'corrupt-string-data', 
            'duration_minutes' => -45 
        ]);

        $response->assertStatus(422);
    }

    // 3. Duplicate Submission Test
    public function test_system_blocks_duplicate_candidate_submissions()
    {
        $payload = [
            'test_template_id' => $this->template->id,
            'github_url' => 'https://github.com/sandbox-user/recruitment-repo',
            'attachment_path' => null,
            'duration_minutes' => 180
        ];

        $this->withHeaders(['Authorization' => 'Bearer candidate-sandbox-token-xyz'])->postJson('/api/assessments/submit', $payload);
        
        // Second block layer trigger conflict
        $response = $this->withHeaders(['Authorization' => 'Bearer candidate-sandbox-token-xyz'])->postJson('/api/assessments/submit', $payload);

        $response->assertStatus(409); 
    }

    // 4. Evaluator Review Test
    public function test_authorized_evaluator_can_record_scores()
    {
        $submission = Submission::create([
            'candidate_id' => $this->candidate->id,
            'test_template_id' => $this->template->id,
            'github_url' => 'https://github.com/sandbox-user/recruitment-repo',
            'duration_minutes' => 120
        ]);

        $response = $this->postJson("/api/reviewer/submissions/{$submission->id}/review", [
            'score_given' => 92,
            'final_decision' => 'accepted',
            'internal_notes' => 'Code looks clean and professional.',
            'evaluator_id' => $this->evaluator->id
        ]);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'review_status' => 'accepted'
        ]);
    }

    // 5. Audit Logging Test
    public function test_successful_task_submission_triggers_audit_telemetry()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer candidate-sandbox-token-xyz'
        ])->postJson('/api/assessments/submit', [
            'test_template_id' => $this->template->id,
            'github_url' => 'https://github.com/sandbox-user/recruitment-repo',
            'attachment_path' => null,
            'duration_minutes' => 120
        ]);

        $response->assertStatus(201); 

        $this->assertDatabaseHas('audit_logs', [
            'event_type' => 'SUBMISSION_CREATED',
            'actor_id' => $this->candidate->id,
            'actor_type' => 'candidate'
        ]);
    }
}