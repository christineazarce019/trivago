<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $destination = isset($_GET['destination']) ? trim($_GET['destination']) : '';
    $allHotels = firebaseGet('hotels') ?: [];
    
    if (empty($allHotels)) {
        sendResponse(true, 'No hotels found', []);
        return;
    }
    
    $results = [];
    foreach ($allHotels as $id => $hotel) {
        if (isset($hotel['status']) && $hotel['status'] !== 'approved') continue;
        
        $hotel['id'] = $id;
        if (empty($destination) || stripos($hotel['name'], $destination) !== false || stripos($hotel['location'], $destination) !== false) {
            $results[] = $hotel;
        }
    }
    
    sendResponse(true, 'Hotels retrieved', $results);
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>