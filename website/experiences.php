<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experiences – Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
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
        .nav a:hover { color: #A08B7A; }
        .header-actions { display: flex; gap: 20px; align-items: center; }
        .signin-btn {
            background: #A08B7A;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
        .footer {
            background: #5A4A3A;
            color: white;
            padding: 40px 0;
            text-align: center;
            margin-top: 60px;
        }
        .loading { text-align: center; padding: 60px; background: white; border-radius: 24px; grid-column: 1 / -1; }
        .experiences-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 30px; }
        .exp-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .exp-card:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1); }
        .exp-card img { width: 100%; height: 220px; object-fit: cover; }
        .exp-info { padding: 20px; }
        .exp-title { font-size: 18px; font-weight: 600; margin-bottom: 8px; }
        .exp-location { font-size: 13px; color: #8B7E72; margin-bottom: 12px; }
        .exp-description { font-size: 14px; color: #6B6B6B; margin-bottom: 16px; line-height: 1.5; }
        .exp-meta { display: flex; gap: 16px; font-size: 12px; color: #8B7E72; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #F0EBE3; }
        .exp-price { font-size: 24px; font-weight: 700; color: #A08B7A; }
        @media (max-width: 1024px) { .experiences-grid { grid-template-columns: repeat(2,1fr); } }
        @media (max-width: 768px) { .nav { display: none; } .experiences-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo"><div class="logo-icon">L</div><span class="logo-text">Luxestay</span></a>
                <div class="nav"><a href="index.php">Stays</a><a href="experiences.php">Experiences</a><a href="#">Destinations</a><a href="deals.php">Deals</a></div>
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

    <div class="container" style="padding: 40px 32px;">
        <h1 style="font-size: 48px; font-weight: 400; margin-bottom: 16px;">Unforgettable Experiences</h1>
        <p style="color: #8B7E72; margin-bottom: 30px;">Curated activities and adventures for discerning travelers</p>
        
        <div id="experiences-grid" class="experiences-grid"><div class="loading">Loading experiences...</div></div>
    </div>

    <div class="footer"><div class="container">© 2026 Luxestay. All rights reserved.</div></div>

    <script>
        const API_URL = 'http://localhost/api';
        async function loadExperiences() {
            try {
                const response = await fetch(`${API_URL}/experiences.php`);
                const data = await response.json();
                if (data.success && data.data.experiences.length > 0) {
                    document.getElementById('experiences-grid').innerHTML = data.data.experiences.map(exp => `
                        <div class="exp-card">
                            <img src="${exp.image}" alt="${exp.title}" onerror="this.src='https://via.placeholder.com/600x400?text=Experience'">
                            <div class="exp-info">
                                <h3 class="exp-title">${escapeHtml(exp.title)}</h3>
                                <div class="exp-location">📍 ${escapeHtml(exp.location)}</div>
                                <p class="exp-description">${escapeHtml(exp.description)}</p>
                                <div class="exp-meta"><span>🕒 ${exp.duration}</span><span>👥 ${exp.groupSize}</span><span>★ ${exp.rating}</span></div>
                                <div><span class="exp-price">$${exp.price}</span> <span style="font-size:14px;">per person</span></div>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (error) { console.error(error); }
        }
        function escapeHtml(text) { const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        loadExperiences();
    </script>
</body>
</html>