<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 4;
    $allHotels = firebaseGet('hotels') ?: [];
    
    if (empty($allHotels)) {
        sendResponse(true, 'No hotels found', []);
        return;
    }
    
    $hotels = [];
    $count = 0;
    foreach ($allHotels as $id => $hotel) {
        if ($count >= $limit) break;
        if (isset($hotel['status']) && $hotel['status'] !== 'approved') continue;
        $hotel['id'] = $id;
        $hotels[] = $hotel;
        $count++;
    }
    
    sendResponse(true, 'Featured hotels retrieved', $hotels);
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>