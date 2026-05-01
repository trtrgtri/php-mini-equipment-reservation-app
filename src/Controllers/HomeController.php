<?php

namespace App\Controllers;

class HomeController
{
    public function index(array $config, array $equipments): array
    {
        return [
            'title' => 'Mini Equipment Reservation App',
            'app_name' => $config['app']['name'],
            'facility_department' => $config['app']['facility_department'],
            'app_env' => $config['app']['env'],
            'app_debug' => $config['app']['debug'] ? 'true' : 'false',
            'equipments' => $equipments
        ];
    }
}