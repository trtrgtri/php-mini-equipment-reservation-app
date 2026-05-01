<?php

use App\Support\Env;

return [
    'app' => [
        'name' => Env::get('APP_NAME', 'Mini Equipment Reservation'),
        'env' => Env::get('APP_ENV', 'prod'),
        'debug' => Env::bool('APP_DEBUG', false),
        'url' => Env::get('APP_URL', 'http://localhost:8000'),
        'facility_department' => Env::get('FACILITY_DEPARTMENT', 'Equipment Center'),
        'max_equipment_per_reservation' => Env::int('MAX_EQUIPMENT_PER_RESERVATION', 1),
    ],
];