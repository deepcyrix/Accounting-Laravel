<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter as RateLimiterFacade;

class ThrottlePdfGeneration
{
    public const LIMIT = 10; // 10 PDFs per minute per user

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip throttling for admins/developers
        if (auth()->check() && auth()->user()->hasAnyRole(['admin', 'developer'])) {
            return $next($request);
        }

        $key = $this->getKey($request);

        if (RateLimiterFacade::tooManyAttempts($key, self::LIMIT)) {
            return $this->buildResponse($request, $key);
        }

        RateLimiterFacade::hit($key, 60); // Reset after 60 seconds

        return $next($request);
    }

    /**
     * Get the rate limiter key for the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    private function getKey(Request $request)
    {
        $userId = auth()->id() ?? $request->ip();
        return "pdf-generation:{$userId}";
    }

    /**
     * Build the response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $key
     * @return mixed
     */
    private function buildResponse(Request $request, $key)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Too many PDF generation requests. Please wait a moment and try again.',
                'retry_after' => RateLimiterFacade::availableIn($key),
            ], 429);
        }

        return back()
            ->withErrors([
                'pdf_generation' => 'PDF generation limit exceeded. Please wait a moment and try again.',
            ]);
    }
}
