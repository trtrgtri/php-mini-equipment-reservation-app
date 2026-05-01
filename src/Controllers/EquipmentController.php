<?php

namespace App\Controllers;

use App\Support\Response;

class EquipmentController
{
    public function index(array $equipments): void
    {
        Response::json(200, [
            'message' => 'Equipments list',
            'data' => $equipments
        ]);
    }

    public function head(): void
    {
        http_response_code(200);
        header('Content-Type: application/json; charset=UTF-8');
        exit;
    }
}