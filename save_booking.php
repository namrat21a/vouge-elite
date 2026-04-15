<?php
session_start();
require_once __DIR__ . '/includes/database.php';
header('Content-Type: application/json');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

$email = $_SESSION['user_email'] ?? null;
if ($email === null) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'Please sign in first']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '{}', true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Invalid booking payload']);
    exit;
}

$user = findUserByEmail($email);
if ($user === null) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => 'User not found']);
    exit;
}

$booking = [
    'booking_type' => trim((string) ($data['bookingType'] ?? 'destination')),
    'package_name' => trim((string) ($data['packageName'] ?? '')),
    'plan_type' => trim((string) ($data['planType'] ?? '')),
    'destination' => trim((string) ($data['destination'] ?? '')),
    'price' => trim((string) ($data['price'] ?? '')),
    'duration' => trim((string) ($data['duration'] ?? '')),
    'travel_date' => trim((string) ($data['travelDate'] ?? '')),
    'travel_time' => trim((string) ($data['travelTime'] ?? '')),
    'travelers' => trim((string) ($data['travelers'] ?? '')),
    'email' => trim((string) ($data['email'] ?? '')),
    'name' => trim((string) ($data['name'] ?? '')),
    'notes' => trim((string) ($data['notes'] ?? '')),
    'status' => 'Confirmed',
    'created_at' => date('Y-m-d H:i:s'),
];

if ($booking['destination'] === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Destination is required']);
    exit;
}

createBookingRecord((int) $user['id'], $booking);

echo json_encode(['ok' => true]);
