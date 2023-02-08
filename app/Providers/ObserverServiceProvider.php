<?php

namespace App\Providers;

use App\Observers\InflowObserver;
use App\Models\Inflows\SalesOrder;
use Illuminate\Support\ServiceProvider;

class ObserverServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        self::registerInflowObserver();
    }

    private static function registerInflowObserver()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $MODELS */
        $models = [
            SalesOrder::class,
            // ...... more models here
        ];

        foreach ($models as $model) {
            $model::observe(InflowObserver::class);
        }
    }

}
