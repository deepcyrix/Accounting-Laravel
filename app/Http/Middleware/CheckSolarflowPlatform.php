<?php

namespace App\Http\Middleware;

use Closure;

class CheckSolarflowPlatform
{
    public function handle($request, Closure $next)
    {

        if ($request->routeIs('login')) {
            return $next($request);
        }

        $user = $request->user();

        if (! $user) {
            // return redirect()->route('unauthorized');
            abort(403, 'Unauthorized action.');
        }

        if (!$user->organization) {
            abort(403, 'Unauthorized action.');
            // return redirect()->route('unauthorized');
        }

        $allowed = false;
        $platforms = $user->organization->platforms;
        foreach ($platforms as $platform) {
            if ($platform->alias == "solarflow") {
                $allowed = true;
                break;
            }
        }
        // foreach($user->organizations as $org){
        //     foreach ($org->platforms as $platform) {
        //         if ($platform->alias == "solarflow") {
        //             if($user->active_organization_id != $org->id){
        //                 $user->active_organization_id = $org->id;
        //                 $user->save();
        //                 setPermissionsTeamId($org->id);
        //             }
        //             $allowed = true;
        //             break;
        //         }
        //     }
        // }
        
        if (!$allowed) {
            // return redirect()->route('unauthorized');
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
