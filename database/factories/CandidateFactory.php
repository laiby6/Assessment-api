<?php

namespace Database\Factories;

use App\Models\Candidate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CandidateFactory extends Factory
{
    protected $model = Candidate::class;

    public function definition(): array
    {
      
        return [
            'full_name'  => $this->faker->name(),
            'email'      => $this->faker->unique()->safeEmail(),
            'access_key' => 'token-' . Str::random(12),
        ];
    }
}