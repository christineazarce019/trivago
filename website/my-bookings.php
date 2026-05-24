<?php 
session_start();

// If user is not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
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
    <title>My Bookings | Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F3F4F6; color: #1F2937; }
        
        .top-nav { background: white; border-bottom: 1px solid #E5E7EB; position: sticky; top: 0; z-index: 100; }
        .nav-container { max-width: 1400px; margin: 0 auto; padding: 0 24px; display: flex; justify-content: space-between; align-items: center; height: 70px; }
        .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo-icon { width: 40px; height: 40px; background: #A08B7A; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 20px; }
        .logo-text { font-size: 22px; font-weight: 600; color: #5A4A3A; }
        .user-info { display: flex; align-items: center; gap: 16px; background: #F3F4F6; padding: 8px 16px; border-radius: 40px; }
        .user-name { font-weight: 600; color: #1F2937; }
        .logout-btn { background: none; border: none; color: #DC2626; cursor: pointer; text-decoration: none; font-weight: 500; }
        .logout-btn:hover { color: #B91C1C; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 32px 24px; }
        .welcome-banner { background: linear-gradient(135deg, #A08B7A 0%, #8B7665 100%); border-radius: 20px; padding: 32px; margin-bottom: 32px; color: white; }
        .welcome-banner h2 { font-size: 28px; font-weight: 600; margin-bottom: 8px; }
        .welcome-banner p { opacity: 0.9; }
        
        .bookings-grid { display: grid; gap: 20px; }
        .booking-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: transform 0.2s, box-shadow 0.2s; }
        .booking-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .booking-header { background: #F9FAFB; padding: 16px 20px; border-bottom: 1px solid #E5E7EB; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .booking-hotel { font-size: 18px; font-weight: 600; color: #1F2937; }
        .booking-status { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-confirmed { background: #D1FAE5; color: #065F46; }
        .status-cancelled { background: #FEE2E2; color: #991B1B; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        
        .booking-details { padding: 20px; display: flex; flex-wrap: wrap; gap: 24px; }
        .booking-detail-item { flex: 1; min-width: 150px; }
        .booking-detail-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #6B7280; margin-bottom: 6px; }
        .booking-detail-value { font-size: 16px; font-weight: 500; color: #1F2937; }
        .booking-price { font-size: 22px; font-weight: 700; color: #A08B7A; }
        .booking-room-info { background: #F3F4F6; padding: 4px 10px; border-radius: 12px; display: inline-block; font-size: 13px; margin-top: 6px; }
        
        .booking-footer { background: #F9FAFB; padding: 12px 20px; border-top: 1px solid #E5E7EB; display: flex; justify-content: flex-end; gap: 12px; }
        .cancel-btn { background: #FEE2E2; color: #DC2626; border: none; padding: 8px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .cancel-btn:hover { background: #FECACA; }
        .view-hotel-btn { background: #F3F4F6; color: #374151; border: none; padding: 8px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .view-hotel-btn:hover { background: #E5E7EB; }
        
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 20px; color: #6B7280; }
        .empty-state-icon { font-size: 64px; margin-bottom: 16px; }
        .back-link { display: inline-block; margin-top: 24px; color: #A08B7A; text-decoration: none; font-weight: 500; transition: color 0.2s; }
        .back-link:hover { color: #8B7665; text-decoration: underline; }
        
        .loading { text-align: center; padding: 60px; color: #6B7280; }
        .message { padding: 12px 20px; border-radius: 10px; margin-bottom: 20px; display: none; }
        .message.success { background: #D1FAE5; color: #065F46; display: block; }
        .message.error { background: #FEE2E2; color: #991B1B; display: block; }
        .message.info { background: #DBEAFE; color: #1E40AF; display: block; }
        
        @media (max-width: 768px) {
            .booking-details { flex-direction: column; gap: 12px; }
            .booking-header { flex-direction: column; align-items: flex-start; }
            .booking-footer { flex-direction: column; }
            .cancel-btn, .view-hotel-btn { text-align: center; }
        }
    </style>
</head>
<body>
    <div class="top-nav">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">L</div>
                <span class="logo-text">Luxestay</span>
            </a>
            <div class="user-info">
                <span class="user-name">✈️ <?php echo htmlspecialchars($user_name); ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="welcome-banner">
            <h2>My Bookings 📋</h2>
            <p>View and manage your hotel reservations</p>
        </div>
        
        <div id="messageBox" class="message"></div>
        <div id="bookingsContainer">
            <div class="loading">Loading your bookings...</div>
        </div>
        
        <a href="index.php" class="back-link">← Back to Search Hotels</a>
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
        
        const phpUserId = "<?php echo $user_id; ?>";
        let firebaseUserId = null;
        
        function showMessage(text, type) {
            const msgBox = document.getElementById('messageBox');
            msgBox.textContent = text;
            msgBox.className = 'message ' + type;
            setTimeout(function() { msgBox.style.display = 'none'; msgBox.className = 'message'; }, 5000);
            msgBox.style.display = 'block';
        }
        
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return 'N/A';
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }
        
        function formatCurrency(amount) {
            return '₱' + (amount || 0).toLocaleString();
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        async function cancelBooking(bookingId, hotelName) {
            if (!confirm(`Are you sure you want to cancel your booking at ${hotelName}?`)) return;
            
            try {
                await db.collection('bookings').doc(bookingId).update({
                    status: 'cancelled',
                    cancelled_at: new Date().toISOString()
                });
                showMessage(`Booking at ${hotelName} has been cancelled`, 'success');
                loadBookings();
            } catch (error) {
                showMessage('Error cancelling booking: ' + error.message, 'error');
            }
        }
        
        async function loadBookings() {
            if (!firebaseUserId) {
                document.getElementById('bookingsContainer').innerHTML = '<div class="loading">Waiting for authentication...</div>';
                return;
            }
            
            try {
                // Simple query without orderBy to avoid index requirement
                const q = db.collection('bookings').where('user_id', '==', firebaseUserId);
                const snapshot = await q.get();
                
                if (!snapshot.empty) {
                    // Convert to array for sorting
                    let bookings = [];
                    snapshot.forEach(doc => {
                        const booking = doc.data();
                        booking.id = doc.id;
                        bookings.push(booking);
                    });
                    
                    // Sort by booking_date descending (newest first) in JavaScript
                    bookings.sort((a, b) => new Date(b.booking_date) - new Date(a.booking_date));
                    
                    let bookingsHtml = '<div class="bookings-grid">';
                    
                    bookings.forEach(booking => {
                        const bookingId = booking.id;
                        const statusClass = booking.status === 'confirmed' ? 'status-confirmed' : (booking.status === 'cancelled' ? 'status-cancelled' : 'status-pending');
                        const statusText = booking.status ? booking.status.toUpperCase() : 'CONFIRMED';
                        const extraGuestInfo = booking.extra_guests > 0 ? `<span class="booking-room-info">➕ Extra guest fee: ${formatCurrency(booking.extra_guest_total)}</span>` : '';
                        
                        bookingsHtml += `
                            <div class="booking-card">
                                <div class="booking-header">
                                    <h3 class="booking-hotel">🏨 ${escapeHtml(booking.hotel_name)}</h3>
                                    <span class="booking-status ${statusClass}">${statusText}</span>
                                </div>
                                <div class="booking-details">
                                    <div class="booking-detail-item">
                                        <div class="booking-detail-label">📅 STAY DATES</div>
                                        <div class="booking-detail-value">${formatDate(booking.check_in_date)} → ${formatDate(booking.check_out_date)}</div>
                                        <div class="booking-room-info">${booking.nights} nights</div>
                                    </div>
                                    <div class="booking-detail-item">
                                        <div class="booking-detail-label">🛏️ ROOM</div>
                                        <div class="booking-detail-value">Room ${escapeHtml(booking.room_number)}</div>
                                        <div class="booking-room-info">${escapeHtml(booking.room_type)}</div>
                                    </div>
                                    <div class="booking-detail-item">
                                        <div class="booking-detail-label">👥 GUESTS</div>
                                        <div class="booking-detail-value">${booking.guests} guest${booking.guests > 1 ? 's' : ''}</div>
                                        ${extraGuestInfo}
                                    </div>
                                    <div class="booking-detail-item">
                                        <div class="booking-detail-label">💰 TOTAL AMOUNT</div>
                                        <div class="booking-price">${formatCurrency(booking.total_price)}</div>
                                        <div class="booking-room-info">₱${booking.price_per_night} per night</div>
                                    </div>
                                </div>
                                <div class="booking-footer">
                                    <a href="index.php" class="view-hotel-btn">Browse Hotels</a>
                                    ${booking.status === 'confirmed' ? `<button class="cancel-btn" onclick="cancelBooking('${bookingId}', '${escapeHtml(booking.hotel_name).replace(/'/g, "\\'")}')">Cancel Booking</button>` : ''}
                                </div>
                            </div>
                        `;
                    });
                    
                    bookingsHtml += '</div>';
                    document.getElementById('bookingsContainer').innerHTML = bookingsHtml;
                    showMessage(`Found ${bookings.length} booking${bookings.length > 1 ? 's' : ''}`, 'info');
                } else {
                    document.getElementById('bookingsContainer').innerHTML = `
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <h3>No Bookings Yet</h3>
                            <p>You haven't made any hotel reservations yet.</p>
                            <a href="index.php" style="display: inline-block; margin-top: 20px; background: #A08B7A; color: white; padding: 10px 24px; border-radius: 30px; text-decoration: none;">Browse Hotels →</a>
                        </div>
                    `;
                }
            } catch (error) {
                console.error('Error loading bookings:', error);
                document.getElementById('bookingsContainer').innerHTML = '<div class="empty-state">Error loading bookings. Please refresh the page.</div>';
                showMessage('Error loading bookings: ' + error.message, 'error');
            }
        }
        
        auth.onAuthStateChanged(async (user) => {
            if (user) {
                firebaseUserId = user.uid;
                console.log('Firebase user UID:', firebaseUserId);
                loadBookings();
            } else {
                console.log('No Firebase user found, redirecting to login...');
                window.location.href = 'login.php';
            }
        });
    </script>
</body>
</html>