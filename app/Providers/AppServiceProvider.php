<?php

namespace App\Providers;

use App\Actions\Compressor\Compressor;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Paginator::useBootstrapFive();

        $this->app->bind('compressor', function () {
            $config = config('compression');

            return new Compressor($config);
        });

        //spatie valuestore
        $this->app->singleton('valuestore', function () {
            return \Spatie\Valuestore\Valuestore::make(storage_path('app/settings.json'));
        });
        $values = $this->app->valuestore->all();
        $this->app->bind('settings', function () use($values) {
            return $values;
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
