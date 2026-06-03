<?php

echo "Testing Palace Planner API...\n\n";

// Function to make HTTP requests
function makeRequest($url, $method = 'GET', $data = null, $headers = []) {
    $context = stream_context_create([
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $headers),
            'content' => $data ? json_encode($data) : null,
            'ignore_errors' => true
        ]
    ]);
    
    $response = file_get_contents($url, false, $context);
    $httpCode = $http_response_header[0] ?? 'Unknown';
    
    return [
        'status' => $httpCode,
        'body' => $response
    ];
}

// 1. Test basic API accessibility
echo "1. Testing API accessibility...\n";
$response = makeRequest('http://localhost:8000/api/test');
if (strpos($response['status'], '200') !== false) {
    echo "✅ API is working: " . $response['body'] . "\n";
} else {
    echo "❌ API failed: " . $response['status'] . "\n";
}

// 2. Test palaces endpoint (public)
echo "\n2. Testing palaces endpoint...\n";
$response = makeRequest('http://localhost:8000/api/palaces');
if (strpos($response['status'], '200') !== false) {
    $palaces = json_decode($response['body'], true);
    echo "✅ Palaces endpoint working. Found " . count($palaces) . " palaces\n";
} else {
    echo "❌ Palaces endpoint failed: " . $response['status'] . "\n";
}

// 3. Login to get token
echo "\n3. Testing login to get authentication token...\n";
$loginData = [
    'email' => 'admin@example.com',
    'password' => 'password',
    'role' => 'admin'
];

$response = makeRequest('http://localhost:8000/api/login', 'POST', $loginData, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

if (strpos($response['status'], '200') !== false) {
    $loginResult = json_decode($response['body'], true);
    $token = $loginResult['token'] ?? null;
    if ($token) {
        echo "✅ Login successful. Got token.\n";
    } else {
        echo "❌ Login failed: No token in response\n";
        echo "Response: " . $response['body'] . "\n";
    }
} else {
    echo "❌ Login failed: " . $response['status'] . "\n";
    echo "Response: " . $response['body'] . "\n";
}

// 4. Test users endpoint with authentication
echo "\n4. Testing users endpoint (with auth)...\n";
if (isset($token)) {
    $response = makeRequest('http://localhost:8000/api/users', 'GET', null, [
        'Authorization: Bearer ' . $token,
        'Accept: application/json'
    ]);
    
    if (strpos($response['status'], '200') !== false) {
        $users = json_decode($response['body'], true);
        echo "✅ Users endpoint working. Found " . count($users) . " users\n";
    } else {
        echo "❌ Users endpoint failed: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n";
    }
} else {
    echo "❌ Cannot test users endpoint without token\n";
}

// 5. Test bookings endpoint with authentication
echo "\n5. Testing bookings endpoint (with auth)...\n";
if (isset($token)) {
    $response = makeRequest('http://localhost:8000/api/bookings', 'GET', null, [
        'Authorization: Bearer ' . $token,
        'Accept: application/json'
    ]);
    
    if (strpos($response['status'], '200') !== false) {
        $bookings = json_decode($response['body'], true);
        echo "✅ Bookings endpoint working. Found " . count($bookings) . " bookings\n";
    } else {
        echo "❌ Bookings endpoint failed: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n";
    }
} else {
    echo "❌ Cannot test bookings endpoint without token\n";
}

// 6. Test user stats endpoint
echo "\n6. Testing user stats endpoint (with auth)...\n";
if (isset($token)) {
    $response = makeRequest('http://localhost:8000/api/users/stats', 'GET', null, [
        'Authorization: Bearer ' . $token,
        'Accept: application/json'
    ]);
    
    if (strpos($response['status'], '200') !== false) {
        $stats = json_decode($response['body'], true);
        echo "✅ User stats endpoint working.\n";
        echo "Stats: " . json_encode($stats) . "\n";
    } else {
        echo "❌ User stats endpoint failed: " . $response['status'] . "\n";
        echo "Response: " . $response['body'] . "\n";
    }
} else {
    echo "❌ Cannot test user stats endpoint without token\n";
}

echo "\nAPI test completed!\n";
echo "If you see ✅ marks, the backend is working correctly.\n";
echo "If you see ❌ marks, there might be issues with the backend.\n";
?> 