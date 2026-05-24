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
    <title>Luxestay – Luxury Hotel Booking Philippines</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Flatpickr CSS for beautiful date pickers -->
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
        .booking-modal-content { background: white; border-radius: 24px; padding: 32px; max-width: 550px; width: 90%; max-height: 90vh; overflow-y: auto; }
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
        
        /* Toast Notification Styles */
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
        .toast:hover {
            transform: translateX(-4px);
        }
        .toast-success { border-left-color: #10B981; }
        .toast-error { border-left-color: #EF4444; }
        .toast-info { border-left-color: #3B82F6; }
        .toast-warning { border-left-color: #F59E0B; }
        .toast-icon {
            font-size: 22px;
            flex-shrink: 0;
        }
        .toast-content {
            flex: 1;
        }
        .toast-title {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 2px;
        }
        .toast-message {
            font-size: 13px;
            color: #6B7280;
            line-height: 1.4;
        }
        .toast-close {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #9CA3AF;
            padding: 0 4px;
            flex-shrink: 0;
        }
        .toast-close:hover { color: #4B5563; }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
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
        .autocomplete-items div {
            padding: 10px 16px;
            cursor: pointer;
            font-size: 14px;
        }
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
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <div class="logo-icon">L</div>
                    <span class="logo-text">Luxestay</span>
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
        <div class="container">© 2026 Luxestay. All rights reserved. Discover the best of the Philippines.</div>
    </div>

    <!-- Toast Container -->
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
                <div class="modal-hotel-location">
                    <span>📍</span>
                    <span id="modalHotelLocation"></span>
                </div>
                <div class="modal-rating" id="modalRating"></div>
                <div id="modalAmenities" class="modal-amenities"></div>
                <p id="modalHotelDescription" style="color: #4B5563; line-height: 1.6;"></p>
                
                <div class="modal-section-title">🛏️ Available Rooms</div>
                <div id="modalRoomsContainer" class="rooms-grid-modal">
                    <div class="loading">Loading rooms...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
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
                <div id="bookingAvailability" class="availability"></div>
                <div id="priceSummary" class="price-summary" style="display: none;">
                    <p><span>Room rate: ₱<span id="summaryPricePerNight">0</span> x <span id="summaryNights">0</span> nights</span><span>₱<span id="summarySubtotal">0</span></span></p>
                    <p id="extraGuestRow" style="display: none;"><span>Extra guest fee (₱1,000 x <span id="extraGuestCount">0</span> x <span id="extraGuestNights">0</span>)</span><span>₱<span id="extraGuestTotal">0</span></span></p>
                    <p class="total"><span>Total Amount</span><span>₱<span id="summaryTotal">0</span></span></p>
                </div>
                <button type="submit" class="book-btn">Confirm Booking</button>
            </form>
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
        
        // Toast notification system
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
            
            toast.innerHTML = `
                <div class="toast-icon">${icon}</div>
                <div class="toast-content">
                    <div class="toast-title">${escapeHtml(title)}</div>
                    <div class="toast-message">${escapeHtml(message)}</div>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">×</button>
            `;
            
            toast.addEventListener('click', (e) => {
                if (e.target.className !== 'toast-close') {
                    toast.remove();
                }
            });
            
            container.appendChild(toast);
            
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.style.animation = 'fadeOut 0.3s ease-out';
                    setTimeout(() => toast.remove(), 300);
                }
            }, duration);
        }
        
        const philippineDestinations = [
            "Boracay", "Palawan", "El Nido", "Coron", "Cebu", "Bohol", "Siargao", "Banaue",
            "Vigan", "Tagaytay", "Batangas", "Puerto Galera", "Davao", "Camiguin", "Iloilo",
            "Baguio", "La Union", "Zambales", "Subic", "Panglao", "Moalboal", "Oslob",
            "Malapascua", "Siquijor", "Bicol", "Mayon Volcano", "Caramoan", "Kalibo",
            "Dumaguete", "Cagayan de Oro", "Samal Island", "Dinagat Islands"
        ];
        
        let currentUser = null;
        let allHotels = [];
        let allRooms = {};
        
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
                dateFormat: "Y-m-d",
                minDate: today,
                defaultDate: tomorrow,
                onChange: function(selectedDates, dateStr, instance) {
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
            
            checkOutPicker = flatpickr("#checkOut", {
                dateFormat: "Y-m-d",
                minDate: tomorrow,
                defaultDate: dayAfter
            });
            
            bookingCheckInPicker = flatpickr("#bookingCheckIn", {
                dateFormat: "Y-m-d",
                minDate: today,
                onChange: function(selectedDates, dateStr, instance) {
                    if (bookingCheckOutPicker) {
                        bookingCheckOutPicker.set('minDate', dateStr);
                        if (bookingCheckOutPicker.selectedDates[0] && bookingCheckOutPicker.selectedDates[0] <= selectedDates[0]) {
                            const newCheckOut = new Date(selectedDates[0]);
                            newCheckOut.setDate(newCheckOut.getDate() + 1);
                            bookingCheckOutPicker.setDate(newCheckOut);
                        }
                    }
                    updatePriceAndAvailability();
                }
            });
            
            bookingCheckOutPicker = flatpickr("#bookingCheckOut", {
                dateFormat: "Y-m-d",
                minDate: tomorrow,
                onChange: function() {
                    updatePriceAndAvailability();
                }
            });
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
                return '<div class="dest-card" onclick="searchByDestination(\'' + dest.replace(/'/g, "\\'") + '\')">' +
                    '<img src="' + imgUrl + '" alt="' + dest + '" onerror="this.src=\'https://picsum.photos/400/280?random=' + index + '\'">' +
                    '<div class="dest-info"><h3>' + escapeHtml(dest) + '</h3><p>📍 Top tourist destination</p></div>' +
                '</div>';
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
                if (allHotels.length === 0) {
                    document.getElementById('hotels-grid').innerHTML = '<div class="no-results">No hotels available yet. Check back soon!</div>';
                }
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
                    if (room.status === 'active') {
                        rooms.push({ id: doc.id, ...room });
                    }
                });
                allRooms[hotelId] = rooms;
                hotel.rooms = rooms;
                if (rooms.length > 0) {
                    hotel.minPrice = Math.min.apply(null, rooms.map(function(r) { return r.price || 0; }));
                }
                return rooms;
            } catch (error) {
                console.error('Error loading rooms:', hotelId, error);
                hotel.rooms = [];
                return [];
            }
        }
        
        function openHotelDetailsModal(hotelId) {
            var hotel = null;
            for (var i = 0; i < allHotels.length; i++) {
                if (allHotels[i].id === hotelId) {
                    hotel = allHotels[i];
                    break;
                }
            }
            if (!hotel) return;
            
            document.getElementById('modalHotelName').textContent = hotel.name;
            document.getElementById('modalHotelLocation').textContent = hotel.location;
            document.getElementById('modalHotelDescription').textContent = hotel.description || 'No description available.';
            document.getElementById('modalHotelImage').src = hotel.image || DEFAULT_IMAGE;
            document.getElementById('modalHotelImage').onerror = function() { this.src = DEFAULT_IMAGE; };
            
            var rating = hotel.rating || 0;
            var starsHtml = '';
            for (var s = 0; s < Math.floor(rating); s++) starsHtml += '★';
            for (var s = starsHtml.length; s < 5; s++) starsHtml += '☆';
            document.getElementById('modalRating').innerHTML = '<span class="stars">' + starsHtml + '</span> <span>' + rating + '/5 (' + (hotel.reviews || 0) + ' reviews)</span>';
            
            var amenities = hotel.amenities || [];
            var amenitiesHtml = '';
            for (var a = 0; a < amenities.length; a++) {
                amenitiesHtml += '<span class="amenity">' + escapeHtml(amenities[a]) + '</span>';
            }
            document.getElementById('modalAmenities').innerHTML = amenitiesHtml;
            
            var rooms = allRooms[hotelId] || [];
            var roomsHtml = '';
            if (rooms.length > 0) {
                for (var r = 0; r < rooms.length; r++) {
                    var room = rooms[r];
                    var roomImage = room.image || DEFAULT_IMAGE;
                    roomsHtml += '<div class="room-card-modal"><img src="' + roomImage + '" onerror="this.src=\'' + DEFAULT_IMAGE + '\'"><div class="room-info"><div class="room-number">Room ' + escapeHtml(room.room_number) + '</div><div class="room-type">' + escapeHtml(room.room_type) + '</div><div class="room-price">₱' + (room.price || 0) + ' <span style="font-size:12px;">/night</span></div><div class="room-details">👥 Max ' + (room.capacity || 2) + ' guests | 📍 Floor ' + (room.floor || 'N/A') + '</div><div class="room-details">' + (room.description ? escapeHtml(room.description.substring(0, 80)) + (room.description.length > 80 ? '...' : '') : 'No description') + '</div><button class="book-now-btn" onclick="closeHotelDetailsModal(); openBookingModal(\'' + hotel.id + '\', \'' + escapeHtml(hotel.name).replace(/'/g, "\\'") + '\', \'' + room.id + '\', \'' + escapeHtml(room.room_number).replace(/'/g, "\\'") + '\', ' + (room.price || 0) + ', ' + (room.capacity || 2) + ')">Book Now</button></div></div>';
                }
                document.getElementById('modalRoomsContainer').innerHTML = roomsHtml;
            } else {
                document.getElementById('modalRoomsContainer').innerHTML = '<div class="empty-state">No rooms available for this hotel yet.</div>';
            }
            
            document.getElementById('hotelDetailsModal').style.display = 'flex';
        }
        
        function closeHotelDetailsModal() {
            document.getElementById('hotelDetailsModal').style.display = 'none';
        }
        
        function displayHotels(hotels) {
            if (!hotels || hotels.length === 0) {
                document.getElementById('hotels-grid').innerHTML = '<div class="no-results">No hotels found. Try a different destination in the Philippines!</div>';
                return;
            }
            
            var hotelsHtml = '';
            for (var h = 0; h < hotels.length; h++) {
                var hotel = hotels[h];
                var rooms = allRooms[hotel.id] || [];
                var hotelImage = hotel.image && hotel.image !== '' ? hotel.image : DEFAULT_IMAGE;
                var roomsPreview = '';
                for (var r = 0; r < Math.min(rooms.length, 2); r++) {
                    var room = rooms[r];
                    roomsPreview += '<div class="room-item"><div class="room-info"><h4>' + escapeHtml(room.room_type) + ' - Room ' + escapeHtml(room.room_number) + '</h4><p>₱' + (room.price || 0) + '/night | 👥 Max ' + (room.capacity || 2) + '</p></div><button class="btn-book-room" onclick="event.stopPropagation(); openBookingModal(\'' + hotel.id + '\', \'' + escapeHtml(hotel.name).replace(/'/g, "\\'") + '\', \'' + room.id + '\', \'' + escapeHtml(room.room_number).replace(/'/g, "\\'") + '\', ' + (room.price || 0) + ', ' + (room.capacity || 2) + ')">Book</button></div>';
                }
                
                hotelsHtml += '<div class="hotel-card" onclick="openHotelDetailsModal(\'' + hotel.id + '\')"><img src="' + hotelImage + '" alt="' + escapeHtml(hotel.name) + '" onerror="this.src=\'' + DEFAULT_IMAGE + '\'"><div class="hotel-info"><h3 class="hotel-name">' + escapeHtml(hotel.name) + '</h3><p class="hotel-location">📍 ' + escapeHtml(hotel.location) + '</p>' + (hotel.description ? '<p class="hotel-description">' + escapeHtml(hotel.description.substring(0, 100)) + (hotel.description.length > 100 ? '...' : '') + '</p>' : '') + '<div class="rating"><span class="stars">';
                var rating = hotel.rating || 0;
                for (var s = 0; s < Math.floor(rating); s++) hotelsHtml += '★';
                for (var s = hotelsHtml.length - (hotelsHtml.match(/★/g) || []).length; s < 5; s++) hotelsHtml += '☆';
                hotelsHtml += '</span><span>' + rating + '/5</span></div><div class="amenities">';
                var amenities = hotel.amenities || [];
                for (var a = 0; a < Math.min(amenities.length, 4); a++) {
                    hotelsHtml += '<span class="amenity">' + escapeHtml(amenities[a]) + '</span>';
                }
                hotelsHtml += '</div>';
                if (rooms.length > 0) {
                    hotelsHtml += '<div class="rooms-container"><div style="font-size:13px; font-weight:600; margin-bottom:8px;">Quick Book:</div>' + roomsPreview;
                    if (rooms.length > 2) {
                        hotelsHtml += '<div style="text-align:center; margin-top:8px;"><button class="btn-view-details" onclick="event.stopPropagation(); openHotelDetailsModal(\'' + hotel.id + '\')">View all ' + rooms.length + ' rooms →</button></div>';
                    }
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
            var searchTerm = destination.toLowerCase();
            var filtered = [];
            for (var i = 0; i < allHotels.length; i++) {
                var hotel = allHotels[i];
                if ((hotel.location && hotel.location.toLowerCase().indexOf(searchTerm) !== -1) ||
                    (hotel.name && hotel.name.toLowerCase().indexOf(searchTerm) !== -1)) {
                    filtered.push(hotel);
                }
            }
            displayHotels(filtered);
            updateSearchResultInfo(filtered.length, destination);
        }
        
        function updateSearchResultInfo(count, searchTerm) {
            var infoEl = document.getElementById('searchResultInfo');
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
            
            let extraGuests = 0;
            let extraGuestFeeTotal = 0;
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
            
            window.currentNights = nights;
            window.currentTotalPrice = totalPrice;
            window.currentExtraGuestFee = extraGuestFeeTotal;
        }
        
        async function checkRoomAvailability(roomId, checkIn, checkOut) {
            var bookingsRef = db.collection('bookings');
            var q = bookingsRef.where('room_id', '==', roomId);
            var snapshot = await q.get();
            var checkInDate = new Date(checkIn);
            var checkOutDate = new Date(checkOut);
            var isAvailable = true;
            snapshot.forEach(function(doc) {
                var booking = doc.data();
                var bookingCheckIn = new Date(booking.check_in_date);
                var bookingCheckOut = new Date(booking.check_out_date);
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
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1500);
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
            
            setTimeout(() => {
                updatePriceAndAvailability();
            }, 100);
        }
        
        function closeBookingModal() { 
            document.getElementById('bookingModal').style.display = 'none'; 
            document.getElementById('priceSummary').style.display = 'none';
        }
        
        // Replace the booking form submission handler (around line 1100) with this:

               // Replace the booking form submission handler with this:

        var bookingForm = document.getElementById('bookingForm');
        if (bookingForm) {
            bookingForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                var roomId = document.getElementById('bookingRoomId').value;
                var hotelId = document.getElementById('bookingHotelId').value;
                var hotelName = document.getElementById('bookingHotelName').value;
                var price = parseInt(document.getElementById('bookingPricePerNight').value);
                var roomCapacity = parseInt(document.getElementById('roomCapacity').value);
                var checkIn = document.getElementById('bookingCheckIn').value;
                var checkOut = document.getElementById('bookingCheckOut').value;
                var guests = parseInt(document.getElementById('bookingGuests').value);
                var name = document.getElementById('bookingName').value;
                var email = document.getElementById('bookingEmail').value;
                var phone = document.getElementById('bookingPhone').value;
                
                if (!checkIn || !checkOut) {
                    showToast('Missing Information', 'Please select check-in and check-out dates', 'warning', 3000);
                    return;
                }
                
                var roomNumber = '';
                var roomType = '';
                try {
                    var roomDoc = await db.collection('hotels').doc(hotelId).collection('rooms').doc(roomId).get();
                    if (roomDoc.exists) {
                        roomNumber = roomDoc.data().room_number || '';
                        roomType = roomDoc.data().room_type || '';
                    }
                } catch(e) {}
                
                var isAvailable = await checkRoomAvailability(roomId, checkIn, checkOut);
                if (!isAvailable) { 
                    showToast('Booking Failed', 'Room is no longer available for the selected dates', 'error', 4000);
                    return;
                }
                
                var nights = Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24));
                var roomSubtotal = price * nights;
                var extraGuests = guests > roomCapacity ? guests - roomCapacity : 0;
                var extraGuestFeeTotal = extraGuests * EXTRA_GUEST_FEE * nights;
                var totalPrice = roomSubtotal + extraGuestFeeTotal;
                
                try {
                    await db.collection('bookings').add({
                        room_id: roomId, room_number: roomNumber, room_type: roomType,
                        hotel_id: hotelId, hotel_name: hotelName,
                        user_id: currentUser.uid, user_name: name, user_email: email, user_phone: phone,
                        check_in_date: checkIn, check_out_date: checkOut,
                        guests: guests, nights: nights,
                        price_per_night: price, room_capacity: roomCapacity,
                        extra_guests: extraGuests, extra_guest_fee_per_night: EXTRA_GUEST_FEE,
                        extra_guest_total: extraGuestFeeTotal,
                        total_price: totalPrice,
                        status: 'confirmed', booking_date: new Date().toISOString()
                    });
                    
                    showToast('Booking Confirmed!', `${hotelName} - Room ${roomNumber} | ₱${totalPrice.toLocaleString()} total`, 'success', 5000);
                    
                    // Reset the form and close modal
                    document.getElementById('bookingForm').reset();
                    closeBookingModal();
                    
                } catch (error) { 
                    showToast('Booking Error', error.message, 'error', 4000);
                }
            });
        }
        
        function escapeHtml(text) { if (!text) return ''; var div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        
        var input = document.getElementById('destinationInput');
        var autocompleteList = document.getElementById('autocomplete-list');
        if (input) {
            input.addEventListener('input', function() {
                var value = this.value.toLowerCase();
                autocompleteList.innerHTML = '';
                if (!value || value.length < 2) return;
                var locations = new Set();
                for (var i = 0; i < allHotels.length; i++) {
                    if (allHotels[i].location) {
                        var parts = allHotels[i].location.split(',');
                        for (var p = 0; p < parts.length; p++) {
                            var cleanPart = parts[p].trim();
                            if (cleanPart.toLowerCase().indexOf(value) !== -1) {
                                locations.add(cleanPart);
                            }
                        }
                    }
                }
                var matches = [];
                var locs = Array.from(locations);
                for (var i = 0; i < locs.length; i++) matches.push(locs[i]);
                for (var i = 0; i < philippineDestinations.length; i++) {
                    if (philippineDestinations[i].toLowerCase().indexOf(value) !== -1) {
                        matches.push(philippineDestinations[i]);
                    }
                }
                var uniqueMatches = [];
                for (var i = 0; i < matches.length; i++) {
                    if (uniqueMatches.indexOf(matches[i]) === -1) uniqueMatches.push(matches[i]);
                }
                uniqueMatches = uniqueMatches.slice(0, 10);
                for (var i = 0; i < uniqueMatches.length; i++) {
                    var match = uniqueMatches[i];
                    var div = document.createElement('div');
                    div.textContent = match;
                    div.onclick = (function(m) {
                        return function() {
                            input.value = m;
                            autocompleteList.innerHTML = '';
                            filterHotelsByDestination(m);
                            document.getElementById('hotelsSection').scrollIntoView({ behavior: 'smooth' });
                        };
                    })(match);
                    autocompleteList.appendChild(div);
                }
            });
            document.addEventListener('click', function(e) { if (e.target !== input) autocompleteList.innerHTML = ''; });
        }
        
        var searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) { e.preventDefault(); performSearch(); return false; });
        }
        
        initDatePickers();
        loadDestinations();
        loadHotelsFromFirebase();
    </script>
</body>
</html>