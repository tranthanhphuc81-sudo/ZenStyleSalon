<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\SalonCapacityController;
use Illuminate\Http\Request;

$controller = new SalonCapacityController();
$request = new Request(['date' => '2026-01-19']);
$response = $controller->dashboard($request);
$data = json_decode($response->content(), true);
print_r($data['currency_settings']);
