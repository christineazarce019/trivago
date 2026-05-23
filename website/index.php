<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivago – Luxury Hotel Booking</title>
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
        }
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
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .hotel-card {
            background: white;
            border-radius: 20px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.2s;
            cursor: pointer;
        }
        .hotel-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.1); }
        .hotel-card img { width: 260px; height: 240px; object-fit: cover; }
        .hotel-info { flex: 1; padding: 24px; display: flex; flex-direction: column; }
        .hotel-name { font-size: 22px; font-weight: 600; margin-bottom: 6px; }
        .hotel-location { color: #8B7E72; font-size: 14px; margin-bottom: 12px; }
        .rating { display: flex; align-items: center; gap: 6px; margin-bottom: 16px; }
        .stars { color: #FFB800; font-weight: 600; }
        .amenities { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
        .amenity { font-size: 12px; background: #F0EBE3; padding: 5px 12px; border-radius: 30px; }
        .price-section {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .original-price { text-decoration: line-through; font-size: 14px; color: #999; }
        .current-price { font-size: 28px; font-weight: 700; color: #A08B7A; }
        .btn-view { background: #A08B7A; color: white; border: none; padding: 10px 24px; border-radius: 30px; cursor: pointer; }
        .footer {
            background: #5A4A3A;
            color: white;
            padding: 40px 0;
            text-align: center;
        }
        .autocomplete-items {
            position: absolute;
            border: 1px solid #E0D5C8;
            border-radius: 16px;
            background: white;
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
        .loading { text-align: center; padding: 60px; background: white; border-radius: 24px; grid-column: 1 / -1; }
        .dashboard-link { background: #A08B7A; color: white; padding: 8px 16px; border-radius: 30px; text-decoration: none; margin-left: 10px; }
        @media (max-width: 1024px) {
            .destinations-grid { grid-template-columns: repeat(2,1fr); }
            .search-grid { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 768px) {
            .nav { display: none; }
            .destinations-grid { grid-template-columns: 1fr; }
            .hotel-card { flex-direction: column; }
            .hotel-card img { width: 100%; height: 200px; }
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
                        <span style="font-weight:500;">👤 <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                        <?php if ($_SESSION['user_role'] === 'owner'): ?>
                            <a href="owner-dashboard.php" class="dashboard-link">🏨 My Hotels</a>
                        <?php elseif ($_SESSION['user_role'] === 'admin'): ?>
                            <a href="admin.php" class="dashboard-link">👑 Admin Panel</a>
                        <?php endif; ?>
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
                <form action="search.php" method="GET">
                    <div class="search-grid">
                        <div class="search-field">
                            <label>Destination</label>
                            <input type="text" name="destination" id="destinationInput" placeholder="Where to?" autocomplete="off">
                            <div id="autocomplete-list" class="autocomplete-items"></div>
                        </div>
                        <div class="search-field">
                            <label>Check‑in</label>
                            <input type="date" name="check_in">
                        </div>
                        <div class="search-field">
                            <label>Check‑out</label>
                            <input type="date" name="check_out">
                        </div>
                        <div class="search-field">
                            <label>Guests</label>
                            <select name="guests">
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
                <a href="#" class="view-all">View All →</a>
            </div>
            <div id="destinations-grid" class="destinations-grid">
                <div class="loading">Loading destinations...</div>
            </div>
        </div>
    </div>

    <div class="section" style="background:#F0EBE3;">
        <div class="container">
            <div class="section-header">
                <div><h2 class="section-title">Featured Hotels</h2><p style="color:#8B7E72;">Hand‑picked luxury accommodations</p></div>
            </div>
            <div id="hotels-grid" class="hotels-grid">
                <div class="loading">Loading featured hotels...</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">© 2026 Trivago. All rights reserved.</div>
    </div>

    <script>
        const API_URL = 'http://localhost/TRIVAGO/api';
        const destinationsList = ["Maldives", "Santorini", "Bali", "Dubai", "Paris", "New York", "Tokyo", "Phuket", "Barcelona", "Rome", "London", "Singapore", "Sydney", "Cape Town", "Bangkok", "Istanbul", "Los Angeles", "Miami", "Amsterdam", "Vienna"];

        async function loadDestinations() {
            try {
                const response = await fetch(`${API_URL}/destinations.php`);
                const data = await response.json();
                if (data.success && data.data && data.data.length > 0) {
                    document.getElementById('destinations-grid').innerHTML = data.data.map(dest => `
                        <div class="dest-card" onclick="window.location.href='search.php?destination=${encodeURIComponent(dest.name)}'">
                            <img src="${dest.image}" alt="${dest.name}">
                            <div class="dest-info"><h3>${escapeHtml(dest.name)}</h3><p>${dest.properties} properties</p></div>
                        </div>
                    `).join('');
                } else {
                    document.getElementById('destinations-grid').innerHTML = '<p class="loading">No destinations found.</p>';
                }
            } catch (error) {
                document.getElementById('destinations-grid').innerHTML = '<p class="loading">Error loading destinations</p>';
            }
        }

        async function loadFeaturedHotels() {
            try {
                const response = await fetch(`${API_URL}/featured.php?limit=4`);
                const data = await response.json();
                if (data.success && data.data && data.data.length > 0) {
                    document.getElementById('hotels-grid').innerHTML = data.data.map(hotel => `
                        <div class="hotel-card" onclick="location.href='hotel.php?id=${hotel.id}'">
                            <img src="${hotel.image}" alt="${hotel.name}" onerror="this.src='https://via.placeholder.com/260x240?text=Hotel'">
                            <div class="hotel-info">
                                <h3 class="hotel-name">${escapeHtml(hotel.name)}</h3>
                                <p class="hotel-location">📍 ${escapeHtml(hotel.location)} • ${hotel.reviews} reviews</p>
                                <div class="rating"><span class="stars">★★★★★</span> ${hotel.rating}</div>
                                <div class="amenities">
                                    ${(hotel.amenities || []).slice(0,3).map(a => `<span class="amenity">${escapeHtml(a)}</span>`).join('')}
                                </div>
                                <div class="price-section">
                                    <div>
                                        <span class="original-price">$${hotel.originalPrice}</span>
                                        <span class="current-price"> $${hotel.price}</span>
                                        <span style="font-size:14px;">/night</span>
                                    </div>
                                    <button class="btn-view">View Details</button>
                                </div>
                            </div>
                        </div>
                    `).join('');
                } else {
                    document.getElementById('hotels-grid').innerHTML = '<p class="loading">No hotels available. Business owners can add hotels for approval.</p>';
                }
            } catch (error) {
                document.getElementById('hotels-grid').innerHTML = '<p class="loading">Error loading hotels</p>';
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        const input = document.getElementById('destinationInput');
        const autocompleteList = document.getElementById('autocomplete-list');
        if (input) {
            input.addEventListener('input', function() {
                const value = this.value.toLowerCase();
                autocompleteList.innerHTML = '';
                if (!value) return;
                const matches = destinationsList.filter(dest => dest.toLowerCase().startsWith(value));
                matches.forEach(match => {
                    const div = document.createElement('div');
                    div.textContent = match;
                    div.addEventListener('click', () => { input.value = match; autocompleteList.innerHTML = ''; });
                    autocompleteList.appendChild(div);
                });
            });
            document.addEventListener('click', (e) => { if (e.target !== input) autocompleteList.innerHTML = ''; });
        }

        loadDestinations();
        loadFeaturedHotels();
    </script>
</body>
</html>