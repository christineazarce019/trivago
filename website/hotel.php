<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Details – Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FAF8F5; color: #5A4A3A; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 32px; }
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
        .nav a { text-decoration: none; color: #5A4A3A; font-weight: 500; }
        .nav a:hover { color: #A08B7A; }
        .header-actions { display: flex; gap: 20px; align-items: center; }
        .signin-btn {
            background: #A08B7A;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
        .back-link { display: inline-block; margin: 24px 0; color: #A08B7A; text-decoration: none; }
        .hotel-header { background: white; border-radius: 24px; padding: 24px; margin-bottom: 24px; }
        .hotel-image { width: 100%; height: 400px; object-fit: cover; border-radius: 20px; margin-bottom: 24px; }
        .hotel-name { font-size: 36px; font-family: 'Playfair Display', serif; margin-bottom: 8px; }
        .hotel-location { color: #8B7E72; margin-bottom: 16px; }
        .rating-badge { background: #A08B7A; color: white; padding: 6px 14px; border-radius: 30px; display: inline-block; }
        .date-info { background: #F0EBE3; padding: 16px; border-radius: 20px; margin: 24px 0; }
        .deals-section { background: white; border-radius: 24px; padding: 24px; margin-bottom: 24px; }
        .deals-title { font-size: 24px; margin-bottom: 20px; border-bottom: 2px solid #A08B7A; display: inline-block; }
        .deal-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            border: 1px solid #E0D5C8;
            border-radius: 20px;
            margin-bottom: 12px;
        }
        .partner-info { display: flex; align-items: center; gap: 12px; }
        .partner-logo { font-size: 32px; }
        .saving-badge { background: #00A699; color: white; padding: 2px 8px; border-radius: 20px; font-size: 11px; margin-left: 8px; }
        .price-amount { font-size: 26px; font-weight: 700; color: #A08B7A; }
        .view-deal { background: #A08B7A; color: white; border: none; padding: 10px 24px; border-radius: 30px; cursor: pointer; }
        .info-section { background: white; border-radius: 24px; padding: 24px; margin-bottom: 24px; }
        .amenities-list { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 16px; }
        .amenity-item { background: #F0EBE3; padding: 8px 20px; border-radius: 40px; font-size: 14px; }
        .footer { background: #5A4A3A; color: white; padding: 40px 0; text-align: center; margin-top: 40px; }
        .loading, .error { text-align: center; padding: 60px; background: white; border-radius: 24px; }
        @media (max-width: 768px) {
            .hotel-image { height: 250px; }
            .hotel-name { font-size: 28px; }
            .deal-card { flex-direction: column; gap: 12px; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo"><div class="logo-icon">L</div><span class="logo-text">Luxestay</span></a>
                <div class="nav"><a href="index.php">Stays</a><a href="#">Experiences</a><a href="#">Destinations</a><a href="#">Deals</a></div>
                <div class="header-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                        <a href="logout.php" style="color:#A08B7A;">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="signin-btn">Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div id="content"><div class="loading">Loading hotel details...</div></div>
    </div>

    <div class="footer"><div class="container">© 2026 Luxestay. All rights reserved.</div></div>

    <script>
        const API_URL = 'http://localhost/TRIVAGO/api';
        const urlParams = new URLSearchParams(window.location.search);
        const hotelId = urlParams.get('id');
        const checkIn = urlParams.get('check_in') || '';
        const checkOut = urlParams.get('check_out') || '';
        const guests = urlParams.get('guests') || 1;

        async function loadHotel() {
            const container = document.getElementById('content');
            try {
                const response = await fetch(`${API_URL}/hotel.php?id=${hotelId}`);
                const data = await response.json();
                if (!data.success) { container.innerHTML = `<div class="error">❌ ${data.message}</div>`; return; }
                
                const hotel = data.data;
                const nights = (checkIn && checkOut) ? Math.max(1, Math.ceil((new Date(checkOut) - new Date(checkIn)) / (1000 * 60 * 60 * 24))) : 1;
                
                const partners = [
                    { name: 'Booking.com', price: hotel.price, saving: 0, logo: '🏨' },
                    { name: 'Expedia', price: hotel.price - 5, saving: 5, logo: '✈️' },
                    { name: 'Agoda', price: hotel.price + 10, saving: -10, logo: '🌏' },
                    { name: 'Hotels.com', price: hotel.price - 8, saving: 8, logo: '🏢' }
                ];
                
                let html = `<a href="search.php?destination=${encodeURIComponent(hotel.location.split(',')[0])}" class="back-link">← Back to results</a>
                    <div class="hotel-header">
                        <img src="${hotel.image}" class="hotel-image" onerror="this.src='https://via.placeholder.com/600x400?text=Hotel+Image'">
                        <h1 class="hotel-name">${escapeHtml(hotel.name)}</h1>
                        <p class="hotel-location">📍 ${escapeHtml(hotel.location)}</p>
                        <div class="rating-badge">★ ${hotel.rating} (${hotel.reviews} reviews)</div>
                    </div>`;
                
                if (checkIn && checkOut) {
                    const checkInDate = new Date(checkIn).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    const checkOutDate = new Date(checkOut).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    html += `<div class="date-info">📅 ${checkInDate} → ${checkOutDate} &nbsp;&nbsp;| 👤 ${guests} guest${guests > 1 ? 's' : ''} &nbsp;&nbsp;| 🌙 ${nights} night${nights > 1 ? 's' : ''}</div>`;
                }
                
                html += `<div class="deals-section"><h2 class="deals-title">Compare prices from our partners</h2>`;
                partners.forEach(partner => {
                    const total = partner.price * nights;
                    html += `<div class="deal-card">
                        <div class="partner-info"><div class="partner-logo">${partner.logo}</div><div><strong>${partner.name}</strong>${partner.saving > 0 ? `<span class="saving-badge">Save $${partner.saving}</span>` : ''}</div></div>
                        <div class="deal-price"><div><span class="price-amount">$${partner.price}</span><span style="font-size:14px;">/night</span></div><div style="font-size:13px;">Total: $${total}</div></div>
                        <button class="view-deal" onclick="alert('Redirect to ${partner.name} to book')">View Deal →</button>
                    </div>`;
                });
                html += `</div><div class="info-section"><h3>Amenities</h3><div class="amenities-list">${(hotel.amenities || ['Free WiFi', 'Breakfast', 'Pool', 'Spa', 'Parking']).map(a => `<span class="amenity-item">✓ ${escapeHtml(a)}</span>`).join('')}</div></div>
                    <div class="info-section"><h3>About this hotel</h3><p style="color:#6B6B6B;">Experience luxury at ${escapeHtml(hotel.name)}. Located in the heart of ${escapeHtml(hotel.location)}, this property offers exceptional service and world‑class amenities.</p></div>`;
                container.innerHTML = html;
            } catch (error) {
                container.innerHTML = `<div class="error">❌ Network error. Please try again later.</div>`;
            }
        }

        function escapeHtml(text) { const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        if (!hotelId) document.getElementById('content').innerHTML = '<div class="error">❌ No hotel ID provided</div>';
        else loadHotel();
    </script>
</body>
</html>