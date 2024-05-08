<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\Region;

class WorldController extends Controller
{
    public function index()
    {
        return response()->json(world_get_json_data());
    }

    public function countries()
    {
        $countries = Country::with('regions')
            ->orderBy('name', 'asc')->get();
        
        return response()->json($countries);
    }

    public function stateByCountry($country)
    {
        $regions = Region::where('country_id', intval($country))->get();
        return response()->json($regions);
    }

    public function cityByStateAndCountry($country, $state)
    {
        $cities = City::where('region_id', $state)->get();
        return response()->json($cities);
    }
}
