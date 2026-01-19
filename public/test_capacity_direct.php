<?php

// Simple HTTP test - bypass Laravel to check raw PHP
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require __DIR__.'/../vendor/autoload.php';

try {
    $app = require_once __DIR__.'/../bootstrap/app.php';
    $kernel = $app->make('Illuminate\Contracts\Console\Kernel');
    $kernel->bootstrap();
    
    $controller = new App\Http\Controllers\SalonCapacityController();
    
    $date = $_GET['date'] ?? '2026-01-24';
    $duration = $_GET['duration'] ?? 60;
    
    $request = new Illuminate\Http\Request([
        'date' => $date,
        'duration' => $duration
    ]);
    
    $response = $controller->getAvailableSlots($request);
    
    http_response_code(200);
    echo $response->content();
    
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ]);
}
