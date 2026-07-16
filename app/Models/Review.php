<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Review extends Model
{
    use HasUuids;

    protected $fillable = ['submission_id', 'evaluator_id', 'score_given', 'final_decision', 'internal_notes'];
}