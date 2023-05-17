<?

namespace App\Services;

use Cache;
use Carbon\Carbon;

class UserOnlineStatusManager
{
    public static function setUserOnlineStatus($userId)
    {
        $cacheKey = 'user-is-online-' . $userId;
        $expiresAt = now()->addMinutes(10); // Set an appropriate expiration time

        Cache::put($cacheKey, true, $expiresAt);
    }

    public static function setUserOfflineStatus($userId)
    {
        $cacheKey = 'user-is-online-' . $userId;

        Cache::forget($cacheKey);
    }

    public static function isUserOnline($userId)
    {
        $cacheKey = 'user-is-online-' . $userId;

        return Cache::has($cacheKey);
    }
}
