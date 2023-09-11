<?php

namespace App\Http\Middleware;

use Auth;
use Closure;

class CheckSolarflowPlatform
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = $request->user();

            if (!$user->organization) {
                abort(403, 'Unauthorized action.');
            }

            $allowed = false;
            $platforms = $user->organization->platforms;
            foreach ($platforms as $key => $platform) {
                if ($platform->alias == 'solarflow') {
                    $allowed = true;
                    break;
                }
            }

            if (!$allowed) {
                foreach ($user->organizations as $org) {
                    foreach ($org->platforms as $platform) {
                        if ($platform->alias == 'solarflow') {
                            if ($user->active_organization_id != $org->id) {
                                $user->active_organization_id = $org->id;
                                $user->save();
                                session()->flash('info', 'Organization has been set automatically to ' . $org->name);
                                setPermissionsTeamId($org->id);
                            }

                            $allowed = true;
                            break;
                        }
                    }
                }
            }

            if (!$allowed) {
                abort(403, 'Unauthorized action.');
            }
        }

        return $next($request);
    }
}
