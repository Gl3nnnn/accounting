<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class LoginThrottle
{
    /**
     * Maximum number of failed login attempts before lockout.
     */
    protected int $maxAttempts = 5;

    /**
     * Lockout duration in seconds (15 minutes).
     */
    protected int $decaySeconds = 900;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'login-attempt:' . strtolower($request->input('login_name', ''));

        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            $minutes = ceil($seconds / 60);

            return back()->withErrors([
                'login_name' => "Too many login attempts. Please try again in {$minutes} minute(s).",
            ])->onlyInput('login_name');
        }

        $response = $next($request);

        // If the response is a redirect back with errors, it was a failed attempt
        if ($response->isRedirection() && session()->has('errors')) {
            RateLimiter::hit($key, $this->decaySeconds);
        } else {
            // Successful login — clear the limiter
            RateLimiter::clear($key);
        }

        return $response;
    }
}
