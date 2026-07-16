<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'error' => 'Header authorization failed. Bearer token is required to access this resource.'
            ], 401);
        }

        // Check human-style access_key
        $candidate = Candidate::where('access_key', $token)->first();

        if (!$candidate) {
            return response()->json([
                'error' => 'The provided token is either invalid or expired.'
            ], 401);
        }

        $request->attributes->set('candidate', $candidate);

        return $next($request);
    }
}