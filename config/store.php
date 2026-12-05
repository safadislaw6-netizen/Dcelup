<?php

return [
    'name' => env('STORE_NAME', "Outlet Pusat D'Celup Chicken Crispy"),
    'maps_url' => env('STORE_MAPS_URL', "https://www.google.com/maps/search/?api=1&query=D%27Celup+Chicken+Crispy"),
    'latitude' => (float) env('STORE_LATITUDE', -7.816500),
    'longitude' => (float) env('STORE_LONGITUDE', 110.382200),
    'free_shipping_radius_km' => (float) env('STORE_FREE_SHIPPING_RADIUS_KM', 2.0),
    'extra_shipping_fee_per_km' => (float) env('STORE_EXTRA_SHIPPING_FEE_PER_KM', 3000),
];
