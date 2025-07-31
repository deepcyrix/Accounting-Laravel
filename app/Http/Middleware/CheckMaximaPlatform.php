<?php

namespace App\Http\Middleware;

use Auth;
use Closure;

class CheckMaximaPlatform
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = $request->user();

            if (! $user->organization) {
                abort(403, 'Unauthorized action.');
            }

            // Check if the current organization has access to Maxima
            if ($this->organizationHasMaxima($user->organization)) {
                return $next($request);
            }

            // If not, check other organizations and switch if necessary
            foreach ($user->organizations as $organization) {
                if ($this->organizationHasMaxima($organization)) {
                    if ($user->active_organization_id != $organization->id) {
                        $user->active_organization_id = $organization->id;
                        $user->save();

                        session()->flash('info', "The selected organization does not have access to the platform, so it has been switched automatically to {$organization->name}.");
                        setPermissionsTeamId($organization->id);
                        Auth::user()->refresh();
                    }

                    return $next($request);
                }
            }

            // If no organization has access to Maxima, abort with 403
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }

    /**
     * Check if the given organization has access to Maxima.
     */
    private function organizationHasMaxima($organization): bool
    {
        foreach ($organization->platforms as $platform) {
            if ($platform->alias === 'maxima') {
                return true;
            }
        }

        return false;
    }
}
