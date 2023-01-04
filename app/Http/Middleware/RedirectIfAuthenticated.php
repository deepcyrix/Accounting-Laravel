<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                /**Start of custom redirect */
                $type = Auth::user()->type;
                switch ($type) {
                    case 'deepend':
                        // session()->flash('danger', 'Unauthorized Page! You do not have credentials to open the page');
                        return redirect()->route('deep.home');
                        break;
                    case 'clientend':
                        // session()->flash('danger', 'Unauthorized Page! You do not have credentials to open the page');
                        return redirect()->route('portal.home');
                        break;

                    default:
                        redirect(RouteServiceProvider::HOME);
                        break;
                }
                /**End of Custom Redirect */
            }
        }

        return $next($request);
    }
}
