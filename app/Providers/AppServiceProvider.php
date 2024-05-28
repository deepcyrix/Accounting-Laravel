<?php

namespace App\Providers;

use App\Actions\Compressor\Compressor;
use App\Services\SettingsService;
use App\Utils\FakerDictionary;
use Faker\Generator;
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

        if(! app()->isProduction()) {
            app()->make(Generator::class)->addProvider(new FakerDictionary);
            // Uncomment the line below if you want to use the dictionary in your faker() helper
            // fake()->addProvider(new FakerDictionary);
        }

        $this->app->bind('compressor', function () {
            $config = config('compression');

            return new Compressor($config);
        });

        //spatie valuestore
        $this->app->singleton('valuestore', function () {
            return \Spatie\Valuestore\Valuestore::make(storage_path('app/settings.json'));
        });

        $this->app->singleton(SettingsService::class, function ($app) {
            return new SettingsService($app->make('valuestore'));
        });

        // Optionally, bind 'settings' to resolve to SettingsService for convenience
        $this->app->bind('settings', SettingsService::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

    }
}
