<?php
/**
 * ZenStyle Salon - API Testing Script
 * Run: php test_api.php
 * 
 * Make sure server is running: php artisan serve
 */

$baseUrl = 'http://localhost:8000/api';
$testResults = [];

function makeRequest($method, $endpoint, $data = null, $token = null) {
    global $baseUrl;
    
    $url = $baseUrl . $endpoint;
    $ch = curl_init($url);
    
    $headers = [
        'Accept: application/json',
        'Content-Type: application/json'
    ];
    
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    if ($data && in_array($method, ['POST', 'PUT', 'PATCH'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'status' => $httpCode,
        'body' => json_decode($response, true),
        'error' => $error,
        'raw' => $response
    ];
}

function testEndpoint($name, $method, $endpoint, $data = null, $token = null, $expectedStatus = 200) {
    global $testResults;
    
    echo "\n🧪 Testing: {$name}\n";
    echo "   {$method} {$endpoint}\n";
    
    $result = makeRequest($method, $endpoint, $data, $token);
    
    $success = $result['status'] == $expectedStatus;
    
    if ($success) {
        echo "   ✅ Status: {$result['status']} (Expected: {$expectedStatus})\n";
        $testResults[] = ['test' => $name, 'status' => 'PASS'];
    } else {
        echo "   ❌ Status: {$result['status']} (Expected: {$expectedStatus})\n";
        echo "   Error: " . ($result['body']['message'] ?? $result['raw']) . "\n";
        $testResults[] = ['test' => $name, 'status' => 'FAIL'];
    }
    
    return $result;
}

echo "\n";
echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║  ZenStyle Salon - API Automated Tests                   ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n";

// ========== PUBLIC ENDPOINTS ==========
echo "\n\n📌 PUBLIC ENDPOINTS (No Authentication)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

// Test 1: Get Services
testEndpoint(
    'Get All Services',
    'GET',
    '/services'
);

// Test 2: Get Products
testEndpoint(
    'Get All Products',
    'GET',
    '/products'
);

// Test 3: Get Blogs
testEndpoint(
    'Get All Blogs',
    'GET',
    '/blogs'
);

// Test 4: Get Feedbacks
testEndpoint(
    'Get All Feedbacks',
    'GET',
    '/feedbacks'
);

// ========== AUTHENTICATION ==========
echo "\n\n📌 AUTHENTICATION\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

// Test 5: Register New Client
$registerResult = testEndpoint(
    'Register New Client',
    'POST',
    '/register',
    [
        'username' => 'testclient_' . time(),
        'email' => 'test' . time() . '@example.com',
        'password' => 'password123',
        'phone_number' => '0901234567'
    ],
    null,
    201
);

$clientToken = $registerResult['body']['access_token'] ?? null;

// Test 6: Login Admin
$loginResult = testEndpoint(
    'Login as Admin',
    'POST',
    '/login',
    [
        'email' => 'admin@zenstyle.com',
        'password' => 'password123'
    ]
);

$adminToken = $loginResult['body']['access_token'] ?? null;

// Test 7: Login Stylist
$stylistLoginResult = testEndpoint(
    'Login as Stylist',
    'POST',
    '/login',
    [
        'email' => 'kim@zenstyle.com',
        'password' => 'password123'
    ]
);

$stylistToken = $stylistLoginResult['body']['access_token'] ?? null;

// ========== PROTECTED ENDPOINTS ==========
echo "\n\n📌 PROTECTED ENDPOINTS (Require Authentication)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

// Test 8: Create Service (Admin)
if ($adminToken) {
    testEndpoint(
        'Create New Service (Admin)',
        'POST',
        '/services',
        [
            'service_name' => 'Test Service ' . time(),
            'price' => 200000,
            'duration_minutes' => 45,
            'category' => 'Test Category'
        ],
        $adminToken,
        201
    );
}

// Test 9: Create Product (Admin)
if ($adminToken) {
    testEndpoint(
        'Create New Product (Admin)',
        'POST',
        '/products',
        [
            'product_name' => 'Test Product ' . time(),
            'category' => 'Hair Care',
            'stock_quantity' => 10,
            'unit_price' => 150000
        ],
        $adminToken,
        201
    );
}

// Test 10: Create Blog Post (Admin)
if ($adminToken) {
    testEndpoint(
        'Create Blog Post (Admin)',
        'POST',
        '/blogs',
        [
            'title' => 'Test Blog Post ' . time(),
            'content' => 'This is a test blog post content.'
        ],
        $adminToken,
        201
    );
}

// Test 11: Book Appointment (Client)
if ($clientToken) {
    $bookingResult = testEndpoint(
        'Book Appointment (Client)',
        'POST',
        '/booking',
        [
            'staff_id' => 2,
            'appointment_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
            'service_ids' => [1, 2]
        ],
        $clientToken,
        201
    );
}

// ========== ERROR HANDLING TESTS ==========
echo "\n\n📌 ERROR HANDLING TESTS\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

// Test 12: Unauthenticated Request
testEndpoint(
    'Access Protected Route Without Token',
    'POST',
    '/logout',
    null,
    null,
    401
);

// Test 13: Invalid Login Credentials
testEndpoint(
    'Login with Wrong Password',
    'POST',
    '/login',
    [
        'email' => 'admin@zenstyle.com',
        'password' => 'wrongpassword'
    ],
    null,
    401
);

// Test 14: Validation Error (Missing Required Fields)
if ($adminToken) {
    testEndpoint(
        'Create Service Without Required Fields',
        'POST',
        '/services',
        [
            'service_name' => 'Test'
            // Missing: price, duration_minutes
        ],
        $adminToken,
        422
    );
}

// Test 15: Logout
if ($clientToken) {
    testEndpoint(
        'Logout Client',
        'POST',
        '/logout',
        null,
        $clientToken
    );
}

// ========== SUMMARY ==========
echo "\n\n";
echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║  TEST SUMMARY                                            ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

$passed = count(array_filter($testResults, fn($r) => $r['status'] === 'PASS'));
$failed = count(array_filter($testResults, fn($r) => $r['status'] === 'FAIL'));
$total = count($testResults);

echo "Total Tests: {$total}\n";
echo "✅ Passed: {$passed}\n";
echo "❌ Failed: {$failed}\n";

if ($failed === 0) {
    echo "\n🎉 All tests passed! Your API is working correctly.\n";
} else {
    echo "\n⚠️  Some tests failed. Please check the errors above.\n";
}

echo "\n";
