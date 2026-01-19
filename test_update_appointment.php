<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

echo "=== TESTING APPOINTMENT UPDATE ===\n\n";

// Find a client
$client = User::where('role', 'Client')->first();
if (!$client) {
    echo "❌ No client user found\n";
    exit;
}

echo "✓ Found client: {$client->name} (ID: {$client->id})\n";

// Find a pending appointment
$appointment = Appointment::where('client_id', $client->id)
    ->where('status', 'Pending')
    ->first();

if (!$appointment) {
    echo "❌ No pending appointment found for this client\n";
    echo "Creating a test appointment...\n";
    
    // Create a test appointment
    $service = \App\Models\Service::first();
    if (!$service) {
        echo "❌ No service found in database\n";
        exit;
    }
    
    $staff = User::where('role', 'Stylist')->first();
    if (!$staff) {
        $staff = User::where('role', 'Admin')->first();
    }
    
    if (!$staff) {
        echo "❌ No staff found\n";
        exit;
    }
    
    $appointment = Appointment::create([
        'client_id' => $client->id,
        'staff_id' => $staff->id,
        'appointment_date' => now()->addDays(2)->setTime(10, 0),
        'end_time' => now()->addDays(2)->setTime(11, 0),
        'total_amount' => $service->price,
        'status' => 'Pending',
        'notes' => 'Test appointment'
    ]);
    
    echo "✓ Created test appointment (ID: {$appointment->appointment_id})\n";
}

echo "\n--- Current Appointment Details ---\n";
echo "ID: {$appointment->appointment_id}\n";
echo "Date: {$appointment->appointment_date}\n";
echo "Status: {$appointment->status}\n";
echo "Client ID: {$appointment->client_id}\n";

echo "\n--- Testing Update ---\n";

// Simulate authenticated user
Auth::login($client);

// Test the update logic
$newDate = now()->addDays(3)->setTime(14, 30);
echo "New date: {$newDate}\n";

try {
    $appointment->appointment_date = $newDate;
    $appointment->end_time = (clone $newDate)->addHour();
    $appointment->save();
    
    echo "✅ Appointment updated successfully!\n";
    echo "New appointment date: {$appointment->fresh()->appointment_date}\n";
} catch (\Exception $e) {
    echo "❌ Update failed: {$e->getMessage()}\n";
}

echo "\n=== TEST COMPLETE ===\n";
