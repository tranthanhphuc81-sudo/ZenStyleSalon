<?php
/**
 * Test Contact Message System
 * 
 * This script tests:
 * 1. Public contact form submission (POST /api/contact)
 * 2. Admin fetching contact messages (GET /api/contacts)
 */

echo "=== Testing Contact Message System ===\n\n";

$baseUrl = 'http://127.0.0.1:8000/api';

// Test 1: Submit a public contact message (no auth required)
echo "📝 Test 1: Submit contact message (public endpoint)...\n";

$contactData = [
    'name' => 'Test User',
    'email' => 'testuser@example.com',
    'phone' => '0901234567',
    'message' => 'This is a test message from the public contact form.'
];

$ch = curl_init("$baseUrl/contact");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($contactData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response Code: $httpCode\n";
$data = json_decode($response, true);
echo "Response: " . print_r($data, true) . "\n";

if ($httpCode === 201) {
    echo "✅ Contact message submitted successfully!\n\n";
} else {
    echo "❌ Failed to submit contact message\n\n";
    exit(1);
}

// Test 2: Login as admin to fetch contacts
echo "🔐 Test 2: Login as admin...\n";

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
echo "✅ Admin logged in successfully!\n";
echo "Token: " . substr($token, 0, 20) . "...\n\n";

// Test 3: Fetch contact messages as admin
echo "📬 Test 3: Fetch contact messages (admin endpoint)...\n";

$ch = curl_init("$baseUrl/contacts");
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
$contactsData = json_decode($response, true);

if ($httpCode === 200) {
    echo "✅ Contact messages fetched successfully!\n";
    echo "Total contacts: " . ($contactsData['data']['total'] ?? 0) . "\n";
    
    if (!empty($contactsData['data']['data'])) {
        echo "\nLatest contact message:\n";
        $latest = $contactsData['data']['data'][0];
        echo "  - ID: {$latest['contact_id']}\n";
        echo "  - Name: {$latest['name']}\n";
        echo "  - Email: {$latest['email']}\n";
        echo "  - Status: {$latest['status']}\n";
        echo "  - Message: " . substr($latest['message'], 0, 50) . "...\n";
    }
    echo "\n✅ All tests passed!\n";
} else {
    echo "❌ Failed to fetch contact messages\n";
    echo "Response: " . print_r($contactsData, true) . "\n";
    exit(1);
}
