<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidate;
use App\Models\TestTemplate;
use App\Models\Evaluator;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Test Templates 
        $template = TestTemplate::create([
            'title' => 'Senior Backend Developer Assessment',
            'target_role' => 'Laravel Developer',
            'instructions' => 'Build an organic recruitment API using SQLite.'
        ]);

        Candidate::create([
            'full_name' => 'Alex Mercer',
            'email' => 'alex.mercer.dev@example.com',
            'access_key' => 'candidate-sandbox-token-xyz'
        ]);

        // 3. Candidate 2:
        Candidate::create([
            'full_name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'access_key' => 'token-john-sandbox-456'
        ]);

        // 4. Candidate 3: 
        Candidate::create([
            'full_name' => 'Sarah Connor',
            'email' => 'sarah.c@example.com',
            'access_key' => 'token-sarah-elite-789'
        ]);

        \App\Models\Candidate::factory()->count(30)->create();
        
        // 3. Seed Evaluator/HR User
        $evaluator = Evaluator::create([
            'id' => '01a2b3c4-4567-89ab-cdef-0123456789ab',
            'work_email' => 'evaluator.core@example.com',
            'password' => bcrypt('securepass123'),
            'access_level' => 'admin_reviewer'
        ]);

    }
}