<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

$user = User::where('role', 'Client')->first();
$service = Service::first();

if (!$user || !$service) {
    echo "Need at least one client user and one service in DB.\n";
    exit(1);
}

// Login as user
Auth::login($user);

$controller = new App\Http\Controllers\AppointmentController();

$request = new Request([
    'appointment_date' => (new DateTime('+1 day 10:00'))->format('Y-m-d H:i'),
    'service_ids' => [$service->id]
]);

$response = $controller->store($request);

echo "Status: " . $response->getStatusCode() . PHP_EOL;
echo $response->content() . PHP_EOL;