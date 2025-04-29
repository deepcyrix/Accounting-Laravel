<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\View;

class SetGuideLink
{
    public function handle($request, Closure $next, $link = null)
    {
        $latestDocVersion = config('larecipe.versions.default');

        if ($link) {
            $guideLink = url("/docs/{$latestDocVersion}/{$link}");
        } else {
            $guideLink = null; // No guide available
        }

        View::share('guideLink', $guideLink);

        return $next($request);
    }
}
