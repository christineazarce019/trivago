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
    <title>Owner Dashboard | Trivago</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
        .stat-card { background: white; border-radius: 20px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: all 0.3s ease; border: 1px solid rgba(160,139,122,0.1); }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }
        .stat-card h3 { font-size: 14px; font-weight: 600; color: #6B7280; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-number { font-size: 36px; font-weight: 700; }
        .stat-total .stat-number { color: #A08B7A; }
        .stat-approved .stat-number { color: #10B981; }
        .stat-pending .stat-number { color: #F59E0B; }
        .stat-revenue .stat-number { color: #A08B7A; }
        
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 16px; }
        .section-title { font-size: 20px; font-weight: 600; color: #1F2937; }
        .view-all { color: #A08B7A; text-decoration: none; font-size: 14px; cursor: pointer; }
        
        .hotel-select, .room-select { padding: 10px 16px; border: 1px solid #E5E7EB; border-radius: 10px; font-size: 14px; background: white; cursor: pointer; min-width: 250px; }
        
        .calendar-container { background: white; border-radius: 20px; padding: 24px; margin-bottom: 40px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
        .calendar-nav { display: flex; gap: 12px; }
        .calendar-nav button { background: #F3F4F6; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 500; transition: all 0.2s; }
        .calendar-nav button:hover { background: #E5E7EB; }
        .calendar-month { font-size: 20px; font-weight: 600; }
        .calendar-weekdays { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; margin-bottom: 12px; }
        .calendar-weekday { padding: 12px; font-weight: 600; color: #6B7280; }
        .calendar-days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
        .calendar-day { min-height: 100px; padding: 8px; border: 1px solid #F3F4F6; border-radius: 8px; position: relative; background: white; cursor: pointer; }
        .calendar-day-number { font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .calendar-day.other-month { background: #F9FAFB; color: #9CA3AF; }
        .calendar-day.available { background: #ECFDF5; border-color: #10B981; }
        .calendar-day.booked { background: #FEF2F2; border-color: #EF4444; }
        .booking-badge { font-size: 10px; padding: 2px 6px; border-radius: 10px; display: inline-block; margin-top: 4px; }
        .booking-badge.booked { background: #FEE2E2; color: #991B1B; }
        .booking-tooltip { display: none; position: absolute; top: 100%; left: 0; background: #1F2937; color: white; padding: 8px 12px; border-radius: 8px; font-size: 11px; z-index: 10; white-space: nowrap; }
        .calendar-day:hover .booking-tooltip { display: block; }
        .calendar-legend { display: flex; gap: 24px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #E5E7EB; flex-wrap: wrap; }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; }
        .legend-color { width: 20px; height: 20px; border-radius: 4px; }
        .legend-color.available { background: #ECFDF5; border: 1px solid #10B981; }
        .legend-color.booked { background: #FEF2F2; border: 1px solid #EF4444; }
        
        .rooms-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; margin-top: 20px; }
        .room-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .room-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .room-image { width: 100%; height: 180px; object-fit: cover; }
        .room-info { padding: 16px; }
        .room-number { font-size: 22px; font-weight: 700; color: #A08B7A; margin-bottom: 4px; }
        .room-type { color: #6B7280; margin-bottom: 8px; display: inline-block; padding: 2px 10px; background: #F3F4F6; border-radius: 20px; font-size: 12px; }
        .room-price { font-size: 24px; font-weight: 700; color: #A08B7A; margin: 12px 0; }
        .room-price small { font-size: 14px; font-weight: normal; }
        .room-details { display: flex; gap: 16px; margin: 12px 0; font-size: 13px; color: #6B7280; flex-wrap: wrap; }
        .room-actions { display: flex; gap: 12px; margin-top: 16px; border-top: 1px solid #E5E7EB; padding-top: 16px; }
        .room-actions button { flex: 1; }
        
        .charts-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; margin-bottom: 40px; }
        .chart-card { background: white; border-radius: 20px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(160,139,122,0.1); }
        .chart-card h3 { font-size: 16px; font-weight: 600; margin-bottom: 20px; color: #1F2937; }
        .chart-container { position: relative; height: 250px; }
        canvas { max-height: 250px; width: 100%; }
        
        .recent-hotels-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .recent-hotel-card { background: white; border-radius: 16px; overflow: hidden; display: flex; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .recent-hotel-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .recent-hotel-img { width: 100px; height: 100px; object-fit: cover; }
        .recent-hotel-info { flex: 1; padding: 12px; }
        .recent-hotel-name { font-size: 16px; font-weight: 600; margin-bottom: 4px; }
        .recent-hotel-status { font-size: 11px; padding: 3px 10px; border-radius: 20px; display: inline-block; font-weight: 600; }
        .status-approved { background: #D1FAE5; color: #065F46; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        
        .hotels-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .hotel-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .hotel-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }
        .hotel-card img { width: 100%; height: 180px; object-fit: cover; }
        .hotel-card .info { padding: 16px; }
        .hotel-card h3 { font-size: 18px; margin-bottom: 4px; }
        .hotel-card .location { color: #6B7280; font-size: 13px; margin-bottom: 8px; }
        .hotel-card .description { color: #4B5563; font-size: 13px; margin-bottom: 12px; line-height: 1.4; }
        .card-actions { display: flex; gap: 12px; border-top: 1px solid #E5E7EB; padding-top: 12px; margin-top: 12px; }
        .edit-btn, .delete-btn, .manage-rooms-btn { flex: 1; padding: 8px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .edit-btn { background: #F3F4F6; color: #374151; }
        .edit-btn:hover { background: #E5E7EB; }
        .delete-btn { background: #FEE2E2; color: #DC2626; }
        .delete-btn:hover { background: #FECACA; }
        .manage-rooms-btn { background: #E0E7FF; color: #4338CA; }
        .manage-rooms-btn:hover { background: #C7D2FE; }
        
        .add-btn { background: #A08B7A; color: white; border: none; padding: 12px 24px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; margin-bottom: 24px; transition: all 0.2s; }
        .add-btn:hover { background: #8B7665; transform: scale(1.02); }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .modal-content { background: white; border-radius: 24px; padding: 32px; max-width: 650px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .modal-header h2 { font-size: 24px; font-weight: 600; }
        .close-modal { background: none; border: none; font-size: 28px; cursor: pointer; color: #6B7280; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #374151; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #E5E7EB; border-radius: 10px; font-size: 14px; font-family: inherit; transition: border 0.2s; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #A08B7A; }
        .image-preview { margin-top: 10px; max-width: 200px; border-radius: 10px; overflow: hidden; }
        .image-preview img { width: 100%; height: auto; }
        .submit-btn { background: #A08B7A; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; width: 100%; transition: all 0.2s; }
        .submit-btn:hover { background: #8B7665; }
        
        .bookings-table { background: white; border-radius: 20px; overflow-x: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-top: 20px; }
        .bookings-table table { width: 100%; border-collapse: collapse; min-width: 800px; }
        .bookings-table th { padding: 16px 12px; text-align: left; background: #F9FAFB; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB; }
        .bookings-table td { padding: 14px 12px; border-bottom: 1px solid #F3F4F6; vertical-align: top; }
        .bookings-table tr:hover { background: #F9FAFB; }
        .booking-room-detail { font-size: 12px; color: #6B7280; margin-top: 4px; }
        
        .performance-table-container { background: white; border-radius: 20px; overflow-x: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-top: 20px; }
        .performance-table { width: 100%; border-collapse: collapse; min-width: 600px; }
        .performance-table th { padding: 14px 12px; text-align: left; background: #F9FAFB; font-weight: 600; color: #374151; border-bottom: 1px solid #E5E7EB; }
        .performance-table td { padding: 12px 12px; border-bottom: 1px solid #F3F4F6; }
        .performance-table tr:hover { background: #F9FAFB; }
        .rating-stars { color: #FBBF24; font-size: 14px; }
        
        .loading { text-align: center; padding: 60px; color: #6B7280; }
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 20px; color: #6B7280; }
        .message { padding: 12px 20px; border-radius: 10px; margin-bottom: 20px; display: none; }
        .message.success { background: #D1FAE5; color: #065F46; display: block; }
        .message.error { background: #FEE2E2; color: #991B1B; display: block; }
        
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .charts-grid { grid-template-columns: 1fr; }
            .recent-hotels-grid, .hotels-grid, .rooms-grid { grid-template-columns: 1fr; }
            .nav-tabs { gap: 4px; }
            .nav-tab { padding: 6px 12px; font-size: 12px; }
            .calendar-day { min-height: 60px; font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="top-nav">
        <div class="nav-container">
            <a href="#" class="logo">
                <div class="logo-icon">T</div>
                <span class="logo-text">Trivago</span>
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
                <div class="stat-card stat-revenue"><h3>💰 Lifetime Revenue</h3><div class="stat-number" id="totalRevenue">₱0</div></div>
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
                <p>Manage all your hotel listings and rooms</p>
            </div>
            
            <button class="add-btn" onclick="openAddHotelModal()">+ Add New Hotel</button>
            <div id="myHotelsContainer"><div class="loading">Loading your hotels...</div></div>
        </div>

        <!-- Rooms Management Modal -->
        <div id="roomsModal" class="modal">
            <div class="modal-content" style="max-width: 900px;">
                <div class="modal-header">
                    <h2 id="roomsModalTitle">Manage Rooms</h2>
                    <button class="close-modal" onclick="closeRoomsModal()">&times;</button>
                </div>
                <div id="roomsContainer">
                    <div class="loading">Loading rooms...</div>
                </div>
                <button class="add-btn" onclick="openAddRoomModal()" style="margin-top: 20px; width: 100%;">+ Add New Room</button>
            </div>
        </div>

        <!-- Add/Edit Room Modal -->
        <div id="roomModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 id="roomModalTitle">Add New Room</h2>
                    <button class="close-modal" onclick="closeRoomModal()">&times;</button>
                </div>
                <form id="roomForm">
                    <input type="hidden" id="roomHotelId">
                    <input type="hidden" id="roomId">
                    <div class="form-group"><label>Room Number *</label><input type="text" id="roomNumber" placeholder="e.g., 101, 202, Suite A" required></div>
                    <div class="form-group"><label>Room Type *</label><select id="roomType" required><option value="Standard">Standard</option><option value="Deluxe">Deluxe</option><option value="Suite">Suite</option><option value="Presidential">Presidential</option><option value="Family">Family</option><option value="Executive">Executive</option></select></div>
                    <div class="form-group"><label>Price per Night (₱) *</label><input type="number" id="roomPrice" placeholder="e.g., 3500" required></div>
                    <div class="form-group"><label>Max Guests</label><input type="number" id="roomCapacity" value="2" min="1" max="10"></div>
                    <div class="form-group"><label>Floor</label><input type="number" id="roomFloor" placeholder="Floor number"></div>
                    <div class="form-group"><label>Room Image URL</label><input type="url" id="roomImage" placeholder="https://..."></div>
                    <div id="roomImagePreview" class="image-preview"></div>
                    <div class="form-group"><label>Room Description</label><textarea id="roomDescription" rows="2" placeholder="Describe the room features..."></textarea></div>
                    <div class="form-group"><label>Status</label><select id="roomStatus"><option value="active">Active</option><option value="maintenance">Under Maintenance</option></select></div>
                    <button type="submit" class="submit-btn">Save Room</button>
                </form>
            </div>
        </div>

        <!-- Analytics Page -->
        <div id="analytics-page" class="page">
            <div class="welcome-banner">
                <h2>Analytics 📊</h2>
                <p>Visual insights into your hotel performance and room availability</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card"><h3>📈 Total Bookings</h3><div class="stat-number" id="totalBookings">0</div></div>
                <div class="stat-card"><h3>👥 Total Guests</h3><div class="stat-number" id="totalGuests">0</div></div>
                <div class="stat-card"><h3>⭐ Average Rating</h3><div class="stat-number" id="avgRating">0.0</div></div>
                <div class="stat-card"><h3>💰 Lifetime Revenue</h3><div class="stat-number" id="analyticsRevenue">₱0</div></div>
            </div>
            
            <div class="section-header">
                <h3 class="section-title">📅 Room Availability Calendar</h3>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <select id="calendarHotelSelect" class="hotel-select" onchange="loadHotelRoomsForCalendar()">
                        <option value="">Select a hotel</option>
                    </select>
                    <select id="calendarRoomSelect" class="room-select" onchange="loadRoomCalendar()">
                        <option value="">Select a room</option>
                    </select>
                </div>
            </div>
            <div id="calendarContainer" class="calendar-container">
                <div class="loading">Select a hotel and room to view availability calendar</div>
            </div>
            
            <div class="charts-grid">
                <div class="chart-card"><h3>📊 Revenue by Hotel</h3><div class="chart-container"><canvas id="revenueChart"></canvas></div></div>
                <div class="chart-card"><h3>📈 Booking Trends</h3><div class="chart-container"><canvas id="trendsChart"></canvas></div></div>
                <div class="chart-card"><h3>🏨 Hotel Status</h3><div class="chart-container"><canvas id="statusChart"></canvas></div></div>
                <div class="chart-card"><h3>⭐ Ratings Overview</h3><div class="chart-container"><canvas id="ratingsChart"></canvas></div></div>
            </div>
            
            <div class="section-header"><h3 class="section-title">🏨 Hotel Performance</h3></div>
            <div id="analyticsTable"><div class="loading">Loading analytics...</div></div>
            
            <div class="section-header" style="margin-top: 40px;"><h3 class="section-title">📋 Recent Bookings (with Room Details)</h3></div>
            <div id="ownerBookingsContainer"><div class="loading">Loading bookings...</div></div>
        </div>
    </div>

    <!-- Add/Edit Hotel Modal -->
    <div id="hotelModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="modalTitle">Add New Hotel</h2><button class="close-modal" onclick="closeHotelModal()">&times;</button></div>
            <form id="hotelForm">
                <input type="hidden" id="hotelId">
                <div class="form-group"><label>Hotel Name *</label><input type="text" id="hotelName" required></div>
                <div class="form-group"><label>Location *</label><input type="text" id="hotelLocation" placeholder="City, Country" required></div>
                <div class="form-group"><label>Description</label><textarea id="hotelDescription" rows="3" placeholder="Describe your hotel..."></textarea></div>
                <div class="form-group"><label>Rating (0-5)</label><input type="number" step="0.1" id="hotelRating" value="4.5"></div>
                <div class="form-group"><label>Hotel Image URL *</label><input type="url" id="hotelImage" placeholder="https://..." required></div>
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
        let editingRoomHotelId = null;
        let editingRoomId = null;
        let currentHotelIdForRooms = null;
        
        // Chart instances
        let revenueChart = null, trendsChart = null, statusChart = null, ratingsChart = null;
        
        // Calendar variables
        let currentCalendarDate = new Date();
        let currentRoomBookings = [];
        let currentRoomId = '';
        
        function showMessage(text, type) {
            const msgBox = document.getElementById('messageBox');
            msgBox.textContent = text;
            msgBox.className = 'message ' + type;
            setTimeout(function() { msgBox.style.display = 'none'; msgBox.className = 'message'; }, 3000);
            msgBox.style.display = 'block';
        }
        
        function escapeHtml(text) { if (!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        
        function formatDate(dateString) {
            if (!dateString || dateString === 'Invalid Date') return 'N/A';
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return 'N/A';
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }
        
        function formatCurrency(amount) {
            return '₱' + (amount || 0).toLocaleString();
        }
        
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
            if (event && event.target) event.target.classList.add('active');
            if (page === 'my-hotels') loadMyHotels();
            else if (page === 'analytics') loadAnalytics();
            else loadDashboard();
        }
        
        // Room Image Preview
        const roomImageInput = document.getElementById('roomImage');
        if (roomImageInput) {
            roomImageInput.addEventListener('input', function() {
                const url = this.value;
                const previewDiv = document.getElementById('roomImagePreview');
                if (url && previewDiv) {
                    previewDiv.innerHTML = '<img src="' + url + '" onerror="this.src=\'https://via.placeholder.com/200x150?text=Invalid+URL\'">';
                } else if (previewDiv) {
                    previewDiv.innerHTML = '';
                }
            });
        }
        
        // ========== HOTEL FUNCTIONS ==========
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
                let totalRevenue = 0;
                for (let i = 0; i < recentHotels.length; i++) {
                    if (recentHotels[i].status === 'approved') {
                        const bookingsSnap = await db.collection('bookings').where('hotel_id', '==', recentHotels[i].id).get();
                        bookingsSnap.forEach(function(bookingDoc) { totalRevenue += bookingDoc.data().total_price || 0; });
                    }
                }
                recentHotels.sort(function(a,b) { return new Date(b.created_at) - new Date(a.created_at); });
                recentHotels = recentHotels.slice(0, 4);
                document.getElementById('totalHotels').textContent = total;
                document.getElementById('approvedHotels').textContent = approved;
                document.getElementById('pendingHotels').textContent = pending;
                document.getElementById('totalRevenue').textContent = formatCurrency(totalRevenue);
                let recentHtml = '';
                if (recentHotels.length > 0) {
                    recentHtml = '<div class="recent-hotels-grid">';
                    for (let i = 0; i < recentHotels.length; i++) {
                        const hotel = recentHotels[i];
                        const statusClass = hotel.status === 'approved' ? 'status-approved' : 'status-pending';
                        const statusText = hotel.status ? hotel.status.toUpperCase() : 'PENDING';
                        recentHtml += '<div class="recent-hotel-card"><img class="recent-hotel-img" src="' + (hotel.image || '') + '" onerror="this.src=\'data:image/svg+xml,%3Csvg xmlns=\\\'http://www.w3.org/2000/svg\\\' width=\\\'100\\\' height=\\\'100\\\' viewBox=\\\'0 0 100 100\\\'%3E%3Crect width=\\\'100\\\' height=\\\'100\\\' fill=\\\'%23cccccc\\\'/%3E%3Ctext x=\\\'50%25\\\' y=\\\'50%25\\\' text-anchor=\\\'middle\\\' fill=\\\'%23666666\\\'%3ENo%20Image%3C/text%3E%3C/svg%3E\'"><div class="recent-hotel-info"><div class="recent-hotel-name">' + escapeHtml(hotel.name) + '</div><div class="recent-hotel-location">📍 ' + escapeHtml(hotel.location) + '</div><span class="recent-hotel-status ' + statusClass + '">' + statusText + '</span></div></div>';
                    }
                    recentHtml += '</div>';
                } else { recentHtml = '<div class="empty-state">No hotels yet. Click "My Hotels" to add one!</div>'; }
                document.getElementById('recentHotelsContainer').innerHTML = recentHtml;
            } catch(error) { console.error(error); }
        }
        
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
                hotels.sort(function(a,b) { return new Date(b.created_at) - new Date(a.created_at); });
                if (hotels.length > 0) {
                    let approvedCount = 0, pendingCount = 0, rejectedCount = 0;
                    for (let i = 0; i < hotels.length; i++) {
                        if (hotels[i].status === 'approved') approvedCount++;
                        else if (hotels[i].status === 'pending') pendingCount++;
                        else if (hotels[i].status === 'rejected') rejectedCount++;
                    }
                    let statsHtml = '<div class="stats-grid"><div class="stat-card stat-total"><h3>Total</h3><div class="stat-number">' + hotels.length + '</div></div><div class="stat-card stat-approved"><h3>Approved</h3><div class="stat-number">' + approvedCount + '</div></div><div class="stat-card stat-pending"><h3>Pending</h3><div class="stat-number">' + pendingCount + '</div></div><div class="stat-card"><h3>Rejected</h3><div class="stat-number">' + rejectedCount + '</div></div></div>';
                    let hotelsHtml = '<div class="hotels-grid">';
                    for (let i = 0; i < hotels.length; i++) {
                        const hotel = hotels[i];
                        const statusClass = hotel.status === 'approved' ? 'status-approved' : (hotel.status === 'rejected' ? 'status-rejected' : 'status-pending');
                        const statusText = hotel.status ? hotel.status.toUpperCase() : 'PENDING';
                        hotelsHtml += '<div class="hotel-card"><img src="' + (hotel.image || '') + '" onerror="this.src=\'data:image/svg+xml,%3Csvg xmlns=\\\'http://www.w3.org/2000/svg\\\' width=\\\'100%25\\\' height=\\\'100%25\\\' viewBox=\\\'0 0 400 200\\\'%3E%3Crect width=\\\'400\\\' height=\\\'200\\\' fill=\\\'%23cccccc\\\'/%3E%3Ctext x=\\\'50%25\\\' y=\\\'50%25\\\' text-anchor=\\\'middle\\\' fill=\\\'%23666666\\\'%3ENo%20Image%3C/text%3E%3C/svg%3E\'"><div class="info"><h3>' + escapeHtml(hotel.name) + '</h3><div class="location">📍 ' + escapeHtml(hotel.location) + '</div><div class="description">' + (hotel.description || 'No description') + '</div><div style="margin:12px 0;"><span class="recent-hotel-status ' + statusClass + '">' + statusText + '</span></div><div class="card-actions"><button class="edit-btn" onclick="openEditHotelModal(\'' + hotel.id + '\', \'' + escapeHtml(hotel.name).replace(/'/g, "\\'") + '\', \'' + escapeHtml(hotel.location).replace(/'/g, "\\'") + '\', \'' + (hotel.description || '').replace(/'/g, "\\'") + '\', ' + hotel.rating + ', \'' + (hotel.image || '') + '\', \'' + ((hotel.amenities || []).join(', ')).replace(/'/g, "\\'") + '\')">Edit</button><button class="delete-btn" onclick="deleteHotel(\'' + hotel.id + '\')">Delete</button><button class="manage-rooms-btn" onclick="openRoomsModal(\'' + hotel.id + '\', \'' + escapeHtml(hotel.name).replace(/'/g, "\\'") + '\')">🏨 Manage Rooms</button></div></div></div>';
                    }
                    hotelsHtml += '</div>';
                    document.getElementById('myHotelsContainer').innerHTML = statsHtml + hotelsHtml;
                } else {
                    document.getElementById('myHotelsContainer').innerHTML = '<div class="empty-state">No hotels yet. Click "Add New Hotel" to get started!</div>';
                }
            } catch(error) { console.error(error); document.getElementById('myHotelsContainer').innerHTML = '<div class="empty-state">Error loading hotels.</div>'; }
        }
        
        function openEditHotelModal(id, name, location, description, rating, image, amenities) {
            editingHotelId = id;
            document.getElementById('modalTitle').textContent = 'Edit Hotel';
            document.getElementById('hotelId').value = id;
            document.getElementById('hotelName').value = name;
            document.getElementById('hotelLocation').value = location;
            document.getElementById('hotelDescription').value = description;
            document.getElementById('hotelRating').value = rating;
            document.getElementById('hotelImage').value = image;
            document.getElementById('hotelAmenities').value = amenities;
            document.getElementById('hotelModal').style.display = 'flex';
        }
        
        function openAddHotelModal() { 
            editingHotelId = null; 
            document.getElementById('modalTitle').textContent = 'Add New Hotel'; 
            document.getElementById('hotelForm').reset(); 
            document.getElementById('hotelRating').value = '4.5'; 
            document.getElementById('hotelModal').style.display = 'flex'; 
        }
        
        function closeHotelModal() { document.getElementById('hotelModal').style.display = 'none'; editingHotelId = null; }
        
        async function deleteHotel(hotelId) {
            if (!confirm('Are you sure you want to delete this hotel and all its rooms?')) return;
            try { 
                const roomsSnapshot = await db.collection('hotels').doc(hotelId).collection('rooms').get();
                const deletePromises = [];
                roomsSnapshot.forEach(function(roomDoc) {
                    deletePromises.push(db.collection('hotels').doc(hotelId).collection('rooms').doc(roomDoc.id).delete());
                });
                await Promise.all(deletePromises);
                await db.collection('hotels').doc(hotelId).delete(); 
                showMessage('Hotel deleted successfully!', 'success'); 
                loadMyHotels(); 
                loadDashboard(); 
            } catch(error) { showMessage('Error deleting hotel', 'error'); }
        }
        
        document.getElementById('hotelForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const amenities = document.getElementById('hotelAmenities').value.split(',').map(function(a) { return a.trim(); }).filter(function(a) { return a; });
            const hotelData = {
                name: document.getElementById('hotelName').value,
                location: document.getElementById('hotelLocation').value,
                description: document.getElementById('hotelDescription').value,
                rating: parseFloat(document.getElementById('hotelRating').value),
                image: document.getElementById('hotelImage').value,
                amenities: amenities,
                updated_at: new Date().toISOString()
            };
            if (!hotelData.name || !hotelData.location || !hotelData.image) { showMessage('Please fill in all required fields', 'error'); return; }
            const submitBtn = e.target.querySelector('.submit-btn');
            submitBtn.disabled = true; submitBtn.textContent = 'Saving...';
            try {
                if (editingHotelId) { 
                    await db.collection('hotels').doc(editingHotelId).update(hotelData); 
                    showMessage('Hotel updated successfully!', 'success'); 
                } else { 
                    await db.collection('hotels').add({ ...hotelData, owner_id: currentUserId, owner_email: "<?php echo $user_email; ?>", status: 'pending', created_at: new Date().toISOString() }); 
                    showMessage('Hotel submitted for admin approval!', 'success'); 
                }
                closeHotelModal(); loadMyHotels(); loadDashboard();
            } catch(error) { showMessage('Error saving hotel: ' + error.message, 'error'); }
            finally { submitBtn.disabled = false; submitBtn.textContent = 'Save Hotel'; }
        });
        
        // ========== ROOM FUNCTIONS ==========
        async function openRoomsModal(hotelId, hotelName) {
            currentHotelIdForRooms = hotelId;
            document.getElementById('roomsModalTitle').textContent = 'Manage Rooms - ' + hotelName;
            document.getElementById('roomsModal').style.display = 'flex';
            await loadRooms(hotelId);
        }
        
        function closeRoomsModal() { document.getElementById('roomsModal').style.display = 'none'; currentHotelIdForRooms = null; }
        
        async function loadRooms(hotelId) {
            try {
                const snapshot = await db.collection('hotels').doc(hotelId).collection('rooms').get();
                let rooms = [];
                snapshot.forEach(doc => { const room = doc.data(); room.id = doc.id; rooms.push(room); });
                if (rooms.length > 0) {
                    let roomsHtml = '<div class="rooms-grid">';
                    for (let i = 0; i < rooms.length; i++) {
                        const room = rooms[i];
                        const roomImage = room.image || 'https://via.placeholder.com/350x180?text=No+Image';
                        roomsHtml += '<div class="room-card">' +
                            '<img class="room-image" src="' + roomImage + '" onerror="this.src=\'https://via.placeholder.com/350x180?text=No+Image\'">' +
                            '<div class="room-info">' +
                                '<div class="room-number">Room ' + escapeHtml(room.room_number) + '</div>' +
                                '<div class="room-type">' + escapeHtml(room.room_type) + '</div>' +
                                '<div class="room-price">' + formatCurrency(room.price || 0) + ' <small>/night</small></div>' +
                                '<div class="room-details">' +
                                    '<span>👥 Max ' + (room.capacity || 2) + ' guests</span>' +
                                    '<span>📍 Floor ' + (room.floor || 'N/A') + '</span>' +
                                '</div>' +
                                '<div class="room-details"><small>' + (room.description || 'No description') + '</small></div>' +
                                '<div class="room-actions">' +
                                    '<button class="edit-btn" onclick="openEditRoomModal(\'' + hotelId + '\', \'' + room.id + '\', \'' + escapeHtml(room.room_number).replace(/'/g, "\\'") + '\', \'' + escapeHtml(room.room_type).replace(/'/g, "\\'") + '\', ' + (room.price || 0) + ', ' + (room.capacity || 2) + ', ' + (room.floor || 0) + ', \'' + (room.image || '').replace(/'/g, "\\'") + '\', \'' + (room.description || '').replace(/'/g, "\\'") + '\', \'' + (room.status || 'active') + '\')">Edit</button>' +
                                    '<button class="delete-btn" onclick="deleteRoom(\'' + hotelId + '\', \'' + room.id + '\')">Delete</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                    }
                    roomsHtml += '</div>';
                    document.getElementById('roomsContainer').innerHTML = roomsHtml;
                } else {
                    document.getElementById('roomsContainer').innerHTML = '<div class="empty-state">No rooms yet. Click "Add New Room" to get started!</div>';
                }
            } catch(error) { console.error(error); document.getElementById('roomsContainer').innerHTML = '<div class="empty-state">Error loading rooms</div>'; }
        }
        
        function openAddRoomModal() {
            editingRoomId = null;
            editingRoomHotelId = currentHotelIdForRooms;
            document.getElementById('roomModalTitle').textContent = 'Add New Room';
            document.getElementById('roomForm').reset();
            document.getElementById('roomId').value = '';
            document.getElementById('roomHotelId').value = currentHotelIdForRooms;
            document.getElementById('roomCapacity').value = '2';
            document.getElementById('roomStatus').value = 'active';
            document.getElementById('roomImagePreview').innerHTML = '';
            document.getElementById('roomModal').style.display = 'flex';
        }
        
        function openEditRoomModal(hotelId, roomId, roomNumber, roomType, price, capacity, floor, image, description, status) {
            editingRoomId = roomId;
            editingRoomHotelId = hotelId;
            document.getElementById('roomModalTitle').textContent = 'Edit Room';
            document.getElementById('roomId').value = roomId;
            document.getElementById('roomHotelId').value = hotelId;
            document.getElementById('roomNumber').value = roomNumber;
            document.getElementById('roomType').value = roomType;
            document.getElementById('roomPrice').value = price;
            document.getElementById('roomCapacity').value = capacity;
            document.getElementById('roomFloor').value = floor;
            document.getElementById('roomImage').value = image || '';
            document.getElementById('roomDescription').value = description || '';
            document.getElementById('roomStatus').value = status || 'active';
            const previewDiv = document.getElementById('roomImagePreview');
            if (image && previewDiv) {
                previewDiv.innerHTML = '<img src="' + image + '" onerror="this.src=\'https://via.placeholder.com/200x150?text=Invalid+URL\'">';
            } else if (previewDiv) {
                previewDiv.innerHTML = '';
            }
            document.getElementById('roomModal').style.display = 'flex';
        }
        
        function closeRoomModal() { document.getElementById('roomModal').style.display = 'none'; editingRoomId = null; }
        
        document.getElementById('roomForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const hotelId = document.getElementById('roomHotelId').value;
            const roomData = {
                room_number: document.getElementById('roomNumber').value,
                room_type: document.getElementById('roomType').value,
                price: parseInt(document.getElementById('roomPrice').value) || 0,
                capacity: parseInt(document.getElementById('roomCapacity').value),
                floor: parseInt(document.getElementById('roomFloor').value) || 0,
                image: document.getElementById('roomImage').value,
                description: document.getElementById('roomDescription').value,
                status: document.getElementById('roomStatus').value
            };
            if (!roomData.room_number) { showMessage('Please enter room number', 'error'); return; }
            if (!roomData.price) { showMessage('Please enter room price', 'error'); return; }
            const submitBtn = e.target.querySelector('.submit-btn');
            submitBtn.disabled = true; submitBtn.textContent = 'Saving...';
            try {
                if (editingRoomId) {
                    await db.collection('hotels').doc(hotelId).collection('rooms').doc(editingRoomId).update(roomData);
                    showMessage('Room updated successfully!', 'success');
                } else {
                    await db.collection('hotels').doc(hotelId).collection('rooms').add(roomData);
                    showMessage('Room added successfully!', 'success');
                }
                closeRoomModal();
                loadRooms(hotelId);
            } catch(error) { showMessage('Error saving room: ' + error.message, 'error'); }
            finally { submitBtn.disabled = false; submitBtn.textContent = 'Save Room'; }
        });
        
        async function deleteRoom(hotelId, roomId) {
            if (!confirm('Are you sure you want to delete this room?')) return;
            try { await db.collection('hotels').doc(hotelId).collection('rooms').doc(roomId).delete(); showMessage('Room deleted successfully!', 'success'); loadRooms(hotelId); } 
            catch(error) { showMessage('Error deleting room', 'error'); }
        }
        
        // ========== CALENDAR FUNCTIONS ==========
        async function loadHotelRoomsForCalendar() {
            const hotelId = document.getElementById('calendarHotelSelect').value;
            const roomSelect = document.getElementById('calendarRoomSelect');
            roomSelect.innerHTML = '<option value="">Select a room</option>';
            if (!hotelId) return;
            try {
                const snapshot = await db.collection('hotels').doc(hotelId).collection('rooms').get();
                snapshot.forEach(doc => {
                    const room = doc.data();
                    const option = document.createElement('option');
                    option.value = doc.id;
                    option.textContent = 'Room ' + room.room_number + ' - ' + room.room_type + ' (' + formatCurrency(room.price || 0) + '/night)';
                    roomSelect.appendChild(option);
                });
            } catch(error) { console.error(error); }
        }
        
        async function loadRoomCalendar() {
            const roomId = document.getElementById('calendarRoomSelect').value;
            currentRoomId = roomId;
            if (!roomId) {
                document.getElementById('calendarContainer').innerHTML = '<div class="loading">Select a room to view availability calendar</div>';
                return;
            }
            const bookingsSnapshot = await db.collection('bookings').where('room_id', '==', roomId).get();
            currentRoomBookings = [];
            bookingsSnapshot.forEach(doc => { currentRoomBookings.push(doc.data()); });
            renderRoomCalendar();
        }
        
        function isDateInRange(date, checkIn, checkOut) {
            if (!checkIn || !checkOut) return false;
            const currentDate = new Date(date);
            const start = new Date(checkIn);
            const end = new Date(checkOut);
            return currentDate >= start && currentDate < end;
        }
        
        function renderRoomCalendar() {
            const year = currentCalendarDate.getFullYear();
            const month = currentCalendarDate.getMonth();
            const firstDayOfMonth = new Date(year, month, 1);
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const startingDayOfWeek = firstDayOfMonth.getDay();
            const prevMonthLastDay = new Date(year, month, 0).getDate();
            const days = [];
            for (let i = startingDayOfWeek - 1; i >= 0; i--) { days.push({ date: new Date(year, month - 1, prevMonthLastDay - i), isCurrentMonth: false }); }
            for (let i = 1; i <= daysInMonth; i++) { days.push({ date: new Date(year, month, i), isCurrentMonth: true }); }
            const remainingDays = 42 - days.length;
            for (let i = 1; i <= remainingDays; i++) { days.push({ date: new Date(year, month + 1, i), isCurrentMonth: false }); }
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            const weekdayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            let calendarHtml = `<div class="calendar-header"><div class="calendar-month">${monthNames[month]} ${year}</div><div class="calendar-nav"><button onclick="changeMonth(-1)">← Previous</button><button onclick="changeMonth(1)">Next →</button><button onclick="goToToday()">Today</button></div></div><div class="calendar-weekdays">${weekdayNames.map(day => `<div class="calendar-weekday">${day}</div>`).join('')}</div><div class="calendar-days">`;
            for (let i = 0; i < days.length; i++) {
                const day = days[i];
                const dateStr = day.date.toISOString().split('T')[0];
                const dayNumber = day.date.getDate();
                let isBooked = false;
                let bookingInfo = null;
                for (const booking of currentRoomBookings) {
                    if (booking.check_in_date && booking.check_out_date && isDateInRange(dateStr, booking.check_in_date, booking.check_out_date)) {
                        isBooked = true;
                        bookingInfo = booking;
                        break;
                    }
                }
                let statusClass = '', badgeHtml = '', tooltipHtml = '';
                if (isBooked && bookingInfo) {
                    statusClass = 'booked';
                    badgeHtml = `<div class="booking-badge booked">📅 Booked</div>`;
                    tooltipHtml = `<div class="booking-tooltip">${escapeHtml(bookingInfo.user_name || 'Guest')}: ${formatDate(bookingInfo.check_in_date)} (2PM) → ${formatDate(bookingInfo.check_out_date)} (11AM)</div>`;
                } else if (day.isCurrentMonth) {
                    statusClass = 'available';
                    badgeHtml = `<div class="booking-badge partial">✅ Available</div>`;
                }
                const isToday = dateStr === new Date().toISOString().split('T')[0];
                const todayStyle = isToday ? 'style="border: 2px solid #A08B7A;"' : '';
                calendarHtml += `<div class="calendar-day ${statusClass} ${!day.isCurrentMonth ? 'other-month' : ''}" ${todayStyle}><div class="calendar-day-number">${dayNumber}</div>${badgeHtml}${tooltipHtml}</div>`;
            }
            calendarHtml += `</div><div class="calendar-legend"><div class="legend-item"><div class="legend-color available"></div><span>Available</span></div><div class="legend-item"><div class="legend-color booked"></div><span>Booked</span></div></div>`;
            document.getElementById('calendarContainer').innerHTML = calendarHtml;
        }
        
        function changeMonth(delta) { currentCalendarDate.setMonth(currentCalendarDate.getMonth() + delta); renderRoomCalendar(); }
        function goToToday() { currentCalendarDate = new Date(); renderRoomCalendar(); }
        
        // ========== ANALYTICS ==========
        async function loadAnalytics() {
            if (!currentUserId) return;
            try {
                const hotelsSnapshot = await db.collection('hotels').where('owner_id', '==', currentUserId).get();
                let hotels = [];
                hotelsSnapshot.forEach(function(doc) { const hotel = doc.data(); hotel.id = doc.id; hotels.push(hotel); });
                const select = document.getElementById('calendarHotelSelect');
                select.innerHTML = '<option value="">Select a hotel</option>';
                hotels.forEach(hotel => { if (hotel.status === 'approved') { const option = document.createElement('option'); option.value = hotel.id; option.textContent = hotel.name + ' (' + hotel.location + ')'; select.appendChild(option); } });
                const approvedHotels = hotels.filter(function(h) { return h.status === 'approved'; });
                let totalBookings = 0, totalGuests = 0, totalRating = 0, totalRevenue = 0;
                let allBookings = [], hotelRevenues = [], hotelNames = [], hotelRatings = [], hotelBookingCounts = [];
                let monthlyBookings = {};
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                const today = new Date();
                for (let i = 5; i >= 0; i--) { const d = new Date(today.getFullYear(), today.getMonth() - i, 1); const key = months[d.getMonth()] + ' ' + d.getFullYear(); monthlyBookings[key] = 0; }
                for (let i = 0; i < approvedHotels.length; i++) {
                    const hotel = approvedHotels[i];
                    const bookingsSnapshot = await db.collection('bookings').where('hotel_id', '==', hotel.id).get();
                    let hotelRevenue = 0;
                    let hotelBookingCount = 0;
                    bookingsSnapshot.forEach(function(doc) {
                        const booking = doc.data();
                        allBookings.push(booking);
                        hotelBookingCount++;
                        totalBookings++;
                        totalGuests += booking.guests || 2;
                        hotelRevenue += booking.total_price || 0;
                        totalRevenue += booking.total_price || 0;
                        if (booking.booking_date) {
                            const date = new Date(booking.booking_date);
                            const monthKey = months[date.getMonth()] + ' ' + date.getFullYear();
                            if (monthlyBookings[monthKey] !== undefined) monthlyBookings[monthKey]++;
                        }
                    });
                    totalRating += hotel.rating || 0;
                    hotelRevenues.push(hotelRevenue);
                    hotelNames.push(hotel.name);
                    hotelRatings.push(hotel.rating || 0);
                    hotelBookingCounts.push(hotelBookingCount);
                }
                const avgRating = approvedHotels.length > 0 ? (totalRating / approvedHotels.length).toFixed(1) : 0;
                document.getElementById('totalBookings').textContent = totalBookings;
                document.getElementById('totalGuests').textContent = totalGuests;
                document.getElementById('avgRating').textContent = avgRating;
                document.getElementById('analyticsRevenue').textContent = formatCurrency(totalRevenue);
                
                if (revenueChart) revenueChart.destroy();
                if (trendsChart) trendsChart.destroy();
                if (statusChart) statusChart.destroy();
                if (ratingsChart) ratingsChart.destroy();
                
                const ctx1 = document.getElementById('revenueChart').getContext('2d');
                revenueChart = new Chart(ctx1, { type: 'bar', data: { labels: hotelNames.slice(0, 5), datasets: [{ label: 'Revenue (₱)', data: hotelRevenues.slice(0, 5), backgroundColor: 'rgba(160,139,122,0.8)', borderRadius: 8 }] }, options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'top' }, tooltip: { callbacks: { label: function(context) { return formatCurrency(context.raw); } } } } } });
                
                const ctx2 = document.getElementById('trendsChart').getContext('2d');
                trendsChart = new Chart(ctx2, { type: 'line', data: { labels: Object.keys(monthlyBookings), datasets: [{ label: 'Bookings', data: Object.values(monthlyBookings), borderColor: '#A08B7A', backgroundColor: 'rgba(160,139,122,0.1)', fill: true, tension: 0.4, pointBackgroundColor: '#A08B7A', pointBorderColor: 'white', pointRadius: 5 }] }, options: { responsive: true } });
                
                const pendingCount = hotels.filter(h => h.status === 'pending').length;
                const approvedCountStatus = hotels.filter(h => h.status === 'approved').length;
                const rejectedCount = hotels.filter(h => h.status === 'rejected').length;
                const ctx3 = document.getElementById('statusChart').getContext('2d');
                statusChart = new Chart(ctx3, { type: 'doughnut', data: { labels: ['Approved', 'Pending', 'Rejected'], datasets: [{ data: [approvedCountStatus, pendingCount, rejectedCount], backgroundColor: ['#10B981', '#F59E0B', '#EF4444'], borderWidth: 0 }] }, options: { responsive: true, plugins: { legend: { position: 'bottom' } } } });
                
                const ctx4 = document.getElementById('ratingsChart').getContext('2d');
                ratingsChart = new Chart(ctx4, { type: 'radar', data: { labels: hotelNames.slice(0, 5), datasets: [{ label: 'Rating (0-5)', data: hotelRatings.slice(0, 5), backgroundColor: 'rgba(160,139,122,0.2)', borderColor: '#A08B7A', pointBackgroundColor: '#A08B7A', pointBorderColor: 'white', pointRadius: 5 }] }, options: { responsive: true, scales: { r: { min: 0, max: 5, ticks: { stepSize: 1 } } } } });
                
                // Hotel Performance Table
                if (approvedHotels.length > 0) {
                    let tableHtml = '<div class="performance-table-container"><table class="performance-table"><thead><tr><th>Hotel Name</th><th>Location</th><th>Total Bookings</th><th>Rating</th><th>Total Revenue</th></tr></thead><tbody>';
                    for (let i = 0; i < approvedHotels.length; i++) {
                        const hotel = approvedHotels[i];
                        const hotelRevenue = hotelRevenues[i] || 0;
                        const bookingCount = hotelBookingCounts[i] || 0;
                        const fullStars = Math.floor(hotel.rating || 0);
                        const halfStar = (hotel.rating || 0) - fullStars >= 0.5;
                        let starsHtml = '';
                        for (let s = 0; s < fullStars; s++) starsHtml += '★';
                        if (halfStar) starsHtml += '½';
                        for (let s = starsHtml.length; s < 5; s++) starsHtml += '☆';
                        tableHtml += `<tr>
                            <td><strong>${escapeHtml(hotel.name)}</strong></td>
                            <td>${escapeHtml(hotel.location)}</td>
                            <td>${bookingCount}</td>
                            <td><span class="rating-stars">${starsHtml}</span> ${hotel.rating || 0}</td>
                            <td style="color:#A08B7A; font-weight:600;">${formatCurrency(hotelRevenue)}</td>
                        </tr>`;
                    }
                    tableHtml += '</tbody>}</div>';
                    document.getElementById('analyticsTable').innerHTML = tableHtml;
                } else { document.getElementById('analyticsTable').innerHTML = '<div class="empty-state">No approved hotels yet.</div>'; }
                
                // Recent Bookings Table
                if (allBookings.length > 0) {
                    allBookings.sort(function(a,b) { return new Date(b.booking_date) - new Date(a.booking_date); });
                    let bookingsHtml = '<div class="bookings-table"><table><thead><tr><th>Guest</th><th>Hotel / Room</th><th>Check In</th><th>Check Out</th><th>Guests</th><th>Total</th></tr></thead><tbody>';
                    for (let i = 0; i < Math.min(allBookings.length, 20); i++) {
                        const b = allBookings[i];
                        const checkInFormatted = formatDate(b.check_in_date);
                        const checkOutFormatted = formatDate(b.check_out_date);
                        bookingsHtml += `<tr>
                            <td><strong>${escapeHtml(b.user_name || 'Guest')}</strong><br><small>${escapeHtml(b.user_email || '')}</small></td>
                            <td><strong>${escapeHtml(b.hotel_name || 'N/A')}</strong><br><small class="booking-room-detail">Room ${escapeHtml(b.room_number || '?')} (${escapeHtml(b.room_type || 'Standard')})</small></td>
                            <td>${checkInFormatted}<br><small>2:00 PM</small></td>
                            <td>${checkOutFormatted}<br><small>11:00 AM</small></td>
                            <td>${b.guests || 2}</td>
                            <td style="color:#A08B7A; font-weight:600;">${formatCurrency(b.total_price || 0)}</td>
                        </tr>`;
                    }
                    bookingsHtml += '</tbody>}</div>';
                    document.getElementById('ownerBookingsContainer').innerHTML = bookingsHtml;
                } else { document.getElementById('ownerBookingsContainer').innerHTML = '<div class="empty-state">No bookings yet.</div>'; }
            } catch(error) { console.error(error); }
        }
        
        auth.onAuthStateChanged(async function(user) {
            if (user) { const userDoc = await db.collection('users').doc(user.uid).get(); if (userDoc.exists && userDoc.data().role === 'owner') { loadDashboard(); } else { window.location.href = 'index.php'; } }
            else { window.location.href = 'login.php'; }
        });
    </script>
</body>
</html>