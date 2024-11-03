<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class ComingSoonMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production')) {
            $allowedUsers = [
                'code.syvtec@gmail.com',
                'deep.cjc.corpuz@gmail.com',
                'c.corpuz@deepofficegroup.com',
            ];
            $allowedOrganization = explode(',', env('ALLOWED_ORGANIZATIONS', []));
            if (
                Auth::check() && Auth::user()->hasRole(['Administrator']) || 
                in_array(Auth::user()->email, $allowedUsers) ||
                in_array(Auth::user()->organization->name, $allowedOrganization)
            ) {
                return $next($request);
            }

            // Otherwise, redirect to "Coming Soon" page
            return redirect()->route('coming-soon');
        }
        return $next($request);
    }
}
