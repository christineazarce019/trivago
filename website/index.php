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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxestay – Luxury Hotel Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        .header-actions { display: flex; gap: 20px; align-items: center; }
        .signin-btn {
            background: #A08B7A;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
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
        .dest-card img { width: 100%; height: 320px; object-fit: cover; }
        .dest-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 24px;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            color: white;
        }
        .dest-info h3 { font-size: 20px; font-weight: 600; margin-bottom: 4px; }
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
        .hotel-card img { width: 100%; height: 220px; object-fit: cover; }
        .hotel-info { padding: 20px; }
        .hotel-name { font-size: 20px; font-weight: 600; margin-bottom: 6px; }
        .hotel-location { color: #8B7E72; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px; }
        .rating { display: flex; align-items: center; gap: 6px; margin-bottom: 12px; }
        .stars { color: #FFB800; font-weight: 600; }
        .amenities { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
        .amenity { font-size: 12px; background: #F0EBE3; padding: 5px 12px; border-radius: 30px; }
        .price-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
        }
        .original-price { text-decoration: line-through; font-size: 14px; color: #999; }
        .current-price { font-size: 24px; font-weight: 700; color: #A08B7A; }
        .btn-view { background: #A08B7A; color: white; border: none; padding: 10px 20px; border-radius: 30px; cursor: pointer; font-weight: 600; transition: background 0.2s; }
        .btn-view:hover { background: #8B7665; }
        .footer {
            background: #5A4A3A;
            color: white;
            padding: 40px 0;
            text-align: center;
        }
        .loading { text-align: center; padding: 60px; background: white; border-radius: 24px; }
        .no-results { text-align: center; padding: 60px; background: white; border-radius: 24px; color: #6B7280; }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            border-radius: 24px;
            padding: 32px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .modal-header h2 { font-size: 24px; font-weight: 600; }
        .close-modal { background: none; border: none; font-size: 28px; cursor: pointer; color: #6B7280; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #374151; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #E5E7EB; border-radius: 8px; }
        .book-btn { background: #A08B7A; color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .book-btn:hover { background: #8B7665; }
        .availability { padding: 12px; background: #F3F4F6; border-radius: 8px; margin-bottom: 16px; text-align: center; }
        .available { color: #10B981; font-weight: 600; }
        .unavailable { color: #EF4444; font-weight: 600; }
        
        /* Autocomplete styles */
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
        .autocomplete-items div:hover {
            background: #F0EBE3;
        }
        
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
        }
    </style>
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
                <p>Compare prices from hundreds of hotels worldwide and find the perfect stay for your next journey</p>
            </div>
            <div class="search-card">
                <form id="searchForm">
                    <div class="search-grid">
                        <div class="search-field">
                            <label>Destination</label>
                            <input type="text" name="destination" id="destinationInput" placeholder="Where to?" autocomplete="off">
                            <div id="autocomplete-list" class="autocomplete-items"></div>
                        </div>
                        <div class="search-field">
                            <label>Check‑in</label>
                            <input type="date" name="check_in" id="checkIn">
                        </div>
                        <div class="search-field">
                            <label>Check‑out</label>
                            <input type="date" name="check_out" id="checkOut">
                        </div>
                        <div class="search-field">
                            <label>Guests</label>
                            <select name="guests" id="guests">
                                <option>1 Guest</option>
                                <option>2 Guests</option>
                                <option>3 Guests</option>
                                <option>4 Guests</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-search">Search Hotels</button>
                </form>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="container">
            <div class="section-header">
                <div><h2 class="section-title">Popular Destinations</h2><p style="color:#8B7E72;">Explore our most sought‑after locations</p></div>
            </div>
            <div id="destinations-grid" class="destinations-grid">
                <div class="loading">Loading destinations...</div>
            </div>
        </div>
    </div>

    <div class="section" style="background:#F0EBE3;">
        <div class="container">
            <div class="section-header">
                <div><h2 class="section-title">Available Hotels</h2><p style="color:#8B7E72;">Hand‑picked luxury accommodations</p></div>
            </div>
            <div id="hotels-grid" class="hotels-grid">
                <div class="loading">Loading hotels...</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">© 2026 Luxestay. All rights reserved.</div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Book Your Stay</h2>
                <button class="close-modal" onclick="closeBookingModal()">&times;</button>
            </div>
            <div id="bookingDetails"></div>
            <form id="bookingForm">
                <input type="hidden" id="bookingHotelId">
                <input type="hidden" id="bookingHotelName">
                <input type="hidden" id="bookingPrice">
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
                    <input type="date" id="bookingCheckIn" required>
                </div>
                <div class="form-group">
                    <label>Check-out Date</label>
                    <input type="date" id="bookingCheckOut" required>
                </div>
                <div class="form-group">
                    <label>Number of Guests</label>
                    <input type="number" id="bookingGuests" min="1" max="10" value="2" required>
                </div>
                <div id="bookingAvailability" class="availability"></div>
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
        
        const destinationsList = ["Maldives", "Santorini", "Bali", "Dubai", "Paris", "New York", "Tokyo", "Phuket", "Barcelona", "Rome", "London", "Singapore", "Sydney", "Cape Town", "Bangkok", "Istanbul", "Los Angeles", "Miami", "Amsterdam", "Vienna"];
        let currentUser = null;
        let allHotels = [];
        
        // Get current user
        auth.onAuthStateChanged((user) => {
            currentUser = user;
            if (user && document.getElementById('bookingEmail')) {
                document.getElementById('bookingEmail').value = user.email;
                document.getElementById('bookingName').value = user.displayName || '';
            }
        });
        
        // Load destinations (static for now)
        async function loadDestinations() {
            const destinationsHtml = destinationsList.slice(0, 8).map((dest, index) => `
                <div class="dest-card" onclick="searchByDestination('${dest}')">
                    <img src="https://picsum.photos/400/320?random=${index}" alt="${dest}">
                    <div class="dest-info"><h3>${escapeHtml(dest)}</h3><p>Explore hotels</p></div>
                </div>
            `).join('');
            document.getElementById('destinations-grid').innerHTML = destinationsHtml;
        }
        
        function searchByDestination(destination) {
            document.getElementById('destinationInput').value = destination;
            filterHotelsByDestination(destination);
        }
        
        // Load hotels from Firebase (only approved hotels)
        async function loadHotelsFromFirebase() {
            try {
                const hotelsRef = db.collection('hotels');
                const q = hotelsRef.where('status', '==', 'approved');
                const snapshot = await q.get();
                
                allHotels = [];
                snapshot.forEach(doc => {
                    allHotels.push({ id: doc.id, ...doc.data() });
                });
                
                // Sort by rating (highest first)
                allHotels.sort((a, b) => (b.rating || 0) - (a.rating || 0));
                
                displayHotels(allHotels);
                
                if (allHotels.length === 0) {
                    document.getElementById('hotels-grid').innerHTML = '<div class="no-results">No hotels available yet. Check back soon!</div>';
                }
                
            } catch (error) {
                console.error('Error loading hotels:', error);
                document.getElementById('hotels-grid').innerHTML = '<div class="no-results">Error loading hotels. Please refresh the page.</div>';
            }
        }
        
        function displayHotels(hotels) {
            if (hotels.length === 0) {
                document.getElementById('hotels-grid').innerHTML = '<div class="no-results">No hotels found. Try a different destination!</div>';
                return;
            }
            
            const hotelsHtml = hotels.map(hotel => `
                <div class="hotel-card">
                    <img src="${hotel.image}" onerror="this.src='https://via.placeholder.com/380x220?text=Hotel+Image'">
                    <div class="hotel-info">
                        <h3 class="hotel-name">${escapeHtml(hotel.name)}</h3>
                        <p class="hotel-location">📍 ${escapeHtml(hotel.location)} • ${hotel.reviews || 0} reviews</p>
                        <div class="rating">
                            <span class="stars">${'★'.repeat(Math.floor(hotel.rating || 0))}${'☆'.repeat(5 - Math.floor(hotel.rating || 0))}</span>
                            <span>${hotel.rating || 0}/5</span>
                        </div>
                        <div class="amenities">
                            ${(hotel.amenities || []).slice(0, 3).map(a => `<span class="amenity">${escapeHtml(a)}</span>`).join('')}
                        </div>
                        <div class="price-section">
                            <div>
                                <span class="original-price">$${hotel.originalPrice}</span>
                                <span class="current-price">$${hotel.price}</span>
                                <span style="font-size:14px;">/night</span>
                            </div>
                            <button class="btn-view" onclick="openBookingModal('${hotel.id}', '${escapeHtml(hotel.name)}', ${hotel.price})">Book Now</button>
                        </div>
                    </div>
                </div>
            `).join('');
            
            document.getElementById('hotels-grid').innerHTML = hotelsHtml;
        }
        
        function filterHotelsByDestination(destination) {
            if (!destination || destination === '') {
                displayHotels(allHotels);
                return;
            }
            
            const filtered = allHotels.filter(hotel => 
                hotel.location.toLowerCase().includes(destination.toLowerCase()) ||
                hotel.name.toLowerCase().includes(destination.toLowerCase())
            );
            displayHotels(filtered);
        }
        
        // Search form handler
        document.getElementById('searchForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const destination = document.getElementById('destinationInput').value;
            filterHotelsByDestination(destination);
        });
        
        // Check availability
        async function checkAvailability(hotelId, checkIn, checkOut) {
            const bookingsRef = db.collection('bookings');
            const q = bookingsRef.where('hotel_id', '==', hotelId);
            const snapshot = await q.get();
            
            const checkInDate = new Date(checkIn);
            const checkOutDate = new Date(checkOut);
            
            let isAvailable = true;
            snapshot.forEach(doc => {
                const booking = doc.data();
                const bookingCheckIn = new Date(booking.check_in);
                const bookingCheckOut = new Date(booking.check_out);
                
                // Check if dates overlap
                if ((checkInDate >= bookingCheckIn && checkInDate < bookingCheckOut) ||
                    (checkOutDate > bookingCheckIn && checkOutDate <= bookingCheckOut) ||
                    (checkInDate <= bookingCheckIn && checkOutDate >= bookingCheckOut)) {
                    isAvailable = false;
                }
            });
            
            return isAvailable;
        }
        
        async function openBookingModal(hotelId, hotelName, price) {
            if (!currentUser) {
                alert('Please sign in to book a hotel');
                window.location.href = 'login.php';
                return;
            }
            
            document.getElementById('bookingHotelId').value = hotelId;
            document.getElementById('bookingHotelName').value = hotelName;
            document.getElementById('bookingPrice').value = price;
            document.getElementById('bookingName').value = currentUser.displayName || '';
            document.getElementById('bookingEmail').value = currentUser.email;
            
            // Set default dates (tomorrow and day after)
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const dayAfter = new Date();
            dayAfter.setDate(dayAfter.getDate() + 2);
            
            document.getElementById('bookingCheckIn').value = tomorrow.toISOString().split('T')[0];
            document.getElementById('bookingCheckOut').value = dayAfter.toISOString().split('T')[0];
            
            document.getElementById('bookingDetails').innerHTML = `
                <div style="background:#F3F4F6; padding:16px; border-radius:12px; margin-bottom:16px;">
                    <h3 style="margin-bottom:8px;">🏨 ${escapeHtml(hotelName)}</h3>
                    <p>💰 $${price} per night</p>
                </div>
            `;
            
            document.getElementById('bookingModal').style.display = 'flex';
            await checkAvailabilityAndDisplay(hotelId);
        }
        
        async function checkAvailabilityAndDisplay(hotelId) {
            const checkIn = document.getElementById('bookingCheckIn').value;
            const checkOut = document.getElementById('bookingCheckOut').value;
            
            if (checkIn && checkOut) {
                const isAvailable = await checkAvailability(hotelId, checkIn, checkOut);
                const availDiv = document.getElementById('bookingAvailability');
                if (isAvailable) {
                    availDiv.innerHTML = '<span class="available">✓ Rooms available for selected dates!</span>';
                    availDiv.className = 'availability available';
                } else {
                    availDiv.innerHTML = '<span class="unavailable">✗ Sorry, no rooms available for selected dates</span>';
                    availDiv.className = 'availability unavailable';
                }
            }
        }
        
        document.getElementById('bookingCheckIn').addEventListener('change', () => {
            const hotelId = document.getElementById('bookingHotelId').value;
            checkAvailabilityAndDisplay(hotelId);
        });
        
        document.getElementById('bookingCheckOut').addEventListener('change', () => {
            const hotelId = document.getElementById('bookingHotelId').value;
            checkAvailabilityAndDisplay(hotelId);
        });
        
        function closeBookingModal() {
            document.getElementById('bookingModal').style.display = 'none';
        }
        
        document.getElementById('bookingForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const hotelId = document.getElementById('bookingHotelId').value;
            const hotelName = document.getElementById('bookingHotelName').value;
            const price = parseInt(document.getElementById('bookingPrice').value);
            const checkIn = document.getElementById('bookingCheckIn').value;
            const checkOut = document.getElementById('bookingCheckOut').value;
            const guests = parseInt(document.getElementById('bookingGuests').value);
            const name = document.getElementById('bookingName').value;
            const email = document.getElementById('bookingEmail').value;
            const phone = document.getElementById('bookingPhone').value;
            
            // Check availability again before booking
            const isAvailable = await checkAvailability(hotelId, checkIn, checkOut);
            if (!isAvailable) {
                alert('Sorry, the room is no longer available for the selected dates.');
                return;
            }
            
            const nights = Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24));
            const totalPrice = price * nights;
            
            try {
                await db.collection('bookings').add({
                    hotel_id: hotelId,
                    hotel_name: hotelName,
                    user_id: currentUser.uid,
                    user_name: name,
                    user_email: email,
                    user_phone: phone,
                    check_in: checkIn,
                    check_out: checkOut,
                    guests: guests,
                    nights: nights,
                    price_per_night: price,
                    total_price: totalPrice,
                    status: 'confirmed',
                    booking_date: new Date().toISOString()
                });
                
                alert(`✅ Booking confirmed!\n\nHotel: ${hotelName}\nDates: ${checkIn} to ${checkOut}\nNights: ${nights}\nTotal: $${totalPrice}\n\nA confirmation has been sent to your email.`);
                closeBookingModal();
                loadHotelsFromFirebase();
            } catch (error) {
                console.error(error);
                alert('Error making booking: ' + error.message);
            }
        });
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Autocomplete for destination input
        const input = document.getElementById('destinationInput');
        const autocompleteList = document.getElementById('autocomplete-list');
        
        if (input) {
            input.addEventListener('input', function() {
                const value = this.value.toLowerCase();
                autocompleteList.innerHTML = '';
                if (!value) return;
                
                const matches = destinationsList.filter(dest => dest.toLowerCase().includes(value));
                matches.forEach(match => {
                    const div = document.createElement('div');
                    div.textContent = match;
                    div.addEventListener('click', () => {
                        input.value = match;
                        autocompleteList.innerHTML = '';
                        filterHotelsByDestination(match);
                    });
                    autocompleteList.appendChild(div);
                });
            });
            
            document.addEventListener('click', (e) => {
                if (e.target !== input) {
                    autocompleteList.innerHTML = '';
                }
            });
        }
        
        // Set min date for check-in to today
        const today = new Date().toISOString().split('T')[0];
        const checkInField = document.getElementById('checkIn');
        const checkOutField = document.getElementById('checkOut');
        if (checkInField) checkInField.min = today;
        if (checkOutField) checkOutField.min = today;
        
        // Initialize
        loadDestinations();
        loadHotelsFromFirebase();
    </script>
</body>
</html>