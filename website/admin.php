<?php 
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$user_name = $_SESSION['user_name'];
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F3F4F6; color: #1F2937; }
        
        .top-nav { background: white; border-bottom: 1px solid #E5E7EB; position: sticky; top: 0; z-index: 100; }
        .nav-container { max-width: 1400px; margin: 0 auto; padding: 0 24px; display: flex; justify-content: space-between; align-items: center; height: 70px; }
        .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo-icon { width: 40px; height: 40px; background: #A08B7A; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px; }
        .logo-text { font-size: 22px; font-weight: 600; color: #5A4A3A; }
        .nav-links { display: flex; gap: 32px; align-items: center; }
        .nav-links a { text-decoration: none; color: #4B5563; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover { color: #A08B7A; }
        .user-info { display: flex; align-items: center; gap: 16px; background: #F3F4F6; padding: 8px 16px; border-radius: 40px; }
        .user-name { font-weight: 600; color: #1F2937; }
        .logout-btn { background: none; border: none; color: #DC2626; cursor: pointer; font-weight: 500; text-decoration: none; }
        .logout-btn:hover { color: #B91C1C; }
        
        .dashboard-container { max-width: 1400px; margin: 0 auto; padding: 32px 24px; }
        
        .welcome-banner { background: linear-gradient(135deg, #A08B7A 0%, #8B7665 100%); border-radius: 20px; padding: 32px; margin-bottom: 32px; color: white; }
        .welcome-banner h2 { font-size: 28px; font-weight: 600; margin-bottom: 8px; }
        .welcome-banner p { opacity: 0.9; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .stat-card h3 { font-size: 14px; font-weight: 600; color: #6B7280; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-number { font-size: 36px; font-weight: 700; }
        .stat-pending .stat-number { color: #F59E0B; }
        .stat-approved .stat-number { color: #10B981; }
        .stat-rejected .stat-number { color: #EF4444; }
        .stat-revenue .stat-number { color: #A08B7A; }
        
        .section-title { font-size: 24px; font-weight: 600; margin-bottom: 24px; color: #1F2937; }
        
        .tabs { display: flex; gap: 16px; margin-bottom: 24px; border-bottom: 2px solid #E5E7EB; }
        .tab-btn { padding: 12px 24px; background: none; border: none; font-size: 16px; font-weight: 600; cursor: pointer; color: #6B7280; transition: all 0.2s; }
        .tab-btn.active { color: #A08B7A; border-bottom: 2px solid #A08B7A; }
        .tab-btn:hover { color: #A08B7A; }
        
        .hotels-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 24px; }
        .hotel-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .hotel-card:hover { transform: translateY(-4px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .hotel-image { width: 100%; height: 200px; object-fit: cover; }
        .hotel-info { padding: 20px; }
        .hotel-name { font-size: 20px; font-weight: 600; margin-bottom: 6px; color: #1F2937; }
        .hotel-location { color: #6B7280; font-size: 14px; margin-bottom: 12px; }
        .hotel-description { color: #4B5563; font-size: 14px; margin-bottom: 16px; line-height: 1.5; }
        .price-section { display: flex; align-items: baseline; gap: 12px; margin-bottom: 12px; }
        .original-price { text-decoration: line-through; color: #9CA3AF; font-size: 14px; }
        .current-price { font-size: 24px; font-weight: 700; color: #A08B7A; }
        .price-night { color: #6B7280; font-size: 14px; }
        .amenities { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .amenity-tag { background: #F3F4F6; padding: 4px 12px; border-radius: 20px; font-size: 12px; color: #4B5563; }
        .owner-info { background: #F3F4F6; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .action-buttons { display: flex; gap: 12px; }
        .approve-btn, .reject-btn { flex: 1; padding: 10px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: opacity 0.2s; }
        .approve-btn { background: #10B981; color: white; }
        .approve-btn:hover { background: #059669; }
        .reject-btn { background: #EF4444; color: white; }
        .reject-btn:hover { background: #DC2626; }
        
        .bookings-table { background: white; border-radius: 16px; overflow-x: auto; }
        .bookings-table table { width: 100%; border-collapse: collapse; }
        .bookings-table th { padding: 12px; text-align: left; background: #F3F4F6; font-weight: 600; }
        .bookings-table td { padding: 12px; border-bottom: 1px solid #E5E7EB; }
        
        .loading { text-align: center; padding: 60px; color: #6B7280; }
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 16px; color: #6B7280; }
        
        @media (max-width: 768px) {
            .hotels-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>
    <div class="top-nav">
        <div class="nav-container">
            <a href="admin.php" class="logo">
                <div class="logo-icon">L</div>
                <span class="logo-text">Luxestay Admin</span>
            </a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="#">Hotels</a>
                <a href="#">Bookings</a>
                <a href="#">Users</a>
            </div>
            <div class="user-info">
                <span class="user-name">👑 <?php echo htmlspecialchars($user_name); ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="dashboard-container">
        <div class="welcome-banner">
            <h2>Welcome back, <?php echo htmlspecialchars($user_name); ?>! 👑</h2>
            <p>Manage hotel listings, approve or reject submissions from business owners</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card stat-pending"><h3>⏳ Pending Approval</h3><div class="stat-number" id="pendingCount">0</div></div>
            <div class="stat-card stat-approved"><h3>✅ Approved Hotels</h3><div class="stat-number" id="approvedCount">0</div></div>
            <div class="stat-card stat-rejected"><h3>❌ Rejected Hotels</h3><div class="stat-number" id="rejectedCount">0</div></div>
            <div class="stat-card stat-revenue"><h3>💰 Total Revenue</h3><div class="stat-number" id="totalRevenue">$0</div></div>
        </div>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="loadHotels('pending', this)">Pending Approval</button>
            <button class="tab-btn" onclick="loadHotels('approved', this)">Approved Hotels</button>
            <button class="tab-btn" onclick="loadHotels('rejected', this)">Rejected Hotels</button>
            <button class="tab-btn" onclick="loadAllBookings(this)">All Bookings</button>
        </div>
        
        <div id="hotelsContainer">
            <div class="loading">Loading hotels...</div>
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
        
        let currentStatus = 'pending';
        let currentTab = null;
        
        async function loadStats() {
            try {
                const pending = await db.collection('hotels').where('status', '==', 'pending').get();
                const approved = await db.collection('hotels').where('status', '==', 'approved').get();
                const rejected = await db.collection('hotels').where('status', '==', 'rejected').get();
                const bookings = await db.collection('bookings').get();
                let totalRevenue = 0;
                bookings.forEach(doc => totalRevenue += doc.data().total_price || 0);
                document.getElementById('pendingCount').textContent = pending.size;
                document.getElementById('approvedCount').textContent = approved.size;
                document.getElementById('rejectedCount').textContent = rejected.size;
                document.getElementById('totalRevenue').textContent = `$${totalRevenue.toLocaleString()}`;
            } catch (error) { console.error(error); }
        }
        
        async function loadHotels(status, btnElement) {
            currentStatus = status;
            currentTab = 'hotels';
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            if (btnElement) btnElement.classList.add('active');
            try {
                const snapshot = await db.collection('hotels').where('status', '==', status).get();
                let hotels = [];
                snapshot.forEach(doc => hotels.push({ id: doc.id, ...doc.data() }));
                hotels.sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
                if (hotels.length > 0) {
                    document.getElementById('hotelsContainer').innerHTML = `<div class="hotels-grid">${hotels.map(hotel => `
                        <div class="hotel-card"><img class="hotel-image" src="${hotel.image}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'100%25\' height=\'100%25\' viewBox=\'0 0 400 200\'%3E%3Crect width=\'400\' height=\'200\' fill=\'%23cccccc\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' fill=\'%23666666\'%3ENo%20Image%3C/text%3E%3C/svg%3E'"><div class="hotel-info"><h3 class="hotel-name">${escapeHtml(hotel.name)}</h3><div class="hotel-location">📍 ${escapeHtml(hotel.location)}</div><p class="hotel-description">${escapeHtml(hotel.description || 'No description provided')}</p><div class="price-section"><span class="original-price">$${hotel.originalPrice}</span><span class="current-price">$${hotel.price}</span><span class="price-night">/night</span></div><div class="amenities">${(hotel.amenities || []).slice(0,5).map(a => `<span class="amenity-tag">${escapeHtml(a)}</span>`).join('')}</div><div class="owner-info"><strong>Owner:</strong> ${escapeHtml(hotel.owner_email || 'Unknown')}<br><strong>Rooms:</strong> ${hotel.rooms || 1} | <strong>Rating:</strong> ${hotel.rating || 0} ⭐</div>${status === 'pending' ? `<div class="action-buttons"><button class="approve-btn" onclick="approveHotel('${hotel.id}')">✅ Approve</button><button class="reject-btn" onclick="rejectHotel('${hotel.id}')">❌ Reject</button></div>` : ''}</div></div>
                    `).join('')}</div>`;
                } else { document.getElementById('hotelsContainer').innerHTML = `<div class="empty-state">No ${status} hotels found.</div>`; }
                loadStats();
            } catch (error) { console.error(error); document.getElementById('hotelsContainer').innerHTML = '<div class="empty-state">Error loading hotels</div>'; }
        }
        
        async function approveHotel(hotelId) {
            if (!confirm('Approve this hotel? It will appear on the main website for travellers to book.')) return;
            try { await db.collection('hotels').doc(hotelId).update({ status: 'approved', approved_at: new Date().toISOString() }); alert('✅ Hotel approved successfully!'); loadHotels(currentStatus, document.querySelector('.tab-btn.active')); } 
            catch (error) { alert('Error approving hotel: ' + error.message); }
        }
        
        async function rejectHotel(hotelId) {
            if (!confirm('Reject this hotel? The owner will be notified.')) return;
            try { await db.collection('hotels').doc(hotelId).update({ status: 'rejected', rejected_at: new Date().toISOString() }); alert('❌ Hotel rejected.'); loadHotels(currentStatus, document.querySelector('.tab-btn.active')); } 
            catch (error) { alert('Error rejecting hotel: ' + error.message); }
        }
        
        async function loadAllBookings(btnElement) {
            currentTab = 'bookings';
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            if (btnElement) btnElement.classList.add('active');
            try {
                const snapshot = await db.collection('bookings').orderBy('booking_date', 'desc').get();
                let totalRevenue = 0;
                let bookings = [];
                snapshot.forEach(doc => { const b = doc.data(); bookings.push(b); totalRevenue += b.total_price || 0; });
                if (bookings.length > 0) {
                    document.getElementById('hotelsContainer').innerHTML = `
                        <div class="stat-card" style="margin-bottom:20px;"><h3>💰 Total Platform Revenue</h3><div class="stat-number" style="color:#A08B7A;">$${totalRevenue.toLocaleString()}</div></div>
                        <div class="bookings-table"><table><thead><tr><th>Guest</th><th>Hotel</th><th>Check In</th><th>Check Out</th><th>Guests</th><th>Nights</th><th>Total</th></tr></thead><tbody>
                        ${bookings.map(b => `<tr><td>${escapeHtml(b.user_name)}<br><small>${escapeHtml(b.user_email)}</small></td><td>${escapeHtml(b.hotel_name)}</td><td>${b.check_in}</td><td>${b.check_out}</td><td>${b.guests}</td><td>${b.nights}</td><td style="color:#A08B7A; font-weight:600;">$${b.total_price}</td></tr>`).join('')}
                        </tbody></table></div>`;
                } else { document.getElementById('hotelsContainer').innerHTML = '<div class="empty-state">No bookings yet</div>'; }
                loadStats();
            } catch (error) { console.error(error); document.getElementById('hotelsContainer').innerHTML = '<div class="empty-state">Error loading bookings</div>'; }
        }
        
        function escapeHtml(text) { if (!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        
        auth.onAuthStateChanged(async (user) => {
            if (user) { const userDoc = await db.collection('users').doc(user.uid).get(); if (userDoc.exists && userDoc.data().role === 'admin') { loadHotels('pending', document.querySelector('.tab-btn.active')); } else { window.location.href = 'index.php'; } } 
            else { window.location.href = 'login.php'; }
        });
    </script>
</body>
</html>