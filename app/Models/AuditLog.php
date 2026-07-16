<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AuditLog extends Model
{
    use HasUuids;

    protected $fillable = ['event_type', 'actor_id', 'actor_type', 'target_resource_id', 'meta_payload', 'origin_ip'];
}