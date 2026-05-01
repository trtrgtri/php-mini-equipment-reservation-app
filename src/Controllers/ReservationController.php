<?php

namespace App\Controllers;

use App\Support\Response;

class ReservationController
{
    public function store(array $equipments, array $config): void
    {
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $contentType = $headers['Content-Type'] ?? $headers['content-type'] ?? ($_SERVER['CONTENT_TYPE'] ?? '');

        if (!str_contains(strtolower($contentType), 'application/json')) {
            Response::json(415, [
                'error' => 'Unsupported Media Type',
                'message' => 'Content-Type must be application/json'
            ]);
        }

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            Response::json(400, [
                'error' => 'Bad Request',
                'message' => 'Invalid JSON body'
            ]);
        }

        $equipmentId = $payload['equipment_id'] ?? null;
        $userName = trim($payload['user_name'] ?? '');
        $email = trim($payload['email'] ?? '');
        $date = trim($payload['date'] ?? '');
        $quantity = (int) ($payload['quantity'] ?? 0);

        if (!$equipmentId || $userName === '' || $date === '' || $quantity <= 0) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'equipment_id, user_name, date, quantity are required and must be valid'
            ]);
        }

        if ($quantity > $config['app']['max_equipment_per_reservation']) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Quantity exceeds allowed registration limit per request'
            ]);
        }

        $selectedEquipment = null;
        foreach ($equipments as $equipment) {
            if ((string)$equipment['id'] === (string)$equipmentId) {
                $selectedEquipment = $equipment;
                break;
            }
        }

        if (!$selectedEquipment) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Selected equipment does not exist'
            ]);
        }

        if ($selectedEquipment['available_quantity'] < $quantity) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Not enough equipments available'
            ]);
        }

        $reservationId = 'RES-' . time();

        Response::json(201, [
            'message' => 'Reservation created successfully',
            'data' => [
                'reservation_id' => $reservationId,
                'user_name' => $userName,
                'email' => $email,
                'equipment_id' => $equipmentId,
                'quantity' => $quantity,
                'date' => $date
            ]
        ], [
            'Location' => '/reservations/' . $reservationId
        ]);
    }

    public function options(): void
    {
        Response::json(204, [], [
            'Allow' => 'POST, OPTIONS',
            'Access-Control-Allow-Methods' => 'POST, OPTIONS'
        ]);
    }
}