<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Http\Controllers\StaffController;

$staff = User::where('role','Stylist')->first();
if (!$staff) {
    echo "No stylist found\n";
    exit;
}

echo "Before: staff id={$staff->id}, name={$staff->name}, is_active={$staff->is_active}\n";

// Lock the staff
$staff->is_active = false;
$staff->save();

$controller = new StaffController();
$response = $controller->statistics();
$data = json_decode($response->content(), true);

echo "After locking - active_percentage: " . ($data['data']['active_percentage'] ?? 'N/A') . "%\n";

// Re-enable for cleanup
$staff->is_active = true;
$staff->save();
$response2 = $controller->statistics();
$data2 = json_decode($response2->content(), true);

echo "After unlocking - active_percentage: " . ($data2['data']['active_percentage'] ?? 'N/A') . "%\n";
