<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Marketplace Discovery Region
    |--------------------------------------------------------------------------
    | Keeps the default catalog, explore sorting, and map viewport configurable
    | so U.N.O can expand to additional cities via environment variables.
    */
    'default_location' => [
        'name' => env('UNO_DEFAULT_CITY', 'Karawang'),
        'region' => env('UNO_DEFAULT_REGION', 'Karawang, West Java, Indonesia'),
        'province' => env('UNO_DEFAULT_PROVINCE', 'Jawa Barat'),
        'latitude' => (float) env('UNO_DEFAULT_LATITUDE', -6.3061),
        'longitude' => (float) env('UNO_DEFAULT_LONGITUDE', 107.3022),
        'radius_km' => (int) env('UNO_DEFAULT_RADIUS_KM', 25),
        'zoom' => (int) env('UNO_DEFAULT_ZOOM', 12),
    ],

    /*
    |--------------------------------------------------------------------------
    | Expandable Distance Filter Options (km)
    |--------------------------------------------------------------------------
    */
    'radius_options' => [1, 5, 10, 25, 50, 100],

    /*
    |--------------------------------------------------------------------------
    | Area Keywords Prioritized on Explore When No City Filter Is Set
    |--------------------------------------------------------------------------
    */
    'priority_keywords' => [
        'karawang',
        'telukjambe',
        'klari',
        'cikampek',
        'rengasdengklok',
        'kotabaru',
    ],

    /*
    |--------------------------------------------------------------------------
    | Configurable Public Pickup Hubs (Demo & Owner Quick Presets)
    |--------------------------------------------------------------------------
    */
    'area_hubs' => [
        [
            'key' => 'karawang barat',
            'city' => 'Karawang Barat',
            'label' => 'Alun-Alun Karawang Public Hub, Karawang Barat',
            'desc' => 'Demo public pickup near Masjid Agung & Alun-Alun Karawang main plaza.',
            'lat' => -6.3054,
            'lng' => 107.2994,
            'alt_label' => 'Stasiun Karawang Plaza Hub, Karawang Barat',
            'alt_desc' => 'Demo meeting hub in front of Stasiun Karawang south parking.',
            'alt_lat' => -6.3056,
            'alt_lng' => 107.3075,
        ],
        [
            'key' => 'karawang timur',
            'city' => 'Karawang Timur',
            'label' => 'Adiarsa / Bypass Public Point, Karawang Timur',
            'desc' => 'Demo public drop-off hub near RSUD Karawang Bypass terrace.',
            'lat' => -6.3106,
            'lng' => 107.3264,
            'alt_label' => 'Terminal Klari Gateway Hub, Karawang Timur',
            'alt_desc' => 'Demo pickup lounge along Jl. Raya Kosambi, Karawang Timur.',
            'alt_lat' => -6.3228,
            'alt_lng' => 107.3335,
        ],
        [
            'key' => 'telukjambe timur',
            'city' => 'Telukjambe Timur',
            'label' => 'Resinda Park Mall Drop-Off, Telukjambe Timur',
            'desc' => 'Demo public handover at Resinda Park Mall north lobby.',
            'lat' => -6.3182,
            'lng' => 107.2848,
            'alt_label' => 'UNSIKA / Galuh Mas Hub, Telukjambe Timur',
            'alt_desc' => 'Demo campus pickup checkpoint near Galuh Mas promenade.',
            'alt_lat' => -6.3236,
            'alt_lng' => 107.2941,
        ],
        [
            'key' => 'telukjambe barat',
            'city' => 'Telukjambe Barat',
            'label' => 'Badami Interchange Public Hub, Telukjambe Barat',
            'desc' => 'Demo pickup point at Gerbang Tol Karawang Barat commercial bay.',
            'lat' => -6.3514,
            'lng' => 107.2602,
            'alt_label' => 'KIIC Commercial Gate Hub, Telukjambe Barat',
            'alt_desc' => 'Demo meeting corner at KIIC Commercial Plaza, Telukjambe Barat.',
            'alt_lat' => -6.3408,
            'alt_lng' => 107.2686,
        ],
        [
            'key' => 'klari',
            'city' => 'Klari',
            'label' => 'Kosambi Public Plaza Hub, Klari',
            'desc' => 'Demo handover checkpoint near Pasar Kosambi main entrance.',
            'lat' => -6.3422,
            'lng' => 107.3672,
            'alt_label' => 'Stasiun Kosambi Public Point, Klari',
            'alt_desc' => 'Demo pickup corner outside Stasiun Kosambi front plaza.',
            'alt_lat' => -6.3468,
            'alt_lng' => 107.3716,
        ],
        [
            'key' => 'cikampek',
            'city' => 'Cikampek',
            'label' => 'Stasiun Cikampek Main Plaza, Cikampek',
            'desc' => 'Demo public pickup at Stasiun Cikampek commuter entrance.',
            'lat' => -6.4055,
            'lng' => 107.4567,
            'alt_label' => 'Mall Cikampek Drop-Off Hub, Cikampek',
            'alt_desc' => 'Demo meeting spot near Mall Cikampek ground terrace.',
            'alt_lat' => -6.3982,
            'alt_lng' => 107.4508,
        ],
        [
            'key' => 'rengasdengklok',
            'city' => 'Rengasdengklok',
            'label' => 'Tugu Kebulatan Tekad Plaza, Rengasdengklok',
            'desc' => 'Demo public hub at Tugu Kebulatan Tekad park corner.',
            'lat' => -6.1588,
            'lng' => 107.2925,
            'alt_label' => 'Pasar Rengasdengklok Hub, Rengasdengklok',
            'alt_desc' => 'Demo handover point along Jl. Raya Proklamasi corridor.',
            'alt_lat' => -6.1642,
            'alt_lng' => 107.2981,
        ],
        [
            'key' => 'kotabaru',
            'city' => 'Kotabaru',
            'label' => 'Taman Kota Jomin Public Hub, Kotabaru',
            'desc' => 'Demo public meeting spot near Jomin traffic circle, Kotabaru.',
            'lat' => -6.4106,
            'lng' => 107.4664,
            'alt_label' => 'Pangulah Civic Corner, Kotabaru',
            'alt_desc' => 'Demo pickup point at Jl. Jend. Sudirman, Kotabaru.',
            'alt_lat' => -6.3924,
            'alt_lng' => 107.4752,
        ],
    ],
];
