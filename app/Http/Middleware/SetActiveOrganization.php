<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetActiveOrganization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!empty(auser())) {
            // If user loses access to the organization chooses available organization randomly
            if (!auser()->organizations->contains('id', auser()->active_organization_id)) {
                $random_org = auser()->organizations()
                    ->inRandomOrder()->pluck('organizations.id')->first();
                auser()->active_organization_id = $random_org ?? 1;
                auser()->save();
                if (auser()->type == 'clientend' && !auser()->organizations->contains('id', auser()->active_organization_id)) {
                    auser()->active_organization_id = null;
                    auser()->save();
                }
            }
            session()->put(['active_organization_id' => auser()->active_organization_id]);
        }

        return $next($request);
    }
}
