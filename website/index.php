<?php 
session_start();

// If user is owner or admin, redirect to their dashboards
if (isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'owner') {
        header('Location: owner-dashboard.php');
        exit;
    }
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Trivago – Luxury Hotel Booking Philippines</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FAF8F5; color: #5A4A3A; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 32px; }
        .header {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(160,139,122,0.15);
        }
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            flex-wrap: wrap;
            gap: 15px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .logo-icon {
            width: 40px;
            height: 40px;
            background: #A08B7A;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 20px;
        }
        .logo-text { font-size: 24px; font-weight: 600; color: #5A4A3A; }
        .nav { display: flex; gap: 32px; }
        .nav a { text-decoration: none; color: #5A4A3A; font-weight: 500; transition: color 0.2s; }
        .nav a:hover { color: #A08B7A; }
        .header-actions { display: flex; gap: 20px; align-items: center; flex-wrap: wrap; }
        .signin-btn {
            background: #A08B7A;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .signin-btn:hover { background: #8B7665; }
        .dashboard-link {
            background: #A08B7A;
            color: white;
            padding: 8px 16px;
            border-radius: 30px;
            text-decoration: none;
            margin-left: 10px;
        }
        .hero {
            background: linear-gradient(135deg, #D9CAB8 0%, #C4B5A0 100%);
            padding: 80px 0 100px;
        }
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
            font-weight: 400;
            line-height: 1.2;
            color: #5A4A3A;
        }
        .hero h1 span { font-weight: 600; display: block; }
        .hero p {
            font-size: 18px;
            color: rgba(90,74,58,0.85);
            margin: 20px 0 40px;
            max-width: 550px;
        }
        .search-card {
            background: white;
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.1);
        }
        .search-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }
        .search-field { position: relative; }
        .search-field label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8B7E72;
            display: block;
            margin-bottom: 8px;
        }
        .search-field input, .search-field select {
            width: 100%;
            padding: 12px 0;
            border: none;
            border-bottom: 1px solid #E0D5C8;
            font-size: 15px;
            background: transparent;
            outline: none;
        }
        .flatpickr-input { background: transparent !important; }
        .btn-search {
            background: #A08B7A;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 40px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-search:hover { background: #8B7665; }
        .section { padding: 80px 0; }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 48px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .destinations-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        .dest-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .dest-card:hover { transform: translateY(-6px); }
        .dest-card img { width: 100%; height: 280px; object-fit: cover; background: #E5E5E5; }
        .dest-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 24px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
        }
        .dest-info h3 { font-size: 22px; font-weight: 700; margin-bottom: 4px; }
        .dest-info p { font-size: 13px; opacity: 0.9; }
        .hotels-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 24px;
        }
        .hotel-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.2s;
            cursor: pointer;
        }
        .hotel-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.1); }
        .hotel-card img { width: 100%; height: 200px; object-fit: cover; background: #E5E5E5; }
        .hotel-info { padding: 20px; }
        .hotel-name { font-size: 20px; font-weight: 600; margin-bottom: 6px; }
        .hotel-location { color: #8B7E72; font-size: 14px; margin-bottom: 8px; display: flex; align-items: center; gap: 4px; }
        .hotel-description { font-size: 13px; color: #6B7280; margin-bottom: 12px; line-height: 1.4; }
        .rating { display: flex; align-items: center; gap: 6px; margin-bottom: 12px; }
        .stars { color: #FFB800; font-weight: 600; }
        .amenities { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
        .amenity { font-size: 11px; background: #F0EBE3; padding: 4px 10px; border-radius: 30px; }
        .rooms-container { margin-top: 16px; border-top: 1px solid #E5E7EB; padding-top: 16px; }
        .room-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #F3F4F6; }
        .room-item:last-child { border-bottom: none; }
        .room-info h4 { font-size: 14px; font-weight: 600; }
        .room-info p { font-size: 12px; color: #6B7280; }
        .room-price { font-size: 18px; font-weight: 700; color: #A08B7A; }
        .btn-book-room { background: #A08B7A; color: white; border: none; padding: 6px 16px; border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: 600; transition: background 0.2s; }
        .btn-book-room:hover { background: #8B7665; }
        .btn-view-details {
            background: none;
            border: none;
            color: #A08B7A;
            font-weight: 600;
            cursor: pointer;
            margin-top: 12px;
            font-size: 13px;
        }
        .btn-view-details:hover { text-decoration: underline; }
        .footer {
            background: #5A4A3A;
            color: white;
            padding: 40px 0;
            text-align: center;
        }
        .loading { text-align: center; padding: 60px; background: white; border-radius: 24px; }
        .no-results { text-align: center; padding: 60px; background: white; border-radius: 24px; color: #6B7280; }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
        }
        .modal-content {
            background: white;
            border-radius: 28px;
            padding: 0;
            max-width: 900px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header { position: relative; }
        .modal-header img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 28px 28px 0 0;
        }
        .modal-header .close-modal {
            position: absolute;
            top: 16px;
            right: 16px;
            background: white;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #333;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .modal-header .close-modal:hover { background: #F3F4F6; }
        .modal-body { padding: 24px; }
        .modal-hotel-name { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
        .modal-hotel-location { color: #6B7280; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .modal-rating { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .modal-amenities { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .modal-section-title { font-size: 18px; font-weight: 600; margin: 24px 0 16px; padding-bottom: 8px; border-bottom: 2px solid #F0EBE3; }
        .rooms-grid-modal {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }
        .room-card-modal {
            background: #F9FAFB;
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .room-card-modal:hover { transform: translateY(-2px); }
        .room-card-modal img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }
        .room-card-modal .room-info { padding: 16px; }
        .room-card-modal .room-number { font-size: 18px; font-weight: 700; color: #A08B7A; }
        .room-card-modal .room-type { font-size: 14px; color: #6B7280; margin-bottom: 8px; }
        .room-card-modal .room-price { font-size: 20px; font-weight: 700; color: #A08B7A; margin: 12px 0; }
        .room-card-modal .room-details { font-size: 12px; color: #6B7280; margin-bottom: 12px; }
        .book-now-btn {
            background: #A08B7A;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.2s;
        }
        .book-now-btn:hover { background: #8B7665; }
        
        .booking-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1100; justify-content: center; align-items: center; }
        .booking-modal-content { background: white; border-radius: 24px; padding: 32px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .booking-modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .booking-modal-header h2 { font-size: 24px; font-weight: 600; }
        .close-booking-modal { background: none; border: none; font-size: 28px; cursor: pointer; color: #6B7280; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #374151; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #E5E7EB; border-radius: 8px; }
        .book-btn { background: #A08B7A; color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .book-btn:hover { background: #8B7665; }
        .availability { padding: 12px; background: #F3F4F6; border-radius: 8px; margin-bottom: 16px; text-align: center; }
        .available { color: #10B981; font-weight: 600; }
        .unavailable { color: #EF4444; font-weight: 600; }
        .price-summary { background: #F0EBE3; padding: 12px; border-radius: 12px; margin-top: 16px; font-size: 14px; }
        .price-summary p { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .price-summary .total { font-weight: 700; font-size: 18px; color: #A08B7A; border-top: 1px solid #D1C5B8; padding-top: 8px; margin-top: 4px; }
        
        /* Payment Methods Styles */
        .payment-methods { margin: 16px 0; }
        .payment-option { display: flex; align-items: center; padding: 12px; border: 2px solid #E5E7EB; border-radius: 12px; margin-bottom: 12px; cursor: pointer; transition: all 0.2s; }
        .payment-option:hover { border-color: #A08B7A; background: #FAF8F5; }
        .payment-option.selected { border-color: #A08B7A; background: #F0EBE3; }
        .payment-option input { margin-right: 12px; width: 20px; height: 20px; cursor: pointer; }
        .payment-option label { cursor: pointer; flex: 1; font-weight: 500; }
        .payment-icon { font-size: 24px; margin-right: 12px; }
        .credit-card-fields { display: none; margin-top: 16px; padding: 16px; background: #F9FAFB; border-radius: 12px; }
        .credit-card-fields.active { display: block; }
        .card-row { display: flex; gap: 12px; margin-bottom: 12px; }
        .card-row .form-group { flex: 1; margin-bottom: 0; }
        
        /* Invoice Modal */
        .invoice-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1200; justify-content: center; align-items: center; }
        .invoice-content { background: white; border-radius: 24px; padding: 0; max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .invoice-header { background: #A08B7A; color: white; padding: 24px; border-radius: 24px 24px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .invoice-header h2 { font-size: 24px; font-weight: 600; }
        .invoice-body { padding: 32px; }
        .invoice-section { margin-bottom: 24px; }
        .invoice-section h3 { font-size: 16px; font-weight: 600; color: #A08B7A; margin-bottom: 12px; border-bottom: 2px solid #F0EBE3; padding-bottom: 6px; }
        .invoice-row { display: flex; justify-content: space-between; margin-bottom: 8px; padding: 8px 0; }
        .invoice-total { border-top: 2px solid #E5E7EB; margin-top: 16px; padding-top: 16px; font-weight: 700; font-size: 18px; color: #A08B7A; }
        .print-btn { background: #A08B7A; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 16px; width: 100%; }
        .print-btn:hover { background: #8B7665; }
        .close-invoice { background: none; border: none; font-size: 28px; cursor: pointer; color: white; }
        
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .toast {
            min-width: 280px;
            max-width: 380px;
            background: white;
            border-radius: 16px;
            padding: 14px 18px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.15), 0 8px 10px -6px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
            transform: translateX(0);
            border-left: 5px solid;
            cursor: pointer;
            transition: transform 0.2s, opacity 0.2s;
        }
        .toast:hover { transform: translateX(-4px); }
        .toast-success { border-left-color: #10B981; }
        .toast-error { border-left-color: #EF4444; }
        .toast-info { border-left-color: #3B82F6; }
        .toast-warning { border-left-color: #F59E0B; }
        .toast-icon { font-size: 22px; flex-shrink: 0; }
        .toast-content { flex: 1; }
        .toast-title { font-weight: 700; font-size: 14px; margin-bottom: 2px; }
        .toast-message { font-size: 13px; color: #6B7280; line-height: 1.4; }
        .toast-close { background: none; border: none; font-size: 18px; cursor: pointer; color: #9CA3AF; padding: 0 4px; flex-shrink: 0; }
        .toast-close:hover { color: #4B5563; }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(100%); }
        }
        
        .autocomplete-items {
            position: absolute;
            background: white;
            border: 1px solid #E0D5C8;
            border-radius: 16px;
            max-height: 200px;
            overflow-y: auto;
            width: 100%;
            z-index: 99;
            top: 100%;
            left: 0;
            margin-top: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .autocomplete-items div { padding: 10px 16px; cursor: pointer; font-size: 14px; }
        .autocomplete-items div:hover { background: #F0EBE3; }
        
        .guest-counter { display: flex; align-items: center; gap: 12px; margin-top: 8px; }
        .guest-counter button { width: 32px; height: 32px; border-radius: 50%; border: 1px solid #E0D5C8; background: white; cursor: pointer; font-size: 18px; }
        .guest-counter span { min-width: 30px; text-align: center; font-weight: 500; }
        
        @media (max-width: 1024px) {
            .destinations-grid { grid-template-columns: repeat(2,1fr); }
            .search-grid { grid-template-columns: repeat(2,1fr); }
            .hotels-grid { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 768px) {
            .nav { display: none; }
            .destinations-grid { grid-template-columns: 1fr; }
            .hotels-grid { grid-template-columns: 1fr; }
            .search-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 36px; }
            .rooms-grid-modal { grid-template-columns: 1fr; }
            .toast { min-width: 260px; }
            .card-row { flex-direction: column; gap: 12px; }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <div class="logo-icon">T</div>
                    <span class="logo-text">Trivago</span>
                </a>
                <div class="nav">
                    <a href="index.php">Stays</a>
                    <a href="#">Experiences</a>
                    <a href="#">Destinations</a>
                    <a href="#">Deals</a>
                </div>
                <div class="header-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span style="font-weight:500;">✈️ <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                        <a href="my-bookings.php" class="dashboard-link" style="background:#6B7280;">📋 My Bookings</a>
                        <a href="logout.php" style="color:#A08B7A; text-decoration:none; margin-left:8px;">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="signin-btn">Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="hero">
        <div class="container">
            <div>
                <h1>Discover Your Perfect <span>Luxury Escape</span></h1>
                <p>Explore the best hotels across the beautiful islands of the Philippines</p>
            </div>
            <div class="search-card">
                <form id="searchForm">
                    <div class="search-grid">
                        <div class="search-field">
                            <label>Destination</label>
                            <input type="text" name="destination" id="destinationInput" placeholder="Where to? (e.g., Palawan, Boracay, Cebu)" autocomplete="off">
                            <div id="autocomplete-list" class="autocomplete-items"></div>
                        </div>
                        <div class="search-field">
                            <label>Check‑in</label>
                            <input type="text" name="check_in" id="checkIn" placeholder="Select date">
                        </div>
                        <div class="search-field">
                            <label>Check‑out</label>
                            <input type="text" name="check_out" id="checkOut" placeholder="Select date">
                        </div>
                        <div class="search-field">
                            <label>Guests</label>
                            <select name="guests" id="guests">
                                <option value="1">1 Guest</option>
                                <option value="2" selected>2 Guests</option>
                                <option value="3">3 Guests</option>
                                <option value="4">4 Guests</option>
                                <option value="5">5 Guests</option>
                                <option value="6">6 Guests</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-search" id="searchButton">Search Hotels</button>
                </form>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="container">
            <div class="section-header">
                <div><h2 class="section-title">Popular Destinations in the Philippines</h2><p style="color:#8B7E72;">Explore the most beautiful tourist spots in the country</p></div>
            </div>
            <div id="destinations-grid" class="destinations-grid">
                <div class="loading">Loading destinations...</div>
            </div>
        </div>
    </div>

    <div class="section" style="background:#F0EBE3;" id="hotelsSection">
        <div class="container">
            <div class="section-header">
                <div><h2 class="section-title">Available Hotels</h2><p id="searchResultInfo" style="color:#8B7E72; font-size:14px;">Hand‑picked luxury accommodations across the Philippines</p></div>
            </div>
            <div id="hotels-grid" class="hotels-grid">
                <div class="loading">Loading hotels...</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">© 2026 Trivago. All rights reserved. Discover the best of the Philippines.</div>
    </div>

    <div id="toastContainer" class="toast-container"></div>

    <!-- Hotel Details Modal -->
    <div id="hotelDetailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <img id="modalHotelImage" src="" alt="">
                <button class="close-modal" onclick="closeHotelDetailsModal()">&times;</button>
            </div>
            <div class="modal-body">
                <h2 id="modalHotelName" class="modal-hotel-name"></h2>
                <div class="modal-hotel-location"><span>📍</span><span id="modalHotelLocation"></span></div>
                <div class="modal-rating" id="modalRating"></div>
                <div id="modalAmenities" class="modal-amenities"></div>
                <p id="modalHotelDescription" style="color: #4B5563; line-height: 1.6;"></p>
                <div class="modal-section-title">🛏️ Available Rooms</div>
                <div id="modalRoomsContainer" class="rooms-grid-modal"><div class="loading">Loading rooms...</div></div>
            </div>
        </div>
    </div>

    <!-- Booking Modal with Payment Methods -->
    <div id="bookingModal" class="booking-modal">
        <div class="booking-modal-content">
            <div class="booking-modal-header">
                <h2>Complete Your Booking</h2>
                <button class="close-booking-modal" onclick="closeBookingModal()">&times;</button>
            </div>
            <div id="bookingDetails"></div>
            <form id="bookingForm">
                <input type="hidden" id="bookingRoomId">
                <input type="hidden" id="bookingHotelId">
                <input type="hidden" id="bookingHotelName">
                <input type="hidden" id="bookingPricePerNight">
                <input type="hidden" id="roomCapacity" value="2">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="bookingName" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="bookingEmail" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" id="bookingPhone" required>
                </div>
                <div class="form-group">
                    <label>Check-in Date</label>
                    <input type="text" id="bookingCheckIn" placeholder="Select check-in date" readonly>
                </div>
                <div class="form-group">
                    <label>Check-out Date</label>
                    <input type="text" id="bookingCheckOut" placeholder="Select check-out date" readonly>
                </div>
                <div class="form-group">
                    <label>Number of Guests</label>
                    <div class="guest-counter">
                        <button type="button" onclick="decrementGuests()">−</button>
                        <span id="guestCountDisplay">2</span>
                        <button type="button" onclick="incrementGuests()">+</button>
                        <input type="hidden" id="bookingGuests" value="2">
                    </div>
                    <small style="display:block; margin-top:5px; color:#8B7E72;">Extra guest beyond room capacity: ₱1,000 per night</small>
                </div>
                
                <!-- Payment Methods -->
                <div class="payment-methods">
                    <label style="font-size: 14px; font-weight: 600; margin-bottom: 8px; display: block;">Payment Method *</label>
                    <div class="payment-option" onclick="selectPaymentMethod('credit_card')">
                        <input type="radio" name="payment_method" id="payment_credit" value="credit_card" style="width: auto;">
                        <span class="payment-icon">💳</span>
                        <label for="payment_credit">Credit / Debit Card</label>
                    </div>
                    <div class="payment-option" onclick="selectPaymentMethod('gcash')">
                        <input type="radio" name="payment_method" id="payment_gcash" value="gcash" style="width: auto;">
                        <span class="payment-icon">📱</span>
                        <label for="payment_gcash">GCash</label>
                    </div>
                    <div class="payment-option" onclick="selectPaymentMethod('paypal')">
                        <input type="radio" name="payment_method" id="payment_paypal" value="paypal" style="width: auto;">
                        <span class="payment-icon">🅿️</span>
                        <label for="payment_paypal">PayPal</label>
                    </div>
                    <div class="payment-option" onclick="selectPaymentMethod('bank_transfer')">
                        <input type="radio" name="payment_method" id="payment_bank" value="bank_transfer" style="width: auto;">
                        <span class="payment-icon">🏦</span>
                        <label for="payment_bank">Bank Transfer</label>
                    </div>
                    
                    <!-- Credit Card Fields -->
                    <div id="creditCardFields" class="credit-card-fields">
                        <div class="card-row">
                            <div class="form-group"><label>Card Number</label><input type="text" id="cardNumber" placeholder="1234 5678 9012 3456"></div>
                            <div class="form-group"><label>Expiry Date</label><input type="text" id="cardExpiry" placeholder="MM/YY"></div>
                        </div>
                        <div class="card-row">
                            <div class="form-group"><label>CVV</label><input type="text" id="cardCvv" placeholder="123"></div>
                            <div class="form-group"><label>Cardholder Name</label><input type="text" id="cardName" placeholder="Name on card"></div>
                        </div>
                    </div>
                </div>
                
                <div id="bookingAvailability" class="availability"></div>
                <div id="priceSummary" class="price-summary" style="display: none;">
                    <p><span>Room rate: ₱<span id="summaryPricePerNight">0</span> x <span id="summaryNights">0</span> nights</span><span>₱<span id="summarySubtotal">0</span></span></p>
                    <p id="extraGuestRow" style="display: none;"><span>Extra guest fee (₱1,000 x <span id="extraGuestCount">0</span> x <span id="extraGuestNights">0</span>)</span><span>₱<span id="extraGuestTotal">0</span></span></p>
                    <p class="total"><span>Total Amount</span><span>₱<span id="summaryTotal">0</span></span></p>
                </div>
                <button type="submit" class="book-btn">Confirm & Pay</button>
            </form>
        </div>
    </div>

    <!-- Invoice Modal -->
    <div id="invoiceModal" class="invoice-modal">
        <div class="invoice-content">
            <div class="invoice-header">
                <h2>🏨 Booking Invoice & Receipt</h2>
                <button class="close-invoice" onclick="closeInvoiceModal()">&times;</button>
            </div>
            <div class="invoice-body" id="invoiceBody">
                <!-- Invoice content will be populated dynamically -->
            </div>
            <div style="padding: 0 32px 32px 32px;">
                <button class="print-btn" onclick="printInvoice()">🖨️ Print Receipt / Save as PDF</button>
            </div>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>
    
    <script>
        const firebaseConfig = {
            apiKey: "AIzaSyAOrynwjsSc5wV9wffOAQwDTJ_jqlfg-fY",
            authDomain: "trivago-hotel-booking.firebaseapp.com",
            projectId: "trivago-hotel-booking",
            storageBucket: "trivago-hotel-booking.firebasestorage.app",
            messagingSenderId: "583688036856",
            appId: "1:583688036856:web:a354e7704d7a0804e9360d"
        };
        
        firebase.initializeApp(firebaseConfig);
        const auth = firebase.auth();
        const db = firebase.firestore();
        
        const DEFAULT_IMAGE = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="380" height="200" viewBox="0 0 380 200"%3E%3Crect width="380" height="200" fill="%23D9CAB8"/%3E%3Ctext x="50%25" y="50%25" text-anchor="middle" fill="%235A4A3A" font-size="14"%3E🏨 No Image%3C/text%3E%3C/svg%3E';
        const EXTRA_GUEST_FEE = 1000;
        
        let currentUser = null;
        let allHotels = [];
        let allRooms = {};
        let selectedPaymentMethod = null;
        
        function showToast(title, message, type = 'success', duration = 4000) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            let icon = '';
            switch(type) {
                case 'success': icon = '✅'; break;
                case 'error': icon = '❌'; break;
                case 'warning': icon = '⚠️'; break;
                default: icon = 'ℹ️';
            }
            toast.innerHTML = `<div class="toast-icon">${icon}</div><div class="toast-content"><div class="toast-title">${escapeHtml(title)}</div><div class="toast-message">${escapeHtml(message)}</div></div><button class="toast-close" onclick="this.parentElement.remove()">×</button>`;
            toast.addEventListener('click', (e) => { if (e.target.className !== 'toast-close') toast.remove(); });
            container.appendChild(toast);
            setTimeout(() => {
                if (toast.parentElement) { toast.style.animation = 'fadeOut 0.3s ease-out'; setTimeout(() => toast.remove(), 300); }
            }, duration);
        }
        
        function selectPaymentMethod(method) {
            selectedPaymentMethod = method;
            const radios = document.querySelectorAll('input[name="payment_method"]');
            radios.forEach(radio => { radio.checked = radio.value === method; });
            const options = document.querySelectorAll('.payment-option');
            options.forEach(opt => opt.classList.remove('selected'));
            if (event && event.currentTarget) event.currentTarget.classList.add('selected');
            const creditFields = document.getElementById('creditCardFields');
            if (method === 'credit_card') {
                creditFields.classList.add('active');
            } else {
                creditFields.classList.remove('active');
            }
        }
        
        function generateInvoiceNumber() {
            return 'INV-' + new Date().getFullYear() + '-' + Math.floor(Math.random() * 1000000).toString().padStart(6, '0');
        }
        
        function showInvoice(booking, hotelName, hotelLocation, roomNumber, roomType, nights, totalPrice, paymentMethod, bookingId) {
            const invoiceNumber = generateInvoiceNumber();
            const bookingDate = new Date().toLocaleString('en-US', { dateStyle: 'full', timeStyle: 'short' });
            const checkInDate = new Date(booking.check_in_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            const checkOutDate = new Date(booking.check_out_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            
            const invoiceHtml = `
                <div class="invoice-section">
                    <h3>🏢 TRIVAGO HOTEL BOOKING</h3>
                    <div class="invoice-row"><span>Invoice Number:</span><strong>${invoiceNumber}</strong></div>
                    <div class="invoice-row"><span>Booking ID:</span><strong>${bookingId}</strong></div>
                    <div class="invoice-row"><span>Transaction Date:</span><span>${bookingDate}</span></div>
                </div>
                <div class="invoice-section">
                    <h3>🏨 HOTEL DETAILS</h3>
                    <div class="invoice-row"><span>Hotel Name:</span><strong>${escapeHtml(hotelName)}</strong></div>
                    <div class="invoice-row"><span>Location:</span><span>${escapeHtml(hotelLocation)}</span></div>
                    <div class="invoice-row"><span>Room:</span><span>Room ${escapeHtml(roomNumber)} (${escapeHtml(roomType)})</span></div>
                </div>
                <div class="invoice-section">
                    <h3>👤 GUEST DETAILS</h3>
                    <div class="invoice-row"><span>Guest Name:</span><span>${escapeHtml(booking.user_name)}</span></div>
                    <div class="invoice-row"><span>Email:</span><span>${escapeHtml(booking.user_email)}</span></div>
                    <div class="invoice-row"><span>Phone:</span><span>${escapeHtml(booking.user_phone || 'N/A')}</span></div>
                    <div class="invoice-row"><span>Number of Guests:</span><span>${booking.guests}</span></div>
                </div>
                <div class="invoice-section">
                    <h3>📅 STAY DETAILS</h3>
                    <div class="invoice-row"><span>Check-in Date:</span><span>${checkInDate} (2:00 PM)</span></div>
                    <div class="invoice-row"><span>Check-out Date:</span><span>${checkOutDate} (11:00 AM)</span></div>
                    <div class="invoice-row"><span>Nights:</span><span>${nights} night${nights > 1 ? 's' : ''}</span></div>
                </div>
                <div class="invoice-section">
                    <h3>💰 PAYMENT DETAILS</h3>
                    <div class="invoice-row"><span>Room Rate:</span><span>₱${booking.price_per_night.toLocaleString()} per night</span></div>
                    ${booking.extra_guests > 0 ? `<div class="invoice-row"><span>Extra Guest Fee (${booking.extra_guests} guest(s) x ₱1,000 x ${nights} nights):</span><span>₱${booking.extra_guest_total.toLocaleString()}</span></div>` : ''}
                    <div class="invoice-row invoice-total"><span>TOTAL AMOUNT PAID:</span><span>₱${totalPrice.toLocaleString()}</span></div>
                    <div class="invoice-row"><span>Payment Method:</span><span>${paymentMethod}</span></div>
                    <div class="invoice-row"><span>Payment Status:</span><span style="color: #10B981;">✓ PAID</span></div>
                </div>
                <div class="invoice-section">
                    <h3>📋 IMPORTANT INFORMATION</h3>
                    <div class="invoice-row"><span>Check-in Time:</span><span>2:00 PM</span></div>
                    <div class="invoice-row"><span>Check-out Time:</span><span>11:00 AM</span></div>
                    <div class="invoice-row"><span>Cancellation Policy:</span><span>Free cancellation up to 7 days before check-in</span></div>
                </div>
                <div style="text-align: center; margin-top: 24px; padding-top: 16px; border-top: 1px solid #E5E7EB;">
                    <p style="font-size: 12px; color: #6B7280;">Thank you for choosing Trivago! We hope you enjoy your stay.</p>
                    <p style="font-size: 11px; color: #9CA3AF; margin-top: 8px;">This is a computer-generated receipt. No signature required.</p>
                </div>
            `;
            document.getElementById('invoiceBody').innerHTML = invoiceHtml;
            document.getElementById('invoiceModal').style.display = 'flex';
        }
        
        function closeInvoiceModal() { document.getElementById('invoiceModal').style.display = 'none'; }
        
        function printInvoice() {
            const invoiceContent = document.getElementById('invoiceBody').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html><head><title>Trivago Booking Invoice</title>
                <style>
                    body { font-family: 'Inter', sans-serif; padding: 40px; max-width: 800px; margin: 0 auto; }
                    .invoice-section { margin-bottom: 24px; }
                    .invoice-section h3 { color: #A08B7A; border-bottom: 2px solid #F0EBE3; padding-bottom: 8px; margin-bottom: 16px; }
                    .invoice-row { display: flex; justify-content: space-between; margin-bottom: 8px; padding: 4px 0; }
                    .invoice-total { border-top: 2px solid #E5E7EB; margin-top: 16px; padding-top: 16px; font-weight: 700; font-size: 18px; }
                    @media print { body { margin: 0; padding: 20px; } .print-btn { display: none; } }
                </style>
                </head><body>${invoiceContent}<div style="text-align: center; margin-top: 32px;"><p>Thank you for choosing Trivago!</p></div></body></html>
            `);
            printWindow.document.close();
            printWindow.print();
        }
        
        const philippineDestinations = [
            "Boracay", "Palawan", "El Nido", "Coron", "Cebu", "Bohol", "Siargao", "Banaue",
            "Vigan", "Tagaytay", "Batangas", "Puerto Galera", "Davao", "Camiguin", "Iloilo",
            "Baguio", "La Union", "Zambales", "Subic", "Panglao", "Moalboal", "Oslob",
            "Malapascua", "Siquijor", "Bicol", "Mayon Volcano", "Caramoan", "Kalibo",
            "Dumaguete", "Cagayan de Oro", "Samal Island", "Dinagat Islands"
        ];
        
        auth.onAuthStateChanged((user) => {
            currentUser = user;
            if (user && document.getElementById('bookingEmail')) {
                document.getElementById('bookingEmail').value = user.email;
                document.getElementById('bookingName').value = user.displayName || '';
            }
        });
        
        let checkInPicker, checkOutPicker;
        let bookingCheckInPicker, bookingCheckOutPicker;
        
        function initDatePickers() {
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            const dayAfter = new Date(today);
            dayAfter.setDate(dayAfter.getDate() + 2);
            
            checkInPicker = flatpickr("#checkIn", {
                dateFormat: "Y-m-d", minDate: today, defaultDate: tomorrow,
                onChange: function(selectedDates, dateStr) {
                    if (checkOutPicker) {
                        checkOutPicker.set('minDate', dateStr);
                        if (checkOutPicker.selectedDates[0] && checkOutPicker.selectedDates[0] <= selectedDates[0]) {
                            const newCheckOut = new Date(selectedDates[0]);
                            newCheckOut.setDate(newCheckOut.getDate() + 1);
                            checkOutPicker.setDate(newCheckOut);
                        }
                    }
                }
            });
            checkOutPicker = flatpickr("#checkOut", { dateFormat: "Y-m-d", minDate: tomorrow, defaultDate: dayAfter });
            bookingCheckInPicker = flatpickr("#bookingCheckIn", {
                dateFormat: "Y-m-d", minDate: today,
                onChange: function() { if (bookingCheckOutPicker) { bookingCheckOutPicker.set('minDate', this.input.value); } updatePriceAndAvailability(); }
            });
            bookingCheckOutPicker = flatpickr("#bookingCheckOut", { dateFormat: "Y-m-d", minDate: tomorrow, onChange: function() { updatePriceAndAvailability(); } });
        }
        
        function performSearch() {
            const destination = document.getElementById('destinationInput').value;
            if (destination && destination.trim() !== '') {
                filterHotelsByDestination(destination);
                document.getElementById('hotelsSection').scrollIntoView({ behavior: 'smooth' });
                showToast('Searching', `Looking for hotels in ${escapeHtml(destination)}...`, 'info', 2000);
            } else {
                displayHotels(allHotels);
                updateSearchResultInfo(allHotels.length);
            }
        }
        
        async function loadDestinations() {
            const destinationImages = {
                "Boracay": "https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?w=400&h=280&fit=crop",
                "Palawan": "https://images.unsplash.com/photo-1586836570653-0611c74188c7?w=400&h=280&fit=crop",
                "El Nido": "https://images.unsplash.com/photo-1599643477877-530eb83abc8e?w=400&h=280&fit=crop",
                "Coron": "https://images.unsplash.com/photo-1562866914-0743697f130f?w=400&h=280&fit=crop",
                "Cebu": "https://images.unsplash.com/photo-1586864387967-d3ef6bec8b6a?w=400&h=280&fit=crop",
                "Bohol": "https://images.unsplash.com/photo-1586864387967-d3ef6bec8b6a?w=400&h=280&fit=crop",
                "Siargao": "https://images.unsplash.com/photo-1604755096942-9e016a66b40d?w=400&h=280&fit=crop",
                "Baguio": "https://images.unsplash.com/photo-1547606376-6b5b4c34a762?w=400&h=280&fit=crop"
            };
            const topDestinations = philippineDestinations.slice(0, 8);
            const destinationsHtml = topDestinations.map((dest, index) => {
                const imgUrl = destinationImages[dest] || `https://picsum.photos/400/280?random=${index}`;
                return '<div class="dest-card" onclick="searchByDestination(\'' + dest.replace(/'/g, "\\'") + '\')"><img src="' + imgUrl + '" alt="' + dest + '" onerror="this.src=\'https://picsum.photos/400/280?random=' + index + '\'"><div class="dest-info"><h3>' + escapeHtml(dest) + '</h3><p>📍 Top tourist destination</p></div></div>';
            }).join('');
            document.getElementById('destinations-grid').innerHTML = destinationsHtml;
        }
        
        function searchByDestination(destination) {
            document.getElementById('destinationInput').value = destination;
            filterHotelsByDestination(destination);
            document.getElementById('hotelsSection').scrollIntoView({ behavior: 'smooth' });
            showToast('Destination Selected', `Showing hotels in ${escapeHtml(destination)}`, 'success', 2500);
        }
        
        async function loadHotelsFromFirebase() {
            try {
                const hotelsRef = db.collection('hotels');
                const q = hotelsRef.where('status', '==', 'approved');
                const snapshot = await q.get();
                allHotels = [];
                allRooms = {};
                const hotelPromises = [];
                snapshot.forEach(doc => {
                    const hotel = { id: doc.id, ...doc.data() };
                    allHotels.push(hotel);
                    hotelPromises.push(loadRoomsForHotel(doc.id, hotel));
                });
                await Promise.all(hotelPromises);
                allHotels.sort((a, b) => (b.rating || 0) - (a.rating || 0));
                displayHotels(allHotels);
                if (allHotels.length === 0) document.getElementById('hotels-grid').innerHTML = '<div class="no-results">No hotels available yet. Check back soon!</div>';
                updateSearchResultInfo(allHotels.length);
                showToast('Welcome!', `${allHotels.length} luxury hotels available across the Philippines`, 'success', 3000);
            } catch (error) {
                console.error('Error loading hotels:', error);
                document.getElementById('hotels-grid').innerHTML = '<div class="no-results">Error loading hotels. Please refresh the page.</div>';
                showToast('Connection Error', 'Failed to load hotels. Please check your internet connection.', 'error', 4000);
            }
        }
        
        async function loadRoomsForHotel(hotelId, hotel) {
            try {
                const roomsSnapshot = await db.collection('hotels').doc(hotelId).collection('rooms').get();
                const rooms = [];
                roomsSnapshot.forEach(doc => {
                    const room = doc.data();
                    if (room.status === 'active') rooms.push({ id: doc.id, ...room });
                });
                allRooms[hotelId] = rooms;
                hotel.rooms = rooms;
                if (rooms.length > 0) hotel.minPrice = Math.min.apply(null, rooms.map(r => r.price || 0));
                return rooms;
            } catch (error) {
                console.error('Error loading rooms:', hotelId, error);
                hotel.rooms = [];
                return [];
            }
        }
        
        function openHotelDetailsModal(hotelId) {
            let hotel = null;
            for (let i = 0; i < allHotels.length; i++) { if (allHotels[i].id === hotelId) { hotel = allHotels[i]; break; } }
            if (!hotel) return;
            document.getElementById('modalHotelName').textContent = hotel.name;
            document.getElementById('modalHotelLocation').textContent = hotel.location;
            document.getElementById('modalHotelDescription').textContent = hotel.description || 'No description available.';
            document.getElementById('modalHotelImage').src = hotel.image || DEFAULT_IMAGE;
            document.getElementById('modalHotelImage').onerror = function() { this.src = DEFAULT_IMAGE; };
            let rating = hotel.rating || 0;
            let starsHtml = '';
            for (let s = 0; s < Math.floor(rating); s++) starsHtml += '★';
            for (let s = starsHtml.length; s < 5; s++) starsHtml += '☆';
            document.getElementById('modalRating').innerHTML = '<span class="stars">' + starsHtml + '</span> <span>' + rating + '/5 (' + (hotel.reviews || 0) + ' reviews)</span>';
            let amenitiesHtml = '';
            for (let a = 0; a < (hotel.amenities || []).length; a++) amenitiesHtml += '<span class="amenity">' + escapeHtml(hotel.amenities[a]) + '</span>';
            document.getElementById('modalAmenities').innerHTML = amenitiesHtml;
            let rooms = allRooms[hotelId] || [];
            let roomsHtml = '';
            if (rooms.length > 0) {
                for (let r = 0; r < rooms.length; r++) {
                    let room = rooms[r];
                    let roomImage = room.image || DEFAULT_IMAGE;
                    roomsHtml += '<div class="room-card-modal"><img src="' + roomImage + '" onerror="this.src=\'' + DEFAULT_IMAGE + '\'"><div class="room-info"><div class="room-number">Room ' + escapeHtml(room.room_number) + '</div><div class="room-type">' + escapeHtml(room.room_type) + '</div><div class="room-price">₱' + (room.price || 0) + ' <span style="font-size:12px;">/night</span></div><div class="room-details">👥 Max ' + (room.capacity || 2) + ' guests | 📍 Floor ' + (room.floor || 'N/A') + '</div><div class="room-details">' + (room.description ? escapeHtml(room.description.substring(0, 80)) + (room.description.length > 80 ? '...' : '') : 'No description') + '</div><button class="book-now-btn" onclick="closeHotelDetailsModal(); openBookingModal(\'' + hotel.id + '\', \'' + escapeHtml(hotel.name).replace(/'/g, "\\'") + '\', \'' + room.id + '\', \'' + escapeHtml(room.room_number).replace(/'/g, "\\'") + '\', ' + (room.price || 0) + ', ' + (room.capacity || 2) + ')">Book Now</button></div></div>';
                }
                document.getElementById('modalRoomsContainer').innerHTML = roomsHtml;
            } else {
                document.getElementById('modalRoomsContainer').innerHTML = '<div class="empty-state">No rooms available for this hotel yet.</div>';
            }
            document.getElementById('hotelDetailsModal').style.display = 'flex';
        }
        
        function closeHotelDetailsModal() { document.getElementById('hotelDetailsModal').style.display = 'none'; }
        
        function displayHotels(hotels) {
            if (!hotels || hotels.length === 0) {
                document.getElementById('hotels-grid').innerHTML = '<div class="no-results">No hotels found. Try a different destination in the Philippines!</div>';
                return;
            }
            let hotelsHtml = '';
            for (let h = 0; h < hotels.length; h++) {
                let hotel = hotels[h];
                let rooms = allRooms[hotel.id] || [];
                let hotelImage = hotel.image && hotel.image !== '' ? hotel.image : DEFAULT_IMAGE;
                let roomsPreview = '';
                for (let r = 0; r < Math.min(rooms.length, 2); r++) {
                    let room = rooms[r];
                    roomsPreview += '<div class="room-item"><div class="room-info"><h4>' + escapeHtml(room.room_type) + ' - Room ' + escapeHtml(room.room_number) + '</h4><p>₱' + (room.price || 0) + '/night | 👥 Max ' + (room.capacity || 2) + '</p></div><button class="btn-book-room" onclick="event.stopPropagation(); openBookingModal(\'' + hotel.id + '\', \'' + escapeHtml(hotel.name).replace(/'/g, "\\'") + '\', \'' + room.id + '\', \'' + escapeHtml(room.room_number).replace(/'/g, "\\'") + '\', ' + (room.price || 0) + ', ' + (room.capacity || 2) + ')">Book</button></div>';
                }
                hotelsHtml += '<div class="hotel-card" onclick="openHotelDetailsModal(\'' + hotel.id + '\')"><img src="' + hotelImage + '" alt="' + escapeHtml(hotel.name) + '" onerror="this.src=\'' + DEFAULT_IMAGE + '\'"><div class="hotel-info"><h3 class="hotel-name">' + escapeHtml(hotel.name) + '</h3><p class="hotel-location">📍 ' + escapeHtml(hotel.location) + '</p>' + (hotel.description ? '<p class="hotel-description">' + escapeHtml(hotel.description.substring(0, 100)) + (hotel.description.length > 100 ? '...' : '') + '</p>' : '') + '<div class="rating"><span class="stars">';
                let rating = hotel.rating || 0;
                for (let s = 0; s < Math.floor(rating); s++) hotelsHtml += '★';
                for (let s = hotelsHtml.length - (hotelsHtml.match(/★/g) || []).length; s < 5; s++) hotelsHtml += '☆';
                hotelsHtml += '</span><span>' + rating + '/5</span></div><div class="amenities">';
                let amenities = hotel.amenities || [];
                for (let a = 0; a < Math.min(amenities.length, 4); a++) hotelsHtml += '<span class="amenity">' + escapeHtml(amenities[a]) + '</span>';
                hotelsHtml += '</div>';
                if (rooms.length > 0) {
                    hotelsHtml += '<div class="rooms-container"><div style="font-size:13px; font-weight:600; margin-bottom:8px;">Quick Book:</div>' + roomsPreview;
                    if (rooms.length > 2) hotelsHtml += '<div style="text-align:center; margin-top:8px;"><button class="btn-view-details" onclick="event.stopPropagation(); openHotelDetailsModal(\'' + hotel.id + '\')">View all ' + rooms.length + ' rooms →</button></div>';
                    hotelsHtml += '</div>';
                } else {
                    hotelsHtml += '<div class="rooms-container" style="color:#999; font-size:13px;">No rooms available yet</div>';
                }
                hotelsHtml += '</div></div>';
            }
            document.getElementById('hotels-grid').innerHTML = hotelsHtml;
        }
        
        function filterHotelsByDestination(destination) {
            if (!destination || destination === '') {
                displayHotels(allHotels);
                updateSearchResultInfo(allHotels.length);
                return;
            }
            let searchTerm = destination.toLowerCase();
            let filtered = [];
            for (let i = 0; i < allHotels.length; i++) {
                let hotel = allHotels[i];
                if ((hotel.location && hotel.location.toLowerCase().indexOf(searchTerm) !== -1) ||
                    (hotel.name && hotel.name.toLowerCase().indexOf(searchTerm) !== -1)) {
                    filtered.push(hotel);
                }
            }
            displayHotels(filtered);
            updateSearchResultInfo(filtered.length, destination);
        }
        
        function updateSearchResultInfo(count, searchTerm) {
            let infoEl = document.getElementById('searchResultInfo');
            if (searchTerm && searchTerm !== '') {
                infoEl.innerHTML = 'Found ' + count + ' hotel' + (count !== 1 ? 's' : '') + ' in "' + escapeHtml(searchTerm) + '"';
            } else {
                infoEl.innerHTML = 'Showing ' + count + ' luxury accommodation' + (count !== 1 ? 's' : '') + ' across the Philippines';
            }
        }
        
        function incrementGuests() {
            let guestInput = document.getElementById('bookingGuests');
            let currentVal = parseInt(guestInput.value);
            let roomCapacity = parseInt(document.getElementById('roomCapacity').value);
            let maxGuests = Math.max(roomCapacity, 10);
            if (currentVal < maxGuests) {
                guestInput.value = currentVal + 1;
                document.getElementById('guestCountDisplay').innerText = guestInput.value;
                updatePriceAndAvailability();
            }
        }
        
        function decrementGuests() {
            let guestInput = document.getElementById('bookingGuests');
            let currentVal = parseInt(guestInput.value);
            if (currentVal > 1) {
                guestInput.value = currentVal - 1;
                document.getElementById('guestCountDisplay').innerText = guestInput.value;
                updatePriceAndAvailability();
            }
        }
        
        async function updatePriceAndAvailability() {
            const roomId = document.getElementById('bookingRoomId').value;
            const pricePerNight = parseInt(document.getElementById('bookingPricePerNight').value);
            const roomCapacity = parseInt(document.getElementById('roomCapacity').value);
            const checkIn = document.getElementById('bookingCheckIn').value;
            const checkOut = document.getElementById('bookingCheckOut').value;
            const guestCount = parseInt(document.getElementById('bookingGuests').value);
            if (!roomId || !checkIn || !checkOut) return;
            const isAvailable = await checkRoomAvailability(roomId, checkIn, checkOut);
            const availDiv = document.getElementById('bookingAvailability');
            if (isAvailable) {
                availDiv.innerHTML = '<span class="available">✓ Room available! Check-in 2PM, Check-out 11AM</span>';
                availDiv.className = 'availability available';
            } else {
                availDiv.innerHTML = '<span class="unavailable">✗ Room not available for selected dates</span>';
                availDiv.className = 'availability unavailable';
            }
            const checkInDate = new Date(checkIn);
            const checkOutDate = new Date(checkOut);
            const nights = Math.max(1, Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24)));
            const roomSubtotal = pricePerNight * nights;
            let extraGuests = 0, extraGuestFeeTotal = 0;
            if (guestCount > roomCapacity) {
                extraGuests = guestCount - roomCapacity;
                extraGuestFeeTotal = extraGuests * EXTRA_GUEST_FEE * nights;
            }
            const totalPrice = roomSubtotal + extraGuestFeeTotal;
            document.getElementById('summaryPricePerNight').innerText = pricePerNight;
            document.getElementById('summaryNights').innerText = nights;
            document.getElementById('summarySubtotal').innerText = roomSubtotal;
            if (extraGuests > 0) {
                document.getElementById('extraGuestRow').style.display = 'flex';
                document.getElementById('extraGuestCount').innerText = extraGuests;
                document.getElementById('extraGuestNights').innerText = nights;
                document.getElementById('extraGuestTotal').innerText = extraGuestFeeTotal;
            } else {
                document.getElementById('extraGuestRow').style.display = 'none';
            }
            document.getElementById('summaryTotal').innerText = totalPrice;
            document.getElementById('priceSummary').style.display = 'block';
        }
        
        async function checkRoomAvailability(roomId, checkIn, checkOut) {
            let bookingsRef = db.collection('bookings');
            let q = bookingsRef.where('room_id', '==', roomId);
            let snapshot = await q.get();
            let checkInDate = new Date(checkIn);
            let checkOutDate = new Date(checkOut);
            let isAvailable = true;
            snapshot.forEach(doc => {
                let booking = doc.data();
                let bookingCheckIn = new Date(booking.check_in_date);
                let bookingCheckOut = new Date(booking.check_out_date);
                if ((checkInDate >= bookingCheckIn && checkInDate < bookingCheckOut) ||
                    (checkOutDate > bookingCheckIn && checkOutDate <= bookingCheckOut) ||
                    (checkInDate <= bookingCheckIn && checkOutDate >= bookingCheckOut)) {
                    isAvailable = false;
                }
            });
            return isAvailable;
        }
        
        async function openBookingModal(hotelId, hotelName, roomId, roomNumber, price, capacity) {
            if (!currentUser) {
                showToast('Sign In Required', 'Please sign in to book a hotel', 'warning', 3000);
                setTimeout(() => { window.location.href = 'login.php'; }, 1500);
                return;
            }
            document.getElementById('bookingRoomId').value = roomId;
            document.getElementById('bookingHotelId').value = hotelId;
            document.getElementById('bookingHotelName').value = hotelName;
            document.getElementById('bookingPricePerNight').value = price;
            document.getElementById('roomCapacity').value = capacity || 2;
            document.getElementById('bookingName').value = currentUser.displayName || '';
            document.getElementById('bookingEmail').value = currentUser.email;
            document.getElementById('bookingPhone').value = '';
            document.getElementById('bookingGuests').value = '2';
            document.getElementById('guestCountDisplay').innerText = '2';
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            const dayAfter = new Date(today);
            dayAfter.setDate(dayAfter.getDate() + 2);
            if (bookingCheckInPicker) {
                bookingCheckInPicker.setDate(tomorrow);
                bookingCheckOutPicker.setDate(dayAfter);
                bookingCheckOutPicker.set('minDate', tomorrow);
            }
            let capacityText = capacity || 2;
            let extraGuestNote = (capacityText < 6) ? '<small style="display:block; margin-top:5px; color:#A08B7A;">⚠️ Extra guest beyond ' + capacityText + ': ₱' + EXTRA_GUEST_FEE + '/night</small>' : '';
            document.getElementById('bookingDetails').innerHTML = '<div style="background:#F3F4F6; padding:16px; border-radius:12px; margin-bottom:16px;"><h3>🏨 ' + escapeHtml(hotelName) + '</h3><p>🛏️ Room ' + escapeHtml(roomNumber) + '</p><p>💰 ₱' + price + ' per night</p><p>👥 Max capacity: ' + capacityText + ' guests</p>' + extraGuestNote + '</div>';
            document.getElementById('bookingModal').style.display = 'flex';
            setTimeout(() => { updatePriceAndAvailability(); }, 100);
        }
        
        function closeBookingModal() { 
            document.getElementById('bookingModal').style.display = 'none'; 
            document.getElementById('priceSummary').style.display = 'none';
            selectedPaymentMethod = null;
            document.getElementById('creditCardFields').classList.remove('active');
        }
        
        // Booking Form Submission with Payment and Invoice
        let bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                if (!selectedPaymentMethod) {
                    showToast('Payment Required', 'Please select a payment method', 'warning', 3000);
                    return;
                }
                
                if (selectedPaymentMethod === 'credit_card') {
                    let cardNumber = document.getElementById('cardNumber').value;
                    let cardExpiry = document.getElementById('cardExpiry').value;
                    let cardCvv = document.getElementById('cardCvv').value;
                    let cardName = document.getElementById('cardName').value;
                    if (!cardNumber || !cardExpiry || !cardCvv || !cardName) {
                        showToast('Invalid Card Details', 'Please fill in all credit card information', 'warning', 3000);
                        return;
                    }
                }
                
                let roomId = document.getElementById('bookingRoomId').value;
                let hotelId = document.getElementById('bookingHotelId').value;
                let hotelName = document.getElementById('bookingHotelName').value;
                let price = parseInt(document.getElementById('bookingPricePerNight').value);
                let roomCapacity = parseInt(document.getElementById('roomCapacity').value);
                let checkIn = document.getElementById('bookingCheckIn').value;
                let checkOut = document.getElementById('bookingCheckOut').value;
                let guests = parseInt(document.getElementById('bookingGuests').value);
                let name = document.getElementById('bookingName').value;
                let email = document.getElementById('bookingEmail').value;
                let phone = document.getElementById('bookingPhone').value;
                
                if (!checkIn || !checkOut) {
                    showToast('Missing Information', 'Please select check-in and check-out dates', 'warning', 3000);
                    return;
                }
                
                let roomNumber = '', roomType = '';
                try {
                    let roomDoc = await db.collection('hotels').doc(hotelId).collection('rooms').doc(roomId).get();
                    if (roomDoc.exists) {
                        roomNumber = roomDoc.data().room_number || '';
                        roomType = roomDoc.data().room_type || '';
                    }
                } catch(e) {}
                
                let isAvailable = await checkRoomAvailability(roomId, checkIn, checkOut);
                if (!isAvailable) { 
                    showToast('Booking Failed', 'Room is no longer available for the selected dates', 'error', 4000);
                    return;
                }
                
                let nights = Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24));
                let roomSubtotal = price * nights;
                let extraGuests = guests > roomCapacity ? guests - roomCapacity : 0;
                let extraGuestFeeTotal = extraGuests * EXTRA_GUEST_FEE * nights;
                let totalPrice = roomSubtotal + extraGuestFeeTotal;
                
                showToast('Processing Payment', `Processing your ${selectedPaymentMethod.replace('_', ' ')} payment...`, 'info', 2000);
                
                setTimeout(async function() {
                    try {
                        let bookingRef = await db.collection('bookings').add({
                            room_id: roomId, room_number: roomNumber, room_type: roomType,
                            hotel_id: hotelId, hotel_name: hotelName, hotel_location: document.getElementById('modalHotelLocation').textContent || '',
                            user_id: currentUser.uid, user_name: name, user_email: email, user_phone: phone,
                            check_in_date: checkIn, check_out_date: checkOut,
                            guests: guests, nights: nights,
                            price_per_night: price, room_capacity: roomCapacity,
                            extra_guests: extraGuests, extra_guest_fee_per_night: EXTRA_GUEST_FEE,
                            extra_guest_total: extraGuestFeeTotal,
                            total_price: totalPrice,
                            payment_method: selectedPaymentMethod,
                            payment_status: 'paid',
                            status: 'confirmed', 
                            booking_date: new Date().toISOString()
                        });
                        
                        let paymentMethodDisplay = selectedPaymentMethod === 'credit_card' ? '💳 Credit Card' : 
                                                   selectedPaymentMethod === 'gcash' ? '📱 GCash' : 
                                                   selectedPaymentMethod === 'paypal' ? '🅿️ PayPal' : '🏦 Bank Transfer';
                        
                        showToast('Payment Successful!', `₱${totalPrice.toLocaleString()} paid via ${paymentMethodDisplay}`, 'success', 4000);
                        
                        showInvoice({
                            check_in_date: checkIn,
                            check_out_date: checkOut,
                            user_name: name,
                            user_email: email,
                            user_phone: phone,
                            guests: guests,
                            price_per_night: price,
                            extra_guests: extraGuests,
                            extra_guest_total: extraGuestFeeTotal,
                            total_price: totalPrice,
                            nights: nights
                        }, hotelName, document.getElementById('modalHotelLocation').textContent || hotelName, roomNumber, roomType, nights, totalPrice, paymentMethodDisplay, bookingRef.id);
                        
                        document.getElementById('bookingForm').reset();
                        closeBookingModal();
                        
                    } catch (error) { 
                        showToast('Booking Error', error.message, 'error', 4000);
                    }
                }, 1500);
            });
        }
        
        function escapeHtml(text) { if (!text) return ''; let div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        
        let input = document.getElementById('destinationInput');
        let autocompleteList = document.getElementById('autocomplete-list');
        if (input) {
            input.addEventListener('input', function() {
                let value = this.value.toLowerCase();
                autocompleteList.innerHTML = '';
                if (!value || value.length < 2) return;
                let locations = new Set();
                for (let i = 0; i < allHotels.length; i++) {
                    if (allHotels[i].location) {
                        let parts = allHotels[i].location.split(',');
                        for (let p = 0; p < parts.length; p++) {
                            let cleanPart = parts[p].trim();
                            if (cleanPart.toLowerCase().indexOf(value) !== -1) locations.add(cleanPart);
                        }
                    }
                }
                let matches = [];
                let locs = Array.from(locations);
                for (let i = 0; i < locs.length; i++) matches.push(locs[i]);
                for (let i = 0; i < philippineDestinations.length; i++) {
                    if (philippineDestinations[i].toLowerCase().indexOf(value) !== -1) matches.push(philippineDestinations[i]);
                }
                let uniqueMatches = [];
                for (let i = 0; i < matches.length; i++) { if (uniqueMatches.indexOf(matches[i]) === -1) uniqueMatches.push(matches[i]); }
                uniqueMatches = uniqueMatches.slice(0, 10);
                for (let i = 0; i < uniqueMatches.length; i++) {
                    let match = uniqueMatches[i];
                    let div = document.createElement('div');
                    div.textContent = match;
                    div.onclick = (function(m) { return function() { input.value = m; autocompleteList.innerHTML = ''; filterHotelsByDestination(m); document.getElementById('hotelsSection').scrollIntoView({ behavior: 'smooth' }); }; })(match);
                    autocompleteList.appendChild(div);
                }
            });
            document.addEventListener('click', function(e) { if (e.target !== input) autocompleteList.innerHTML = ''; });
        }
        
        let searchForm = document.getElementById('searchForm');
        if (searchForm) { searchForm.addEventListener('submit', function(e) { e.preventDefault(); performSearch(); return false; }); }
        
        initDatePickers();
        loadDestinations();
        loadHotelsFromFirebase();
    </script>
</body>
</html>