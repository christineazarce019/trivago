<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $destinations = firebaseGet('destinations') ?: [];
    
    if (empty($destinations)) {
        sendResponse(true, 'No destinations found', []);
        return;
    }
    
    sendResponse(true, 'Destinations retrieved', array_values($destinations));
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>