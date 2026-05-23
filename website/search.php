<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results – Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FAF8F5; color: #5A4A3A; }
        .container { max-width: 1400px; margin: 0 auto; padding: 0 32px; }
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
        .mini-search {
            background: white;
            border-radius: 60px;
            padding: 12px;
            margin: 30px 0 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-end;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .mini-search-field { flex: 1; min-width: 140px; position: relative; }
        .mini-search-field label { font-size: 11px; font-weight: 600; color: #8B7E72; margin-bottom: 4px; display: block; }
        .mini-search-field input, .mini-search-field select { width: 100%; padding: 12px 16px; border: 1px solid #E0D5C8; border-radius: 40px; background: white; }
        .mini-search-btn { background: #A08B7A; color: white; border: none; padding: 12px 28px; border-radius: 40px; font-weight: 600; cursor: pointer; }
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
        .results-layout { display: flex; gap: 30px; margin-top: 20px; }
        .filters-sidebar { width: 280px; flex-shrink: 0; }
        .filter-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 24px;
            position: sticky;
            top: 100px;
        }
        .filter-title { font-weight: 600; margin-bottom: 16px; font-size: 18px; border-bottom: 1px solid #E0D5C8; padding-bottom: 8px; }
        .filter-group { margin-bottom: 20px; }
        .filter-group label { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; cursor: pointer; font-size: 14px; }
        .price-range { display: flex; gap: 12px; align-items: center; }
        .price-range input { width: 100px; padding: 8px; border: 1px solid #E0D5C8; border-radius: 12px; }
        .apply-filters { background: #A08B7A; color: white; border: none; padding: 10px; width: 100%; border-radius: 40px; cursor: pointer; margin-top: 12px; }
        .deals-widget {
            background: white;
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .deals-widget h3 { font-size: 18px; font-weight: 600; margin-bottom: 16px; border-bottom: 1px solid #E0D5C8; padding-bottom: 8px; }
        .widget-deal { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #F0EBE3; }
        .widget-deal:last-child { border-bottom: none; }
        .widget-deal-icon { font-size: 28px; width: 48px; text-align: center; }
        .widget-deal-info { flex: 1; }
        .widget-deal-title { font-weight: 600; margin-bottom: 4px; }
        .widget-deal-desc { font-size: 12px; color: #8B7E72; }
        .widget-deal-link { color: #A08B7A; text-decoration: none; font-size: 13px; font-weight: 500; }
        .results-area { flex: 1; }
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            background: white;
            padding: 16px 24px;
            border-radius: 60px;
        }
        .sort-select { padding: 8px 16px; border: 1px solid #E0D5C8; border-radius: 40px; background: white; }
        .hotels-grid { display: flex; flex-direction: column; gap: 24px; }
        .hotel-card {
            background: white;
            border-radius: 24px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.2s;
            cursor: pointer;
            position: relative;
        }
        .hotel-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.1); }
        .hotel-card img { width: 260px; height: 240px; object-fit: cover; }
        .discount-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #00A699;
            color: white;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            z-index: 2;
        }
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
        .no-results { text-align: center; padding: 60px; background: white; border-radius: 24px; }
        .loading { text-align: center; padding: 60px; background: white; border-radius: 24px; }
        .footer { background: #5A4A3A; color: white; padding: 40px 0; text-align: center; margin-top: 60px; }
        @media (max-width: 1024px) { .results-layout { flex-direction: column; } .filters-sidebar { width: 100%; } .filter-card { position: static; } }
        @media (max-width: 768px) { .hotel-card { flex-direction: column; } .hotel-card img { width: 100%; height: 200px; } .mini-search { flex-direction: column; border-radius: 24px; } }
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
        <div id="searchContainer"></div>
        <div id="resultsContainer"></div>
    </div>

    <div class="footer"><div class="container">© 2026 Luxestay. All rights reserved.</div></div>

    <script>
        const API_URL = 'http://localhost/TRIVAGO/api';
        const destinationsList = ["Maldives", "Santorini", "Bali", "Dubai", "Paris", "New York", "Tokyo", "Phuket", "Barcelona", "Rome", "London", "Singapore", "Sydney", "Cape Town", "Bangkok", "Istanbul", "Los Angeles", "Miami", "Amsterdam", "Vienna"];

        const urlParams = new URLSearchParams(window.location.search);
        const destination = urlParams.get('destination') || '';
        const checkIn = urlParams.get('check_in') || '';
        const checkOut = urlParams.get('check_out') || '';
        const guests = urlParams.get('guests') || 2;
        let currentSort = urlParams.get('sort') || 'recommended';
        let currentHotels = [];
        let currentFilters = { minPrice: 0, maxPrice: 10000, rating: 0, dealsOnly: false, amenities: [] };

        async function loadHotels() {
            try {
                let url = `${API_URL}/hotels.php?destination=${encodeURIComponent(destination)}`;
                const response = await fetch(url);
                const data = await response.json();
                if (data.success) {
                    currentHotels = data.data;
                    applyFiltersAndSort();
                    renderFilters();
                } else {
                    document.getElementById('resultsContainer').innerHTML = '<div class="no-results"><h3>No hotels found</h3><p>Try adjusting your search.</p></div>';
                }
            } catch (error) {
                document.getElementById('resultsContainer').innerHTML = '<div class="no-results"><h3>Error loading hotels</h3><p>Please try again later.</p></div>';
            }
        }

        async function loadDeals() {
            try {
                const response = await fetch(`${API_URL}/deals.php`);
                const data = await response.json();
                if (data.success && data.data.promotions && data.data.promotions.length > 0) {
                    const dealsHtml = data.data.promotions.map(deal => `
                        <div class="widget-deal">
                            <div class="widget-deal-icon">${deal.icon === 'Clock' ? '🕒' : deal.icon === 'TrendingDown' ? '📉' : '%'}</div>
                            <div class="widget-deal-info">
                                <div class="widget-deal-title">${escapeHtml(deal.title)}</div>
                                <div class="widget-deal-desc">${escapeHtml(deal.description)}</div>
                            </div>
                            <a href="#" class="widget-deal-link">View →</a>
                        </div>
                    `).join('');
                    document.getElementById('dealsWidget').innerHTML = `<h3>✨ Exclusive deals</h3>${dealsHtml}`;
                }
            } catch (error) { console.error('Error loading deals:', error); }
        }

        function renderFilters() {
            const filtersHtml = `
                <form id="filterForm">
                    <input type="hidden" name="destination" value="${escapeHtml(destination)}">
                    <input type="hidden" name="check_in" value="${checkIn}">
                    <input type="hidden" name="check_out" value="${checkOut}">
                    <input type="hidden" name="guests" value="${guests}">
                    
                    <div class="filter-card">
                        <h3 class="filter-title">Price per night</h3>
                        <div class="price-range">
                            <input type="number" id="minPrice" placeholder="Min" value="">
                            <span>–</span>
                            <input type="number" id="maxPrice" placeholder="Max" value="">
                        </div>

                        <h3 class="filter-title" style="margin-top:20px;">Star rating</h3>
                        <label><input type="radio" name="rating" value="5"> ★★★★★</label>
                        <label><input type="radio" name="rating" value="4"> ★★★★⁺</label>
                        <label><input type="radio" name="rating" value="0" checked> Any</label>

                        <h3 class="filter-title" style="margin-top:20px;">Amenities</h3>
                        <label><input type="checkbox" value="Free WiFi"> Free WiFi</label>
                        <label><input type="checkbox" value="Pool"> Pool</label>
                        <label><input type="checkbox" value="Breakfast"> Breakfast</label>
                        <label><input type="checkbox" value="Spa"> Spa</label>

                        <label style="margin-top: 12px;">
                            <input type="checkbox" id="dealsOnly"> 🔥 Special offers only
                        </label>

                        <button type="button" class="apply-filters" onclick="applyFilters()">Apply filters</button>
                    </div>
                </form>
            `;
            document.getElementById('filtersSidebar').innerHTML = filtersHtml;
        }

        function applyFilters() {
            currentFilters.minPrice = parseInt(document.getElementById('minPrice')?.value) || 0;
            currentFilters.maxPrice = parseInt(document.getElementById('maxPrice')?.value) || 10000;
            const ratingRadio = document.querySelector('input[name="rating"]:checked');
            currentFilters.rating = ratingRadio ? parseInt(ratingRadio.value) : 0;
            currentFilters.dealsOnly = document.getElementById('dealsOnly')?.checked || false;
            currentFilters.amenities = Array.from(document.querySelectorAll('#filterForm input[type="checkbox"]:checked'))
                .filter(cb => cb.value !== 'dealsOnly' && cb.id !== 'dealsOnly')
                .map(cb => cb.value);
            applyFiltersAndSort();
        }

        function applyFiltersAndSort() {
            let filtered = [...currentHotels];
            filtered = filtered.filter(h => h.price >= currentFilters.minPrice && h.price <= currentFilters.maxPrice);
            if (currentFilters.rating > 0) filtered = filtered.filter(h => h.rating >= currentFilters.rating);
            if (currentFilters.dealsOnly) filtered = filtered.filter(h => h.discount > 0);
            if (currentFilters.amenities.length > 0) {
                filtered = filtered.filter(h => {
                    const hotelAmenities = (h.amenities || []).map(a => a.toLowerCase());
                    return currentFilters.amenities.every(a => hotelAmenities.includes(a.toLowerCase()));
                });
            }
            
            if (currentSort === 'price_low') filtered.sort((a,b) => a.price - b.price);
            else if (currentSort === 'price_high') filtered.sort((a,b) => b.price - a.price);
            else if (currentSort === 'rating') filtered.sort((a,b) => b.rating - a.rating);
            
            document.getElementById('resultsCount').innerHTML = `${filtered.length} hotel${filtered.length !== 1 ? 's' : ''} found`;
            
            if (filtered.length === 0) {
                document.getElementById('hotelsGrid').innerHTML = '<div class="no-results"><h3>No hotels found</h3><p>Try adjusting your filters.</p></div>';
                return;
            }
            
            document.getElementById('hotelsGrid').innerHTML = filtered.map(hotel => `
                <div class="hotel-card" onclick="location.href='hotel.php?id=${hotel.id}&check_in=${checkIn}&check_out=${checkOut}&guests=${guests}'">
                    ${hotel.discount > 0 ? `<div class="discount-badge">-${hotel.discount}%</div>` : ''}
                    <img src="${hotel.image}" onerror="this.src='https://via.placeholder.com/260x240?text=Hotel'" alt="${hotel.name}">
                    <div class="hotel-info">
                        <h3 class="hotel-name">${escapeHtml(hotel.name)}</h3>
                        <p class="hotel-location">📍 ${escapeHtml(hotel.location)} • ${hotel.reviews} reviews</p>
                        <div class="rating"><span class="stars">★★★★★</span> ${hotel.rating}</div>
                        <div class="amenities">${(hotel.amenities || []).slice(0,3).map(a => `<span class="amenity">${escapeHtml(a)}</span>`).join('')}</div>
                        <div class="price-section">
                            <div><span class="original-price">$${hotel.originalPrice}</span><span class="current-price"> $${hotel.price}</span><span style="font-size:14px;">/night</span></div>
                            <button class="btn-view">View Deal →</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function applySort() {
            currentSort = document.getElementById('sortSelect').value;
            applyFiltersAndSort();
        }

        function escapeHtml(text) { const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }

        document.getElementById('searchContainer').innerHTML = `
            <form action="search.php" method="GET" class="mini-search">
                <div class="mini-search-field">
                    <label>Destination</label>
                    <input type="text" name="destination" id="destSearch" value="${escapeHtml(destination)}" placeholder="City or hotel" autocomplete="off">
                    <div id="autocomplete-list" class="autocomplete-items"></div>
                </div>
                <div class="mini-search-field"><label>Check-in</label><input type="date" name="check_in" value="${checkIn}"></div>
                <div class="mini-search-field"><label>Check-out</label><input type="date" name="check_out" value="${checkOut}"></div>
                <div class="mini-search-field">
                    <label>Guests</label>
                    <select name="guests">
                        ${[1,2,3,4,5,6,7,8,9,10].map(g => `<option value="${g}" ${guests == g ? 'selected' : ''}>${g} guest${g>1?'s':''}</option>`).join('')}
                    </select>
                </div>
                <button type="submit" class="mini-search-btn">Search</button>
            </form>
        `;

        document.getElementById('resultsContainer').innerHTML = `
            <div class="results-layout">
                <aside class="filters-sidebar" id="filtersSidebar"></aside>
                <div class="results-area">
                    <div class="results-header">
                        <div id="resultsCount">Loading...</div>
                        <div><select id="sortSelect" class="sort-select" onchange="applySort()">
                            <option value="recommended" ${currentSort === 'recommended' ? 'selected' : ''}>Recommended</option>
                            <option value="price_low" ${currentSort === 'price_low' ? 'selected' : ''}>Price: Low to High</option>
                            <option value="price_high" ${currentSort === 'price_high' ? 'selected' : ''}>Price: High to Low</option>
                            <option value="rating" ${currentSort === 'rating' ? 'selected' : ''}>Rating</option>
                        </select></div>
                    </div>
                    <div id="hotelsGrid" class="hotels-grid"><div class="loading">Loading hotels...</div></div>
                </div>
            </div>
        `;

        const input = document.getElementById('destSearch');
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

        loadHotels();
    </script>
</body>
</html>