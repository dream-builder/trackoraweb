<?php

use App\Models\MapSetting;

if (!function_exists('map_config')) {

    function map_config(): array
    {
        return cache()->remember('map_settings', 3600, function () {

            $setting = MapSetting::first();

            return [
                'INIT_LAT' => $setting->InitLat ?? 23.767453114902263,
                'INIT_LNG' => $setting->InitLng ?? 90.42275676703613,
                'ZOOM' => $setting->Zoom ?? 9,
                'COUNTRY' => $setting->Country ?? 'bd',
                'MAP_SEARCH_TYPE' => $setting->MapSearchType ?? 'geocode',
                'MAP_KEY' => $setting->MapKey ?? '',
            ];
        });
    }
}
