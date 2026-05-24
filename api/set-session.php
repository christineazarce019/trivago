<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if ($input && isset($input['user_id'])) {
    $_SESSION['user_id'] = $input['user_id'];
    $_SESSION['user_email'] = $input['email'];
    $_SESSION['user_name'] = $input['name'];
    $_SESSION['user_role'] = $input['role'];
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid session data']);
}
?>