<?php
/**
 * API: Newsletter Subscription
 * POST /api/newsletter.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

$raw  = file_get_contents('php://input');
$body = json_decode($raw, true);

$email = sanitize($body['email'] ?? '');
$name  = sanitize($body['name']  ?? '');

if (!validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
    exit;
}

$db = new DatabaseClient(true);

// Check if already subscribed
$existing = $db->select('newsletters', 'id', 'email=eq.' . urlencode($email));
if (!empty($existing['data'])) {
    echo json_encode(['success' => true, 'message' => 'You are already subscribed. Thank you!']);
    exit;
}

$result = $db->insert('newsletters', ['email' => $email, 'name' => $name]);

if (in_array($result['status'], [200, 201])) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Subscription failed. Please try again.']);
}
