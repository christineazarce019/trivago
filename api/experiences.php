<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $experiences = firebaseGet('experiences') ?: [];
    
    if (empty($experiences)) {
        sendResponse(true, 'No experiences found', []);
        return;
    }
    
    sendResponse(true, 'Experiences retrieved', array_values($experiences));
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>