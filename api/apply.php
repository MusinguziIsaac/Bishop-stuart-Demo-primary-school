<?php
/**
 * API: Submit Application
 * POST /api/apply.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// CSRF check
if (!validateCSRF($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token. Please refresh the page.']);
    exit;
}

// Sanitize text inputs
$data = [
    'student_first_name' => sanitize($_POST['student_first_name'] ?? ''),
    'student_last_name'  => sanitize($_POST['student_last_name']  ?? ''),
    'date_of_birth'      => sanitize($_POST['date_of_birth']      ?? ''),
    'gender'             => sanitize($_POST['gender']             ?? ''),
    'class_applied'      => sanitize($_POST['class_applied']      ?? ''),
    'nationality'        => sanitize($_POST['nationality']        ?? 'Ugandan'),
    'parent_name'        => sanitize($_POST['parent_name']        ?? ''),
    'parent_email'       => sanitize($_POST['parent_email']       ?? ''),
    'parent_phone'       => sanitize($_POST['parent_phone']       ?? ''),
    'parent_relation'    => sanitize($_POST['parent_relation']    ?? ''),
    'parent_address'     => sanitize($_POST['parent_address']     ?? ''),
    'previous_school'    => sanitize($_POST['previous_school']    ?? ''),
    'previous_class'     => sanitize($_POST['previous_class']     ?? ''),
    'reason_for_transfer'=> sanitize($_POST['reason_for_transfer']?? ''),
    'status'             => 'pending',
];

// Validate required fields
$required = ['student_first_name','student_last_name','date_of_birth','gender','class_applied','parent_name','parent_email','parent_phone','parent_relation'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => 'Required field missing: ' . $field]);
        exit;
    }
}

if (!validateEmail($data['parent_email'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

// Attach logged-in user ID if available
if (isLoggedIn()) {
    $data['user_id'] = $_SESSION['user_id'];
}

$db = new DatabaseClient(true); // service key for uploads

// Handle file uploads
$uploadDir = __DIR__ . '/../uploads/documents/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

foreach (['birth_cert' => 'birth_cert_url', 'report_card' => 'report_card_url'] as $fileKey => $dbKey) {
    if (!empty($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
        $validation = validateUpload($_FILES[$fileKey], ALLOWED_DOC_TYPES);
        if (!$validation['valid']) {
            echo json_encode(['success' => false, 'message' => $validation['error']]);
            exit;
        }
        $fileName  = generateFileName($_FILES[$fileKey]['name']);
        $uploadPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $uploadPath)) {
            // Store the local URL in the database
            $data[$dbKey] = '/uploads/documents/' . $fileName;
        }
    }
}

// Insert into database
$result = $db->insert('applications', $data);

if (in_array($result['status'], [200, 201])) {
    echo json_encode(['success' => true, 'message' => 'Application submitted successfully.']);
} else {
    error_log('Application insert failed: ' . json_encode($result));
    echo json_encode(['success' => false, 'message' => 'Failed to save application. Please try again.']);
}
