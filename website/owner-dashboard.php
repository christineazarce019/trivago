<?php 
session_start();

// Check if user is logged in and is owner
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'owner') {
    header('Location: login.php');
    exit;
}

$user_name = $_SESSION['user_name'];
$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard | Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F3F4F6; color: #1F2937; }
        
        .top-nav { background: white; border-bottom: 1px solid #E5E7EB; position: sticky; top: 0; z-index: 100; }
        .nav-container { max-width: 1400px; margin: 0 auto; padding: 0 24px; display: flex; justify-content: space-between; align-items: center; height: 70px; }
        .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo-icon { width: 40px; height: 40px; background: #A08B7A; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px; }
        .logo-text { font-size: 22px; font-weight: 600; color: #5A4A3A; }
        
        .nav-tabs { display: flex; gap: 8px; background: #F3F4F6; padding: 4px; border-radius: 12px; }
        .nav-tab { padding: 8px 24px; border: none; background: none; font-size: 14px; font-weight: 500; cursor: pointer; border-radius: 8px; transition: all 0.2s; color: #6B7280; }
        .nav-tab.active { background: white; color: #A08B7A; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .nav-tab:hover:not(.active) { background: rgba(160,139,122,0.1); color: #A08B7A; }
        
        .user-info { display: flex; align-items: center; gap: 16px; background: #F3F4F6; padding: 8px 16px; border-radius: 40px; }
        .user-name { font-weight: 600; color: #1F2937; }
        .logout-btn { background: none; border: none; color: #DC2626; cursor: pointer; font-weight: 500; text-decoration: none; }
        .logout-btn:hover { color: #B91C1C; }
        
        .dashboard-container { max-width: 1400px; margin: 0 auto; padding: 32px 24px; }
        .page { display: none; }
        .page.active { display: block; }
        
        .welcome-banner { background: linear-gradient(135deg, #A08B7A 0%, #8B7665 100%); border-radius: 20px; padding: 32px; margin-bottom: 32px; color: white; }
        .welcome-banner h2 { font-size: 28px; font-weight: 600; margin-bottom: 8px; }
        .welcome-banner p { opacity: 0.9; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .stat-card h3 { font-size: 14px; font-weight: 600; color: #6B7280; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-number { font-size: 36px; font-weight: 700; }
        .stat-total .stat-number { color: #A08B7A; }
        .stat-approved .stat-number { color: #10B981; }
        .stat-pending .stat-number { color: #F59E0B; }
        .stat-revenue .stat-number { color: #A08B7A; }
        
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .section-title { font-size: 20px; font-weight: 600; color: #1F2937; }
        .view-all { color: #A08B7A; text-decoration: none; font-size: 14px; cursor: pointer; }
        
        .recent-hotels-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .recent-hotel-card { background: white; border-radius: 12px; overflow: hidden; display: flex; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .recent-hotel-img { width: 100px; height: 100px; object-fit: cover; }
        .recent-hotel-info { flex: 1; padding: 12px; }
        .recent-hotel-name { font-size: 16px; font-weight: 600; margin-bottom: 4px; }
        .recent-hotel-status { font-size: 12px; padding: 2px 8px; border-radius: 20px; display: inline-block; }
        .status-approved { background: #D1FAE5; color: #065F46; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-rejected { background: #FEE2E2; color: #991B1B; }
        
        .hotels-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .hotel-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .hotel-card:hover { transform: translateY(-4px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .hotel-card img { width: 100%; height: 160px; object-fit: cover; }
        .hotel-card .info { padding: 16px; }
        .hotel-card h3 { font-size: 18px; margin-bottom: 4px; }
        .hotel-card .location { color: #6B7280; font-size: 13px; margin-bottom: 8px; }
        .hotel-card .price { font-size: 20px; font-weight: 700; color: #A08B7A; margin: 12px 0; }
        .hotel-card .original-price { font-size: 14px; text-decoration: line-through; color: #999; margin-left: 8px; }
        .card-actions { display: flex; gap: 12px; border-top: 1px solid #E5E7EB; padding-top: 12px; margin-top: 12px; }
        .edit-btn, .delete-btn { flex: 1; padding: 8px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .edit-btn { background: #F3F4F6; color: #374151; }
        .edit-btn:hover { background: #E5E7EB; }
        .delete-btn { background: #FEE2E2; color: #DC2626; }
        .delete-btn:hover { background: #FECACA; }
        
        .add-hotel-btn { background: #A08B7A; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; margin-bottom: 20px; }
        .add-hotel-btn:hover { background: #8B7665; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .modal-content { background: white; border-radius: 16px; padding: 32px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .modal-header h2 { font-size: 24px; font-weight: 600; }
        .close-modal { background: none; border: none; font-size: 28px; cursor: pointer; color: #6B7280; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #374151; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 14px; font-family: inherit; }
        .submit-btn { background: #A08B7A; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; width: 100%; }
        .submit-btn:hover { background: #8B7665; }
        
        .bookings-table { background: white; border-radius: 16px; overflow-x: auto; }
        .bookings-table table { width: 100%; border-collapse: collapse; }
        .bookings-table th { padding: 12px; text-align: left; background: #F3F4F6; font-weight: 600; }
        .bookings-table td { padding: 12px; border-bottom: 1px solid #E5E7EB; }
        
        .loading { text-align: center; padding: 40px; color: #6B7280; }
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 16px; color: #6B7280; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; display: none; }
        .message.success { background: #D1FAE5; color: #065F46; display: block; }
        .message.error { background: #FEE2E2; color: #991B1B; display: block; }
        
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .recent-hotels-grid, .hotels-grid { grid-template-columns: 1fr; }
            .nav-tabs { gap: 4px; }
            .nav-tab { padding: 6px 12px; font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="top-nav">
        <div class="nav-container">
            <a href="#" class="logo">
                <div class="logo-icon">L</div>
                <span class="logo-text">Luxestay</span>
            </a>
            <div class="nav-tabs">
                <button class="nav-tab active" onclick="showPage('dashboard')">Dashboard</button>
                <button class="nav-tab" onclick="showPage('my-hotels')">My Hotels</button>
                <button class="nav-tab" onclick="showPage('analytics')">Analytics</button>
            </div>
            <div class="user-info">
                <span class="user-name">🏨 <?php echo htmlspecialchars($user_name); ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="dashboard-container">
        <div id="messageBox" class="message"></div>

        <!-- Dashboard Page -->
        <div id="dashboard-page" class="page active">
            <div class="welcome-banner">
                <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?>! 🏨</h2>
                <p>Here's what's happening with your hotels today</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card stat-total"><h3>🏨 Total Hotels</h3><div class="stat-number" id="totalHotels">0</div></div>
                <div class="stat-card stat-approved"><h3>✅ Approved</h3><div class="stat-number" id="approvedHotels">0</div></div>
                <div class="stat-card stat-pending"><h3>⏳ Pending</h3><div class="stat-number" id="pendingHotels">0</div></div>
                <div class="stat-card stat-revenue"><h3>💰 Lifetime Revenue</h3><div class="stat-number" id="totalRevenue">$0</div></div>
            </div>
            
            <div class="section-header">
                <h3 class="section-title">Recent Hotels</h3>
                <button class="view-all" onclick="showPage('my-hotels')">View All →</button>
            </div>
            <div id="recentHotelsContainer"><div class="loading">Loading...</div></div>
        </div>

        <!-- My Hotels Page -->
        <div id="my-hotels-page" class="page">
            <div class="welcome-banner">
                <h2>My Hotels 🏨</h2>
                <p>Manage all your hotel listings in one place</p>
            </div>
            
            <button class="add-hotel-btn" onclick="openAddHotelModal()">+ Add New Hotel</button>
            <div id="myHotelsContainer"><div class="loading">Loading your hotels...</div></div>
        </div>

        <!-- Analytics Page -->
        <div id="analytics-page" class="page">
            <div class="welcome-banner">
                <h2>Analytics 📊</h2>
                <p>Track your hotel performance and earnings</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card"><h3>📈 Total Bookings</h3><div class="stat-number" id="totalBookings">0</div></div>
                <div class="stat-card"><h3>👥 Total Guests</h3><div class="stat-number" id="totalGuests">0</div></div>
                <div class="stat-card"><h3>⭐ Average Rating</h3><div class="stat-number" id="avgRating">0.0</div></div>
                <div class="stat-card"><h3>💰 Lifetime Revenue</h3><div class="stat-number" id="analyticsRevenue">$0</div></div>
            </div>
            
            <div class="section-header"><h3 class="section-title">Hotel Performance</h3></div>
            <div id="analyticsTable"><div class="loading">Loading analytics...</div></div>
            
            <div class="section-header" style="margin-top: 40px;"><h3 class="section-title">📋 Recent Bookings</h3></div>
            <div id="ownerBookingsContainer"><div class="loading">Loading bookings...</div></div>
        </div>
    </div>

    <!-- Add/Edit Hotel Modal -->
    <div id="hotelModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="modalTitle">Add New Hotel</h2><button class="close-modal" onclick="closeModal()">&times;</button></div>
            <form id="hotelForm">
                <input type="hidden" id="hotelId">
                <div class="form-group"><label>Hotel Name *</label><input type="text" id="hotelName" required></div>
                <div class="form-group"><label>Location *</label><input type="text" id="hotelLocation" placeholder="City, Country" required></div>
                <div class="form-group"><label>Description</label><textarea id="hotelDescription" rows="3"></textarea></div>
                <div class="form-group"><label>Current Price (USD) *</label><input type="number" id="hotelPrice" required></div>
                <div class="form-group"><label>Original Price (USD) *</label><input type="number" id="hotelOriginalPrice" required></div>
                <div class="form-group"><label>Rating (0-5)</label><input type="number" step="0.1" id="hotelRating" value="4.5"></div>
                <div class="form-group"><label>Number of Rooms</label><input type="number" id="hotelRooms" value="1"></div>
                <div class="form-group"><label>Image URL *</label><input type="url" id="hotelImage" placeholder="https://..." required></div>
                <div class="form-group"><label>Amenities (comma separated)</label><input type="text" id="hotelAmenities" placeholder="WiFi, Pool, Breakfast, Parking, Gym"></div>
                <button type="submit" class="submit-btn">Save Hotel</button>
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
        
        const currentUserId = "<?php echo $user_id; ?>";
        let editingHotelId = null;
        
        function showMessage(text, type) {
            const msgBox = document.getElementById('messageBox');
            msgBox.textContent = text;
            msgBox.className = 'message ' + type;
            setTimeout(function() { 
                msgBox.style.display = 'none'; 
                msgBox.className = 'message'; 
            }, 3000);
            msgBox.style.display = 'block';
        }
        
        function escapeHtml(text) { 
            if (!text) return ''; 
            const div = document.createElement('div'); 
            div.textContent = text; 
            return div.innerHTML; 
        }
        
        // ========== PAGE NAVIGATION ==========
        function showPage(page) {
            const pages = ['dashboard-page', 'my-hotels-page', 'analytics-page'];
            for (let i = 0; i < pages.length; i++) {
                document.getElementById(pages[i]).classList.remove('active');
            }
            document.getElementById(page + '-page').classList.add('active');
            
            const tabs = document.querySelectorAll('.nav-tab');
            for (let i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove('active');
            }
            event.target.classList.add('active');
            
            if (page === 'my-hotels') {
                loadMyHotels();
            } else if (page === 'analytics') {
                loadAnalytics();
            } else {
                loadDashboard();
            }
        }
        
        // ========== DASHBOARD FUNCTIONS ==========
        async function loadDashboard() {
            if (!currentUserId) return;
            
            try {
                const snapshot = await db.collection('hotels').where('owner_id', '==', currentUserId).get();
                let total = 0, approved = 0, pending = 0;
                let recentHotels = [];
                
                snapshot.forEach(function(doc) {
                    const hotel = doc.data();
                    hotel.id = doc.id;
                    total++;
                    if (hotel.status === 'approved') approved++;
                    else if (hotel.status === 'pending') pending++;
                    recentHotels.push(hotel);
                });
                
                // Get total revenue from actual bookings
                let totalRevenue = 0;
                for (let i = 0; i < recentHotels.length; i++) {
                    if (recentHotels[i].status === 'approved') {
                        const bookingsSnap = await db.collection('bookings').where('hotel_id', '==', recentHotels[i].id).get();
                        bookingsSnap.forEach(function(bookingDoc) {
                            totalRevenue += bookingDoc.data().total_price || 0;
                        });
                    }
                }
                
                recentHotels.sort(function(a, b) {
                    return new Date(b.created_at) - new Date(a.created_at);
                });
                recentHotels = recentHotels.slice(0, 4);
                
                document.getElementById('totalHotels').textContent = total;
                document.getElementById('approvedHotels').textContent = approved;
                document.getElementById('pendingHotels').textContent = pending;
                document.getElementById('totalRevenue').textContent = '$' + totalRevenue.toLocaleString();
                
                let recentHtml = '';
                if (recentHotels.length > 0) {
                    recentHtml = '<div class="recent-hotels-grid">';
                    for (let i = 0; i < recentHotels.length; i++) {
                        const hotel = recentHotels[i];
                        const statusClass = hotel.status === 'approved' ? 'status-approved' : (hotel.status === 'rejected' ? 'status-rejected' : 'status-pending');
                        const statusText = hotel.status ? hotel.status.toUpperCase() : 'PENDING';
                        recentHtml += '<div class="recent-hotel-card">' +
                            '<img class="recent-hotel-img" src="' + hotel.image + '" onerror="this.src=\'data:image/svg+xml,%3Csvg xmlns=\\\'http://www.w3.org/2000/svg\\\' width=\\\'100\\\' height=\\\'100\\\' viewBox=\\\'0 0 100 100\\\'%3E%3Crect width=\\\'100\\\' height=\\\'100\\\' fill=\\\'%23cccccc\\\'/%3E%3Ctext x=\\\'50%25\\\' y=\\\'50%25\\\' text-anchor=\\\'middle\\\' fill=\\\'%23666666\\\'%3ENo%20Image%3C/text%3E%3C/svg%3E\'">' +
                            '<div class="recent-hotel-info">' +
                                '<div class="recent-hotel-name">' + escapeHtml(hotel.name) + '</div>' +
                                '<div class="recent-hotel-location" style="font-size:12px;color:#6B7280;">📍 ' + escapeHtml(hotel.location) + '</div>' +
                                '<span class="recent-hotel-status ' + statusClass + '">' + statusText + '</span>' +
                            '</div>' +
                        '</div>';
                    }
                    recentHtml += '</div>';
                } else {
                    recentHtml = '<div class="empty-state">No hotels yet. Click "My Hotels" to add one!</div>';
                }
                document.getElementById('recentHotelsContainer').innerHTML = recentHtml;
                
            } catch(error) { 
                console.error(error); 
                document.getElementById('recentHotelsContainer').innerHTML = '<div class="empty-state">Error loading hotels</div>';
            }
        }
        
        // ========== MY HOTELS FUNCTIONS ==========
        async function loadMyHotels() {
            if (!currentUserId) return;
            
            try {
                const snapshot = await db.collection('hotels').where('owner_id', '==', currentUserId).get();
                let hotels = [];
                snapshot.forEach(function(doc) {
                    const hotel = doc.data();
                    hotel.id = doc.id;
                    hotels.push(hotel);
                });
                
                hotels.sort(function(a, b) {
                    return new Date(b.created_at) - new Date(a.created_at);
                });
                
                if (hotels.length > 0) {
                    let approvedCount = 0, pendingCount = 0, rejectedCount = 0;
                    for (let i = 0; i < hotels.length; i++) {
                        if (hotels[i].status === 'approved') approvedCount++;
                        else if (hotels[i].status === 'pending') pendingCount++;
                        else if (hotels[i].status === 'rejected') rejectedCount++;
                    }
                    
                    let statsHtml = '<div class="stats-grid">' +
                        '<div class="stat-card stat-total"><h3>Total</h3><div class="stat-number">' + hotels.length + '</div></div>' +
                        '<div class="stat-card stat-approved"><h3>Approved</h3><div class="stat-number">' + approvedCount + '</div></div>' +
                        '<div class="stat-card stat-pending"><h3>Pending</h3><div class="stat-number">' + pendingCount + '</div></div>' +
                        '<div class="stat-card"><h3>Rejected</h3><div class="stat-number">' + rejectedCount + '</div></div>' +
                    '</div>';
                    
                    let hotelsHtml = '<div class="hotels-grid">';
                    for (let i = 0; i < hotels.length; i++) {
                        const hotel = hotels[i];
                        const statusClass = hotel.status === 'approved' ? 'status-approved' : (hotel.status === 'rejected' ? 'status-rejected' : 'status-pending');
                        const statusText = hotel.status ? hotel.status.toUpperCase() : 'PENDING';
                        hotelsHtml += '<div class="hotel-card">' +
                            '<img src="' + hotel.image + '" onerror="this.src=\'data:image/svg+xml,%3Csvg xmlns=\\\'http://www.w3.org/2000/svg\\\' width=\\\'100%25\\\' height=\\\'100%25\\\' viewBox=\\\'0 0 400 200\\\'%3E%3Crect width=\\\'400\\\' height=\\\'200\\\' fill=\\\'%23cccccc\\\'/%3E%3Ctext x=\\\'50%25\\\' y=\\\'50%25\\\' text-anchor=\\\'middle\\\' fill=\\\'%23666666\\\'%3ENo%20Image%3C/text%3E%3C/svg%3E\'">' +
                            '<div class="info">' +
                                '<h3>' + escapeHtml(hotel.name) + '</h3>' +
                                '<div class="location">📍 ' + escapeHtml(hotel.location) + '</div>' +
                                '<div class="price">$' + hotel.price + '<span class="original-price">$' + hotel.originalPrice + '</span><span style="font-size:14px;">/night</span></div>' +
                                '<div style="margin:12px 0;"><span class="recent-hotel-status ' + statusClass + '">' + statusText + '</span></div>' +
                                '<div class="card-actions">' +
                                    '<button class="edit-btn" onclick="openEditHotelModal(\'' + hotel.id + '\', \'' + escapeHtml(hotel.name).replace(/'/g, "\\'") + '\', \'' + escapeHtml(hotel.location).replace(/'/g, "\\'") + '\', \'' + (hotel.description || '').replace(/'/g, "\\'") + '\', ' + hotel.price + ', ' + hotel.originalPrice + ', ' + hotel.rating + ', ' + (hotel.rooms || 1) + ', \'' + hotel.image + '\', \'' + (hotel.amenities || []).join(', ').replace(/'/g, "\\'") + '\')">Edit</button>' +
                                    '<button class="delete-btn" onclick="deleteHotel(\'' + hotel.id + '\')">Delete</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                    }
                    hotelsHtml += '</div>';
                    document.getElementById('myHotelsContainer').innerHTML = statsHtml + hotelsHtml;
                } else {
                    document.getElementById('myHotelsContainer').innerHTML = '<div class="empty-state">No hotels yet. Click "Add New Hotel" to get started!</div>';
                }
            } catch(error) { 
                console.error(error); 
                document.getElementById('myHotelsContainer').innerHTML = '<div class="empty-state">Error loading hotels.</div>';
            }
        }
        
        function openEditHotelModal(id, name, location, description, price, originalPrice, rating, rooms, image, amenities) {
            editingHotelId = id;
            document.getElementById('modalTitle').textContent = 'Edit Hotel';
            document.getElementById('hotelId').value = id;
            document.getElementById('hotelName').value = name;
            document.getElementById('hotelLocation').value = location;
            document.getElementById('hotelDescription').value = description;
            document.getElementById('hotelPrice').value = price;
            document.getElementById('hotelOriginalPrice').value = originalPrice;
            document.getElementById('hotelRating').value = rating;
            document.getElementById('hotelRooms').value = rooms;
            document.getElementById('hotelImage').value = image;
            document.getElementById('hotelAmenities').value = amenities;
            document.getElementById('hotelModal').style.display = 'flex';
        }
        
        function openAddHotelModal() { 
            editingHotelId = null; 
            document.getElementById('modalTitle').textContent = 'Add New Hotel'; 
            document.getElementById('hotelForm').reset(); 
            document.getElementById('hotelRating').value = '4.5'; 
            document.getElementById('hotelRooms').value = '1'; 
            document.getElementById('hotelModal').style.display = 'flex'; 
        }
        
        function closeModal() { 
            document.getElementById('hotelModal').style.display = 'none'; 
            editingHotelId = null; 
        }
        
        async function deleteHotel(hotelId) {
            if (!confirm('Are you sure you want to delete this hotel?')) return;
            try { 
                await db.collection('hotels').doc(hotelId).delete(); 
                showMessage('Hotel deleted successfully!', 'success'); 
                loadMyHotels(); 
                loadDashboard(); 
            } catch(error) { 
                showMessage('Error deleting hotel', 'error'); 
            }
        }
        
        // ========== ANALYTICS FUNCTIONS ==========
        async function loadAnalytics() {
            if (!currentUserId) return;
            
            try {
                const hotelsSnapshot = await db.collection('hotels').where('owner_id', '==', currentUserId).get();
                let hotels = [];
                hotelsSnapshot.forEach(function(doc) {
                    const hotel = doc.data();
                    hotel.id = doc.id;
                    hotels.push(hotel);
                });
                
                const approvedHotels = hotels.filter(function(h) { return h.status === 'approved'; });
                
                let totalBookings = 0;
                let totalGuests = 0;
                let totalRating = 0;
                let totalRevenue = 0;
                let allBookings = [];
                
                // Calculate accurate numbers from actual bookings
                for (let i = 0; i < approvedHotels.length; i++) {
                    const hotel = approvedHotels[i];
                    const bookingsSnapshot = await db.collection('bookings').where('hotel_id', '==', hotel.id).get();
                    const hotelBookings = [];
                    bookingsSnapshot.forEach(function(doc) {
                        const booking = doc.data();
                        hotelBookings.push(booking);
                        allBookings.push(booking);
                        totalBookings++;
                        totalGuests += booking.guests || 2;
                        totalRevenue += booking.total_price || 0;
                    });
                    totalRating += hotel.rating || 0;
                    hotel.bookingsCount = hotelBookings.length;
                    hotel.hotelRevenue = hotelBookings.reduce(function(sum, b) { return sum + (b.total_price || 0); }, 0);
                }
                
                const avgRating = approvedHotels.length > 0 ? (totalRating / approvedHotels.length).toFixed(1) : 0;
                
                document.getElementById('totalBookings').textContent = totalBookings;
                document.getElementById('totalGuests').textContent = totalGuests;
                document.getElementById('avgRating').textContent = avgRating;
                document.getElementById('analyticsRevenue').textContent = '$' + totalRevenue.toLocaleString();
                
                // Hotel Performance Table
                if (approvedHotels.length > 0) {
                    let tableHtml = '<div class="bookings-table"><table><thead><tr>' +
                        '<th>Hotel Name</th><th>Total Bookings</th><th>Rating</th><th>Total Revenue</th>' +
                        '</tr></thead><tbody>';
                    
                    for (let i = 0; i < approvedHotels.length; i++) {
                        const hotel = approvedHotels[i];
                        tableHtml += '<tr>' +
                            '<td>' + escapeHtml(hotel.name) + '</td>' +
                            '<td>' + (hotel.bookingsCount || 0) + '</td>' +
                            '<td>' + (hotel.rating || 0) + ' ⭐</td>' +
                            '<td style="color:#A08B7A; font-weight:600;">$' + (hotel.hotelRevenue || 0).toLocaleString() + '</td>' +
                        '</tr>';
                    }
                    tableHtml += '</tbody></table></div>';
                    document.getElementById('analyticsTable').innerHTML = tableHtml;
                } else {
                    document.getElementById('analyticsTable').innerHTML = '<div class="empty-state">No approved hotels yet. Add hotels and wait for admin approval.</div>';
                }
                
                // Recent Bookings Table (last 20)
                if (allBookings.length > 0) {
                    allBookings.sort(function(a, b) {
                        return new Date(b.booking_date) - new Date(a.booking_date);
                    });
                    
                    let bookingsHtml = '<div class="bookings-table"><table><thead><tr>' +
                        '<th>Guest Name</th><th>Hotel</th><th>Check In</th><th>Check Out</th><th>Guests</th><th>Nights</th><th>Total</th>' +
                        '</tr></thead><tbody>';
                    
                    const displayLimit = Math.min(allBookings.length, 20);
                    for (let i = 0; i < displayLimit; i++) {
                        const b = allBookings[i];
                        bookingsHtml += '<tr>' +
                            '<td>' + escapeHtml(b.user_name || 'N/A') + '<br><small>' + escapeHtml(b.user_email || 'N/A') + '</small></td>' +
                            '<td>' + escapeHtml(b.hotel_name) + '</td>' +
                            '<td>' + b.check_in + '</td>' +
                            '<td>' + b.check_out + '</td>' +
                            '<td>' + b.guests + '</td>' +
                            '<td>' + b.nights + '</td>' +
                            '<td style="color:#A08B7A; font-weight:600;">$' + (b.total_price || 0).toLocaleString() + '</td>' +
                        '</tr>';
                    }
                    bookingsHtml += '</tbody></table></div>';
                    document.getElementById('ownerBookingsContainer').innerHTML = bookingsHtml;
                } else {
                    document.getElementById('ownerBookingsContainer').innerHTML = '<div class="empty-state">No bookings yet. When travellers book your hotels, they will appear here.</div>';
                }
                
            } catch(error) { 
                console.error(error); 
                document.getElementById('analyticsTable').innerHTML = '<div class="empty-state">Error loading analytics</div>';
                document.getElementById('ownerBookingsContainer').innerHTML = '<div class="empty-state">Error loading bookings</div>';
            }
        }
        
        // ========== HOTEL FORM SUBMISSION ==========
        document.getElementById('hotelForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const amenities = document.getElementById('hotelAmenities').value.split(',').map(function(a) { return a.trim(); }).filter(function(a) { return a; });
            
            const hotelData = {
                name: document.getElementById('hotelName').value,
                location: document.getElementById('hotelLocation').value,
                description: document.getElementById('hotelDescription').value,
                price: parseInt(document.getElementById('hotelPrice').value),
                originalPrice: parseInt(document.getElementById('hotelOriginalPrice').value),
                rating: parseFloat(document.getElementById('hotelRating').value),
                rooms: parseInt(document.getElementById('hotelRooms').value),
                image: document.getElementById('hotelImage').value,
                amenities: amenities,
                updated_at: new Date().toISOString()
            };
            
            if (!hotelData.name || !hotelData.location || !hotelData.price || !hotelData.originalPrice || !hotelData.image) { 
                showMessage('Please fill in all required fields', 'error'); 
                return; 
            }
            
            const submitBtn = e.target.querySelector('.submit-btn');
            submitBtn.disabled = true; 
            submitBtn.textContent = 'Saving...';
            
            try {
                if (editingHotelId) { 
                    await db.collection('hotels').doc(editingHotelId).update(hotelData); 
                    showMessage('Hotel updated successfully!', 'success'); 
                } else { 
                    await db.collection('hotels').add({ 
                        ...hotelData, 
                        owner_id: currentUserId, 
                        owner_email: "<?php echo $user_email; ?>", 
                        status: 'pending', 
                        reviews: 0, 
                        created_at: new Date().toISOString() 
                    }); 
                    showMessage('Hotel submitted for admin approval!', 'success'); 
                }
                closeModal(); 
                loadMyHotels(); 
                loadDashboard();
            } catch(error) { 
                showMessage('Error saving hotel: ' + error.message, 'error'); 
            } finally { 
                submitBtn.disabled = false; 
                submitBtn.textContent = 'Save Hotel'; 
            }
        });
        
        window.onclick = function(event) { 
            const modal = document.getElementById('hotelModal'); 
            if (event.target === modal) closeModal(); 
        };
        
        auth.onAuthStateChanged(async function(user) {
            if (user) { 
                const userDoc = await db.collection('users').doc(user.uid).get(); 
                if (userDoc.exists && userDoc.data().role === 'owner') { 
                    loadDashboard(); 
                } else { 
                    window.location.href = 'index.php'; 
                } 
            } else { 
                window.location.href = 'login.php'; 
            }
        });
    </script>
</body>
</html>