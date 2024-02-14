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
                foreach ($user->organizations as $organization) {
                    foreach ($organization->platforms as $platform) {
                        if ($platform->alias == 'solarflow') {
                            if ($user->active_organization_id != $organization->id) {
                                $user->active_organization_id = $organization->id;
                                $user->save();
                                session()->flash('info', "The selected organization does not have access to the platform, so it has been switched automatically to {$organization->name}.");
                                setPermissionsTeamId($organization->id);
                                Auth::user()->refresh();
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
