<?php
require_once '../config.php';
session_start();

if (!isset($_SESSION['user_id']) || getUserRole($_SESSION['user_id']) !== ROLE_ADMIN) {
    sendResponse(false, 'Unauthorized. Admin access required.', null, 401);
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $hotelId = $input['hotel_id'] ?? '';
    $action = $input['action'] ?? '';
    
    if ($action === 'approve') {
        firebaseUpdate('hotels/' . $hotelId, ['status' => 'approved']);
        sendResponse(true, 'Hotel approved successfully');
    } elseif ($action === 'reject') {
        firebaseDelete('hotels/' . $hotelId);
        sendResponse(true, 'Hotel rejected and removed');
    } else {
        sendResponse(false, 'Invalid action', null, 400);
    }
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>