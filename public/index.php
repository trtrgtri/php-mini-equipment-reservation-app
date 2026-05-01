<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\EquipmentController;
use App\Controllers\HomeController;
use App\Controllers\ReservationController;
use App\Support\Env;
use App\Support\Response;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$dotenv->required(['APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL', 'FACILITY_DEPARTMENT', 'MAX_EQUIPMENT_PER_RESERVATION']);
$dotenv->required('APP_DEBUG')->isBoolean();
$dotenv->required('MAX_EQUIPMENT_PER_RESERVATION')->isInteger();

error_reporting(E_ALL);

if (in_array(Env::get('APP_ENV', 'prod'), ['dev', 'local']) && Env::bool('APP_DEBUG', false)) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', dirname(__DIR__) . '/storage/logs/php-error.log');
}

$config = require dirname(__DIR__) . '/config/app.php';
$equipments = require dirname(__DIR__) . '/src/Data/equipments.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($path === '/' && $method === 'GET') {
    $controller = new HomeController();
    $data = $controller->index($config, $equipments);
    require dirname(__DIR__) . '/views/home.php';
    exit;
}

if ($path === '/equipments' && $method === 'GET') {
    (new EquipmentController())->index($equipments);
}

if ($path === '/equipments' && $method === 'HEAD') {
    (new EquipmentController())->head();
}

if ($path === '/equipments' && !in_array($method, ['GET', 'HEAD'], true)) {
    Response::json(405, [
        'error' => 'Method Not Allowed'
    ], [
        'Allow' => 'GET, HEAD'
    ]);
}

if ($path === '/reservations' && $method === 'POST') {
    (new ReservationController())->store($equipments, $config);
}

if ($path === '/reservations' && $method === 'OPTIONS') {
    (new ReservationController())->options();
}

if ($path === '/reservations' && !in_array($method, ['POST', 'OPTIONS'], true)) {
    Response::json(405, [
        'error' => 'Method Not Allowed'
    ], [
        'Allow' => 'POST, OPTIONS'
    ]);
}

if ($path === '/health' && $method === 'GET') {
    Response::json(200, [
        'status' => 'ok',
        'app' => $config['app']['name']
    ]);
}

Response::json(404, [
    'error' => 'Not Found'
]);