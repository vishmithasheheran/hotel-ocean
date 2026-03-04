<?php
/* 
 * Simple Automated API Tester using cURL 
 * Can be run via command line: php api_tests.php
 */

$baseUrl = "http://localhost/hotel%20ocean/backend/api";

function testEndpoint($name, $url, $method = 'GET', $data = null, $expectedCode = 200)
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        }
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === $expectedCode) {
        echo "✅ [PASS] $name \n";
    } else {
        echo "❌ [FAIL] $name - Expected: $expectedCode, Got: $httpCode\n";
        echo "Response: $response\n";
    }
}

echo "Starting API Tests...\n";
echo "-----------------------\n";

// Test 1: Fail Login
testEndpoint("Login with wrong credentials", "$baseUrl/login.php", "POST", array("username" => "admin", "password" => "wrong"), 401);

// Test 2: Invalid Reservation Date
testEndpoint("Create Reservation - Invalid Dates", "$baseUrl/reservations.php", "POST", array(
    "reservation_no" => "TEST001",
    "guest_name" => "Automated Test",
    "address" => "123 Test St",
    "contact_number" => "1234567890",
    "room_type_id" => 1,
    "check_in_date" => "2025-12-10",
    "check_out_date" => "2025-12-05" // Before check-in
), 400);

// Test 3: Get Room Types
testEndpoint("Fetch Room Types", "$baseUrl/room_types.php", "GET", null, 200);

// Test 4: Reservation Not Found
testEndpoint("View invalid reservation", "$baseUrl/reservations.php?no=INVALID123", "GET", null, 404);

echo "-----------------------\n";
echo "Tests Complete.\n";
?>