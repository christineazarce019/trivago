<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $dealsData = firebaseGet('deals') ?: [];
    $allHotels = firebaseGet('hotels') ?: [];
    
    $hotelDeals = [];
    foreach ($allHotels as $id => $hotel) {
        if (isset($hotel['status']) && $hotel['status'] !== 'approved') continue;
        if (isset($hotel['originalPrice']) && isset($hotel['price']) && $hotel['originalPrice'] > $hotel['price']) {
            $hotel['id'] = $id;
            $hotel['discountPercent'] = round(100 - ($hotel['price'] / $hotel['originalPrice']) * 100);
            $hotelDeals[] = $hotel;
        }
    }
    
    sendResponse(true, 'Deals retrieved', [
        'promotions' => array_values($dealsData),
        'hotelDeals' => $hotelDeals
    ]);
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}
?>