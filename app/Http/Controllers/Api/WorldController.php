<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorldController extends Controller
{
    public function index()
    {
        return response()->json(world_get_json_data());
    }

    public function countries()
    {
        return response()->json(world_get_countries());
    }

    public function stateByCountry($country)
    {
        return response()->json(world_get_states_by_country($country));
    }

    public function cityByStateAndCountry($country, $state)
    {
        return response()->json(world_get_city_by_states_and_country($country, $state));
    }
}
