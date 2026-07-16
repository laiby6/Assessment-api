<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Submission extends Model
{
    use HasUuids;

    protected $fillable = [
        'candidate_id', 
        'test_template_id', 
        'github_url', 
        'attachment_path', 
        'duration_minutes', 
        'candidate_notes', 
        'blockers_faced', 
        'review_status'
    ];

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(TestTemplate::class, 'test_template_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}