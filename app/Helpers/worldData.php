<?php

use Illuminate\Support\Facades\File;

if (!function_exists('world_get_json_data')) {
    /**
     * Parse the world data json file as associative array.
     *
     * @return array
     */
    function world_get_json_data()
    {
        $path = resource_path('json-data/vendor/world_data.json');
        $data = json_decode(file_get_contents($path), true);

        return $data;
    }
}

if (!function_exists('world_get_countries')) {
    /**
     * Get list of countries.
     *
     * @return array
     */
    function world_get_countries()
    {
        /** @var array $data */
        $data = world_get_json_data();

        return Arr::map($data, fn ($x) => $x['name']);
    }
}

if (!function_exists('world_get_states_by_country')) {
    /**
     * Get state by country name.
     *
     * @param string $country
     * @return array
     */
    function world_get_states_by_country(string $country)
    {
        /** @var array $data */
        $data = world_get_json_data();
        $countries = array_values(Arr::where($data, fn ($x) => strtolower($x['name']) == strtolower($country)))[0];

        return $countries['states'] ?? [];
    }
}

if (!function_exists('world_get_city_by_states_and_country')) {
    /**
     * Get the city by state and country.
     *
     * @param string $country
     * @param string $state
     * @return array
     */
    function world_get_city_by_states_and_country($country, $state)
    {
        $states = world_get_states_by_country($country);
        $city = array_values(Arr::where($states, fn ($x) => strtolower($x['name']) == strtolower($state)))[0];

        return $city['cities'] ?? [];
    }
}
