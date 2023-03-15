<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    // protected $namespace = 'App\Http\Controllers';

    public const HOME = '/';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    //protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                // ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                // ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));

            Route::middleware('web')
                ->group(base_path('routes/core.php'));

            Route::middleware('web')
                ->group(base_path('routes/deep.php'));

            Route::middleware('web')
                ->group(base_path('routes/deep-banking.php'));

            Route::middleware('web')
                ->group(base_path('routes/deep-funds.php'));

            Route::middleware('web')
                ->group(base_path('routes/deep-inflows.php'));

            Route::middleware('web')
                ->group(base_path('routes/deep-outflows.php'));

            Route::middleware('web')
                ->group(base_path('routes/deep-reports.php'));

            Route::middleware('web')
                ->group(base_path('routes/portal.php'));

            Route::middleware('web')
                ->group(base_path('routes/portal-banking.php'));

            Route::middleware('web')
                ->group(base_path('routes/portal-funds.php'));

            Route::middleware('web')
                ->group(base_path('routes/portal-outflows.php'));

            Route::middleware('web')
                ->group(base_path('routes/portal-inflows.php'));

            Route::middleware('web')
                ->group(base_path('routes/portal-reports.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
