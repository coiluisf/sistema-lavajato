<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ThrottleLoginAttempts
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 900; // 15 minutes

    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post')) {
            $key = 'login-attempts:'.$request->ip();

            if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
                return response()->json([
                    'message' => 'Muitas tentativas de login. Tente novamente em '.RateLimiter::availableIn($key).' segundos.',
                ], 429);
            }

            RateLimiter::hit($key, self::DECAY_SECONDS);
        }

        return $next($request);
    }
}
