<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PdfGenerationRateLimiter
{
    private const CACHE_KEY = 'pdf-generation:last-request-time';

    /**
     * Get the minimum interval between requests (in seconds)
     * Reads from config, defaults to 10 seconds for Cloudflare free tier
     *
     * @return float
     */
    private static function getMinInterval()
    {
        $tier = config('pdf-generation.cloudflare_browser.tier', 'free');
        return config("pdf-generation.cloudflare_browser.limits.{$tier}", 10);
    }

    /**
     * Wait if necessary before allowing PDF generation (respects rate limits)
     *
     * @param string|null $userId
     * @return float Time waited in seconds
     */
    public static function waitForAvailability($userId = null)
    {
        $key = self::getCacheKey($userId);
        $lastRequestTime = Cache::get($key);
        $now = microtime(true);
        $timeWaited = 0;
        $minInterval = self::getMinInterval();

        if ($lastRequestTime) {
            $elapsedTime = $now - $lastRequestTime;
            $requiredWait = $minInterval - $elapsedTime;

            if ($requiredWait > 0) {
                $timeWaited = $requiredWait;
                Log::info("PDF generation rate limit: waiting {$timeWaited}s before next request", [
                    'user_id' => $userId,
                    'elapsed' => $elapsedTime,
                    'required_wait' => $requiredWait,
                ]);

                // Sleep to respect the rate limit
                usleep($requiredWait * 1000000); // Convert to microseconds
            }
        }

        // Update the last request time
        Cache::put($key, microtime(true), now()->addMinutes(5));

        return $timeWaited;
    }

    /**
     * Get the cache key for rate limiting tracking
     *
     * @param string|null $userId
     * @return string
     */
    private static function getCacheKey($userId = null)
    {
        $identifier = $userId ?? auth()->id() ?? 'anonymous';
        return self::CACHE_KEY . ":{$identifier}";
    }

    /**
     * Get the next available time for a PDF request
     *
     * @param string|null $userId
     * @return float Timestamp when next request is available
     */
    public static function getNextAvailableTime($userId = null)
    {
        $key = self::getCacheKey($userId);
        $lastRequestTime = Cache::get($key);

        if (!$lastRequestTime) {
            return microtime(true);
        }

        $minInterval = self::getMinInterval();
        $nextAvailable = $lastRequestTime + $minInterval;
        return max($nextAvailable, microtime(true));
    }

    /**
     * Check if a request can be made immediately
     *
     * @param string|null $userId
     * @return bool
     */
    public static function isAvailable($userId = null)
    {
        $key = self::getCacheKey($userId);
        $lastRequestTime = Cache::get($key);

        if (!$lastRequestTime) {
            return true;
        }

        $elapsedTime = microtime(true) - $lastRequestTime;
        $minInterval = self::getMinInterval();
        return $elapsedTime >= $minInterval;
    }

    /**
     * Get seconds until next request is available
     *
     * @param string|null $userId
     * @return float Seconds to wait (0 if available now)
     */
    public static function getWaitTime($userId = null)
    {
        $key = self::getCacheKey($userId);
        $lastRequestTime = Cache::get($key);

        if (!$lastRequestTime) {
            return 0;
        }

        $elapsedTime = microtime(true) - $lastRequestTime;
        $minInterval = self::getMinInterval();
        $requiredWait = $minInterval - $elapsedTime;

        return max(0, $requiredWait);
    }
}
