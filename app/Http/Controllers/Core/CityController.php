<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\Region;

class CityController extends Controller
{
    public function countries()
    {
        $countries = Country::with('regions')
            ->orderBy('name', 'asc')->get();

        return response()->json($countries);
    }

    public function regions($countryId)
    {
        $country = Country::whereName($countryId)->first();
        $regions = Region::with('cities')
            ->where('country_id', $country->id)
            ->orderBy('name', 'asc')->get();

        return response()->json($regions);
    }

    public function cities($regionId)
    {
        $region = Region::whereName($regionId)->first();
        $cities = City::where('region_id', $region->id)
            ->orderBy('name', 'asc')->get();

        return response()->json($cities);
    }
}
