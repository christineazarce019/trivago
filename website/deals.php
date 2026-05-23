<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusive Deals – Luxestay</title>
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
        .nav a { text-decoration: none; color: #5A4A3A; font-weight: 500; }
        .nav a:hover, .nav a.active { color: #A08B7A; }
        .header-actions { display: flex; gap: 20px; align-items: center; }
        .signin-btn {
            background: #A08B7A;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
        .deals-hero {
            background: linear-gradient(135deg, #FFE5B4 0%, #FFD700 100%);
            border-radius: 32px;
            padding: 48px;
            margin: 40px 0;
            text-align: center;
        }
        .deals-hero h1 { font-family: 'Playfair Display', serif; font-size: 48px; font-weight: 600; margin-bottom: 16px; color: #5A4A3A; }
        .deals-hero p { font-size: 18px; color: #7A6A5A; }
        .deals-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin: 48px 0; }
        .deal-card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .deal-card:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1); }
        .deal-icon { font-size: 48px; margin-bottom: 16px; }
        .deal-discount { font-size: 32px; font-weight: 700; color: #A08B7A; margin-bottom: 8px; }
        .deal-title { font-size: 22px; font-weight: 600; margin-bottom: 12px; }
        .deal-description { color: #8B7E72; margin-bottom: 20px; line-height: 1.5; }
        .deal-valid { font-size: 12px; color: #999; border-top: 1px solid #F0EBE3; padding-top: 16px; margin-top: 8px; }
        .hotel-deals-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin: 48px 0; }
        .hotel-deal-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .hotel-deal-card:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1); }
        .hotel-deal-card img { width: 100%; height: 220px; object-fit: cover; }
        .hotel-deal-info { padding: 20px; }
        .hotel-deal-name { font-size: 18px; font-weight: 600; margin-bottom: 4px; }
        .hotel-deal-location { font-size: 13px; color: #8B7E72; margin-bottom: 12px; }
        .price-section { margin: 12px 0; }
        .original-price { text-decoration: line-through; font-size: 14px; color: #999; margin-right: 8px; }
        .sale-price { font-size: 24px; font-weight: 700; color: #A08B7A; }
        .discount-badge { display: inline-block; background: #00A699; color: white; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 600; margin-top: 8px; }
        .btn-view { background: #A08B7A; color: white; border: none; padding: 10px 20px; border-radius: 30px; font-weight: 500; cursor: pointer; width: 100%; margin-top: 16px; }
        .footer { background: #5A4A3A; color: white; padding: 40px 0; text-align: center; margin-top: 60px; }
        .loading { text-align: center; padding: 60px; background: white; border-radius: 24px; }
        @media (max-width: 1024px) { .deals-grid, .hotel-deals-grid { grid-template-columns: repeat(2,1fr); } }
        @media (max-width: 768px) { .nav { display: none; } .deals-grid, .hotel-deals-grid { grid-template-columns: 1fr; } .deals-hero { padding: 32px; } .deals-hero h1 { font-size: 36px; } }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo"><div class="logo-icon">L</div><span class="logo-text">Luxestay</span></a>
                <div class="nav"><a href="index.php">Stays</a><a href="experiences.php">Experiences</a><a href="#">Destinations</a><a href="deals.php" class="active">Deals</a></div>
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
        <div class="deals-hero"><h1>🔥 Exclusive Hotel Deals</h1><p>Limited time offers – save up to 35% on luxury stays worldwide</p></div>
        <div id="promotions-grid" class="deals-grid"><div class="loading">Loading deals...</div></div>
        <h2 style="font-size: 28px; font-weight: 500; margin: 40px 0 20px;">🏨 Hotels with active deals</h2>
        <div id="hotel-deals-grid" class="hotel-deals-grid"><div class="loading">Loading hotel deals...</div></div>
    </div>

    <div class="footer"><div class="container">© 2026 Luxestay. All rights reserved.</div></div>

    <script>
        const API_URL = 'http://localhost/api';
        async function loadDeals() {
            try {
                const response = await fetch(`${API_URL}/deals.php`);
                const data = await response.json();
                if (data.success) {
                    if (data.data.promotions && data.data.promotions.length > 0) {
                        document.getElementById('promotions-grid').innerHTML = data.data.promotions.map(deal => `
                            <div class="deal-card">
                                <div class="deal-icon">${deal.icon === 'Clock' ? '🕒' : deal.icon === 'TrendingDown' ? '📉' : '%'}</div>
                                <div class="deal-discount">${deal.discount}</div>
                                <div class="deal-title">${deal.title}</div>
                                <div class="deal-description">${deal.description}</div>
                                <div class="deal-valid">Valid until: ${deal.validUntil}</div>
                            </div>
                        `).join('');
                    }
                    if (data.data.hotelDeals && data.data.hotelDeals.length > 0) {
                        document.getElementById('hotel-deals-grid').innerHTML = data.data.hotelDeals.map(hotel => `
                            <div class="hotel-deal-card" onclick="location.href='hotel.php?id=${hotel.id}'">
                                <img src="${hotel.image}" alt="${hotel.name}" onerror="this.src='https://via.placeholder.com/600x400?text=Hotel'">
                                <div class="hotel-deal-info">
                                    <div class="hotel-deal-name">${escapeHtml(hotel.name)}</div>
                                    <div class="hotel-deal-location">📍 ${escapeHtml(hotel.location)}</div>
                                    <div class="price-section"><span class="original-price">$${hotel.originalPrice}</span><span class="sale-price">$${hotel.price}</span><span style="font-size:14px;">/night</span></div>
                                    <div class="discount-badge">Save ${hotel.discountPercent}%</div>
                                    <button class="btn-view">View Deal →</button>
                                </div>
                            </div>
                        `).join('');
                    }
                }
            } catch (error) { console.error(error); }
        }
        function escapeHtml(text) { const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        loadDeals();
    </script>
</body>
</html>