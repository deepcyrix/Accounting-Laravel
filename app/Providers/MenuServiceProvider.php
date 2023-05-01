<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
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
        // get all data from menu.json file
        $topNavMenuJson = file_get_contents(base_path('resources/json-data/menus/deep-horizontal-menu.json'));
        $topNavMenuData = json_decode($topNavMenuJson);
        $leftSidebarMenuJson = file_get_contents(base_path('resources/json-data/menus/deep-vertical-menu.json'));

        $primeccUrl = config('solarflow.primecc_url');
        $leftSidebarMenuJson = str_replace('{PRIMECC_URL}', $primeccUrl, $leftSidebarMenuJson);

        $leftSidebarMenuData = json_decode($leftSidebarMenuJson);

        // share all menuData to all the views
        \View::share('menuData', [$topNavMenuData, $leftSidebarMenuData]);
    }
}
