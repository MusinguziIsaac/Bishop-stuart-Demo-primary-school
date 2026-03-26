<?php
/**
 * API: Contact Form
 * POST /api/contact.php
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

// CSRF check
if (!validateCSRF($body['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
    exit;
}

$data = [
    'name'    => sanitize($body['name']    ?? ''),
    'email'   => sanitize($body['email']   ?? ''),
    'phone'   => sanitize($body['phone']   ?? ''),
    'subject' => sanitize($body['subject'] ?? ''),
    'message' => sanitize($body['message'] ?? ''),
];

foreach (['name','email','subject','message'] as $f) {
    if (empty($data[$f])) {
        echo json_encode(['success' => false, 'message' => "Field '$f' is required."]);
        exit;
    }
}

if (!validateEmail($data['email'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

$db     = new DatabaseClient(true);
$result = $db->insert('messages', $data);

if (in_array($result['status'], [200, 201])) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again.']);
}
