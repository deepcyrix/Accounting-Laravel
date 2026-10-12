<?php

namespace App\Providers;

use App\Actions\Compressor\Compressor;
use App\Livewire\SearchSelectVault\CreateFragment\CreateVendor;
use App\Utils\FakerDictionary;
use App\Utils\FakerNumberDivisibleBy;
use Faker\Generator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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

        if (! app()->isProduction()) {
            app()->make(Generator::class)->addProvider(new FakerDictionary);
            app()->make(Generator::class)->addProvider(new FakerNumberDivisibleBy);

            // Uncomment the line below if you want to use the dictionary in your faker() helper
            // fake()->addProvider(new FakerDictionary);
        }

        $this->app->bind('compressor', function () {
            $config = config('compression');

            return new Compressor($config);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot() 
    {
        // Search-select creation fragments, addressable by their file name in
        // resources/views/livewire/search-select-vault/create-fragment/
        Livewire::component('create-vendor', CreateVendor::class);
    }
}
