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
        .logout-btn { background: none; border: none; color: #DC2626; cursor: pointer; text-decoration: none; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 32px 24px; }
        .welcome-banner { background: linear-gradient(135deg, #A08B7A 0%, #8B7665 100%); border-radius: 20px; padding: 32px; margin-bottom: 32px; color: white; }
        .welcome-banner h2 { font-size: 28px; font-weight: 600; margin-bottom: 8px; }
        
        .bookings-grid { display: grid; gap: 20px; }
        .booking-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; }
        .booking-info { flex: 1; padding: 20px; }
        .booking-hotel { font-size: 20px; font-weight: 600; margin-bottom: 8px; }
        .booking-dates { color: #6B7280; margin-bottom: 12px; }
        .booking-price { font-size: 24px; font-weight: 700; color: #A08B7A; margin-top: 12px; }
        .status-confirmed { background: #D1FAE5; color: #065F46; padding: 4px 12px; border-radius: 20px; display: inline-block; font-size: 12px; font-weight: 600; }
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 16px; color: #6B7280; }
        .back-link { display: inline-block; margin-top: 20px; color: #A08B7A; text-decoration: none; }
        
        @media (max-width: 768px) {
            .booking-card { flex-direction: column; }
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
        
        <div id="bookingsContainer">
            <div class="empty-state">Loading your bookings...</div>
        </div>
        
        <a href="index.php" class="back-link">← Back to Search</a>
    </div>

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>
    
    <script>
        const firebaseConfig = {
            apiKey: "AIzaSyAOrynwjsSc5wV9wffOAQwDTJ_jqlfg-fY",
            authDomain: "trivago-hotel-booking.firebaseapp.com",
            databaseURL: "https://trivago-hotel-booking-default-rtdb.firebaseio.com",
            projectId: "trivago-hotel-booking",
            storageBucket: "trivago-hotel-booking.firebasestorage.app",
            messagingSenderId: "583688036856",
            appId: "1:583688036856:web:a354e7704d7a0804e9360d"
        };
        
        firebase.initializeApp(firebaseConfig);
        const auth = firebase.auth();
        const db = firebase.firestore();
        
        const currentUserId = "<?php echo $user_id; ?>";
        
        async function loadBookings() {
            try {
                const q = db.collection('bookings').where('user_id', '==', currentUserId).orderBy('booking_date', 'desc');
                const snapshot = await q.get();
                
                if (!snapshot.empty) {
                    let bookingsHtml = '<div class="bookings-grid">';
                    snapshot.forEach(doc => {
                        const booking = doc.data();
                        bookingsHtml += `
                            <div class="booking-card">
                                <div class="booking-info">
                                    <h3 class="booking-hotel">🏨 ${escapeHtml(booking.hotel_name)}</h3>
                                    <div class="booking-dates">
                                        📅 ${booking.check_in} → ${booking.check_out} (${booking.nights} nights)
                                    </div>
                                    <div>👥 ${booking.guests} guests</div>
                                    <div class="booking-price">$${booking.total_price}</div>
                                    <div style="margin-top: 12px;"><span class="status-confirmed">✓ ${booking.status}</span></div>
                                </div>
                            </div>
                        `;
                    });
                    bookingsHtml += '</div>';
                    document.getElementById('bookingsContainer').innerHTML = bookingsHtml;
                } else {
                    document.getElementById('bookingsContainer').innerHTML = '<div class="empty-state">No bookings yet. Start exploring hotels to make your first booking!</div>';
                }
            } catch (error) {
                console.error(error);
                document.getElementById('bookingsContainer').innerHTML = '<div class="empty-state">Error loading bookings</div>';
            }
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        auth.onAuthStateChanged(async (user) => {
            if (user) {
                loadBookings();
            } else {
                window.location.href = 'login.php';
            }
        });
    </script>
</body>
</html>