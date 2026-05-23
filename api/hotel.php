<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $hotelId = isset($_GET['id']) ? $_GET['id'] : null;
    
    if (!$hotelId) sendResponse(false, 'Hotel ID required', null, 400);
    
    $allHotels = firebaseGet('hotels') ?: [];
    $hotel = $allHotels[$hotelId] ?? null;
    
    if (!$hotel) sendResponse(false, 'Hotel not found', null, 404);
    if (isset($hotel['status']) && $hotel['status'] !== 'approved') {
        sendResponse(false, 'Hotel not available', null, 404);
    }
    
    $hotel['id'] = $hotelId;
    sendResponse(true, 'Hotel retrieved', $hotel);
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>