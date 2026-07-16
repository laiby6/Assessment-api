<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Candidates Table
        Schema::create('candidates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('access_key', 64)->unique(); 
            $table->timestamps();
        });


        Schema::create('test_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('target_role'); 
            $table->text('instructions'); 
            $table->timestamps();
        });


        Schema::create('evaluators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('work_email')->unique(); 
            $table->string('password');
            $table->string('access_level')->default('reviewer'); 
            $table->timestamps();
        });

          //4. Submission Table
        
        Schema::create('submissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('test_template_id')->constrained('test_templates')->cascadeOnDelete(); 
            $table->string('github_url')->nullable(); 
            $table->string('attachment_path')->nullable();
            $table->integer('duration_minutes'); 
            $table->text('candidate_notes')->nullable(); 
            $table->text('blockers_faced')->nullable(); // Changed from challenges
            $table->string('review_status')->default('pending'); // Changed from status
            $table->timestamps();

            $table->unique(['candidate_id', 'test_template_id']); 
        });

        // 5. Reviews Table
        Schema::create('reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('submission_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignUuid('evaluator_id')->references('id')->on('evaluators')->cascadeOnDelete(); 
            $table->integer('score_given'); 
            $table->string('final_decision'); 
            $table->text('internal_notes')->nullable(); 
            $table->timestamps();
        });

        // 6. Audit Logs Table
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('event_type'); 
            $table->uuid('actor_id'); 
            $table->string('actor_type'); 
            $table->uuid('target_resource_id'); 
            $table->json('meta_payload')->nullable(); 
            $table->string('origin_ip')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('evaluators');
        Schema::dropIfExists('test_templates');
        Schema::dropIfExists('candidates');
    }
};