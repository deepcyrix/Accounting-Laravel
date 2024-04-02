<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\Region;
use Illuminate\Http\Request;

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
        $regions = Region::with('cities')
            ->where('country_id', $countryId)
            ->orderBy('name', 'asc')->get();
        return response()->json($regions);
    }

    public function cities($regionId)
    {
        $cities = City::where('region_id', $regionId)
            ->orderBy('name', 'asc')->get();
        return response()->json($cities);
    }
}
