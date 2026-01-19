<?php
/**
 * Test Salon Settings Management
 * 
 * This script tests:
 * 1. Get salon settings (GET /api/capacity/settings)
 * 2. Update salon settings (PUT /api/capacity/settings)
 */

echo "=== Testing Salon Settings Management ===\n\n";

$baseUrl = 'http://127.0.0.1:8000/api';

// Login as admin
echo "🔐 Logging in as admin...\n";

$loginData = [
    'email' => 'admin@zenstyle.com',
    'password' => 'admin123'
];

$ch = curl_init("$baseUrl/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$loginResponse = json_decode($response, true);

if ($httpCode !== 200 || !isset($loginResponse['access_token'])) {
    echo "❌ Admin login failed\n";
    echo "Response: " . print_r($loginResponse, true) . "\n\n";
    exit(1);
}

$token = $loginResponse['access_token'];
echo "✅ Admin logged in successfully!\n\n";

// Test 1: Get current settings
echo "📋 Test 1: Get current salon settings...\n";

$ch = curl_init("$baseUrl/capacity/settings");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    "Authorization: Bearer $token"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response Code: $httpCode\n";
$settingsData = json_decode($response, true);

if ($httpCode === 200) {
    echo "✅ Settings retrieved successfully!\n";
    echo "Current Settings:\n";
    foreach ($settingsData['current_values'] ?? [] as $key => $value) {
        echo "  - $key: $value\n";
    }
    echo "\n";
} else {
    echo "❌ Failed to get settings\n";
    echo "Response: " . print_r($settingsData, true) . "\n";
    exit(1);
}

// Test 2: Update settings
echo "✏️ Test 2: Update salon settings...\n";

$updateData = [
    'settings' => [
        [
            'key' => 'max_concurrent_appointments',
            'value' => '8'
        ],
        [
            'key' => 'max_daily_appointments',
            'value' => '50'
        ],
        [
            'key' => 'enable_capacity_check',
            'value' => 'true'
        ]
    ]
];

$ch = curl_init("$baseUrl/capacity/settings");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($updateData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    "Authorization: Bearer $token"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response Code: $httpCode\n";
$updateResponse = json_decode($response, true);

if ($httpCode === 200) {
    echo "✅ Settings updated successfully!\n";
    echo "Updated values:\n";
    foreach ($updateResponse['settings'] ?? [] as $key => $value) {
        echo "  - $key: $value\n";
    }
    echo "\n";
} else {
    echo "❌ Failed to update settings\n";
    echo "Response: " . print_r($updateResponse, true) . "\n";
    exit(1);
}

// Test 3: Verify the update
echo "🔍 Test 3: Verify updated settings...\n";

$ch = curl_init("$baseUrl/capacity/settings");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    "Authorization: Bearer $token"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$verifyData = json_decode($response, true);

if ($httpCode === 200) {
    echo "✅ Verification successful!\n";
    echo "Final Settings:\n";
    echo "  - Max Concurrent: {$verifyData['current_values']['max_concurrent_appointments']}\n";
    echo "  - Max Daily: {$verifyData['current_values']['max_daily_appointments']}\n";
    echo "  - Capacity Check: {$verifyData['current_values']['enable_capacity_check']}\n";
    
    // Check if values match
    if ($verifyData['current_values']['max_concurrent_appointments'] == 8 &&
        $verifyData['current_values']['max_daily_appointments'] == 50) {
        echo "\n✅ All tests passed! Settings are working correctly.\n";
    } else {
        echo "\n⚠️ Settings values don't match expected values\n";
    }
} else {
    echo "❌ Failed to verify settings\n";
}
