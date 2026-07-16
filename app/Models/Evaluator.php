<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Evaluator extends Model
{
    use HasUuids;

    protected $fillable = ['work_email', 'password', 'access_level'];
}