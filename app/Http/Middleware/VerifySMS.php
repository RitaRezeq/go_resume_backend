<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class VerifySMS
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Check if the user has a verified SMS
        if (Auth::check() && Auth::user()->sms_verified_at === null) {
            return apiResponse("User is not verified", null, 403);
        }
        return $next($request);
    }
}
