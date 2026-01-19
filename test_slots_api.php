<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\SalonCapacityController;
use Illuminate\Http\Request;

echo "=== TEST AVAILABLE SLOTS API ===\n\n";

$controller = new SalonCapacityController();
$request = new Request([
    'date' => '2026-01-24',
    'duration' => 60
]);

$response = $controller->getAvailableSlots($request);
$data = json_decode($response->content(), true);

echo "Request: date={$request->date}, duration={$request->duration}\n\n";
echo "Response:\n";
echo "=========\n";
echo "Total available slots: " . $data['total_available_slots'] . "\n\n";

if ($data['total_available_slots'] == 0) {
    echo "❌ NO SLOTS AVAILABLE!\n";
    echo "This is why the frontend shows 'đầy'!\n\n";
} else {
    echo "✅ Available slots:\n";
    foreach ($data['available_slots'] as $slot) {
        echo sprintf(
            "- %s (%d stations, %d%% used)\n",
            $slot['time'],
            $slot['available_stations'],
            (int)$slot['capacity_percentage']
        );
    }
}

echo "\n\nFull JSON Response:\n";
echo json_encode($data, JSON_PRETTY_PRINT);
