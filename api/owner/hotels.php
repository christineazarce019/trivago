<?php
require_once '../config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    sendResponse(false, 'Unauthorized', null, 401);
}

$userRole = getUserRole($_SESSION['user_id']);
if ($userRole !== ROLE_OWNER && $userRole !== ROLE_ADMIN) {
    sendResponse(false, 'Access denied. Business owner role required.', null, 403);
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $allHotels = firebaseGet('hotels') ?: [];
    $myHotels = [];
    
    foreach ($allHotels as $id => $hotel) {
        if (($hotel['owner_id'] ?? '') === $_SESSION['user_id'] || $userRole === ROLE_ADMIN) {
            $hotel['id'] = $id;
            $myHotels[] = $hotel;
        }
    }
    
    sendResponse(true, 'Your hotels', $myHotels);
    
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $newHotel = [
        'name' => $input['name'] ?? '',
        'location' => $input['location'] ?? '',
        'price' => (int)($input['price'] ?? 0),
        'originalPrice' => (int)($input['originalPrice'] ?? 0),
        'rating' => (float)($input['rating'] ?? 0),
        'reviews' => (int)($input['reviews'] ?? 0),
        'image' => $input['image'] ?? '',
        'amenities' => $input['amenities'] ?? [],
        'owner_id' => $_SESSION['user_id'],
        'owner_name' => $_SESSION['user_name'],
        'created_at' => date('Y-m-d H:i:s'),
        'status' => 'pending'
    ];
    
    $result = firebasePost('hotels', $newHotel);
    sendResponse(true, 'Hotel submitted for approval', ['id' => $result['name']]);
    
} elseif ($method === 'DELETE') {
    $hotelId = $_GET['id'] ?? '';
    $hotel = firebaseGet('hotels/' . $hotelId);
    
    if (!$hotel) sendResponse(false, 'Hotel not found', null, 404);
    if (($hotel['owner_id'] ?? '') !== $_SESSION['user_id'] && $userRole !== ROLE_ADMIN) {
        sendResponse(false, 'You can only delete your own hotels', null, 403);
    }
    
    firebaseDelete('hotels/' . $hotelId);
    sendResponse(true, 'Hotel deleted successfully');
    
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>