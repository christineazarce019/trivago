<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || getUserRole($_SESSION['user_id']) !== ROLE_ADMIN) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FAF8F5; color: #5A4A3A; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: #5A4A3A; color: white; padding: 20px; text-align: center; margin-bottom: 30px; }
        .card { background: white; border-radius: 16px; padding: 24px; margin-bottom: 24px; }
        .card h2 { margin-bottom: 20px; color: #A08B7A; }
        .hotel-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; margin-top: 20px; }
        .hotel-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .hotel-card img { width: 100%; height: 200px; object-fit: cover; }
        .hotel-card .info { padding: 16px; }
        .btn-approve { background: #10B981; color: white; padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; margin-right: 10px; }
        .btn-reject { background: #DC2626; color: white; padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; }
        .status-pending { color: #F59E0B; font-weight: 600; }
        .success { background: #D4F5F0; color: #00A699; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .error { background: #FEE2E2; color: #DC2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .tabs { display: flex; gap: 20px; margin-bottom: 20px; border-bottom: 2px solid #E0D5C8; }
        .tab { padding: 10px 20px; cursor: pointer; background: none; border: none; font-weight: 600; }
        .tab.active { color: #A08B7A; border-bottom: 2px solid #A08B7A; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <div class="header">
        <h1>👑 Admin Panel</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
        <p><a href="index.php" style="color: white;">← Back to Home</a> | <a href="logout.php" style="color: white;">Logout</a></p>
    </div>
    
    <div class="container">
        <div id="message"></div>
        
        <div class="tabs">
            <button class="tab active" onclick="showTab('pending')">⏳ Pending Approvals</button>
            <button class="tab" onclick="showTab('all')">🏨 All Hotels</button>
        </div>
        
        <div id="pending-tab" class="tab-content active">
            <div class="card">
                <h2>⏳ Hotels Awaiting Approval</h2>
                <div id="pendingHotels">Loading...</div>
            </div>
        </div>
        
        <div id="all-tab" class="tab-content">
            <div class="card">
                <h2>🏨 All Hotels in System</h2>
                <div id="allHotels">Loading...</div>
            </div>
        </div>
    </div>
    
    <script>
        const API_URL = 'http://localhost/TRIVAGO/api';
        
        function showMessage(text, isError = false) {
            const msgDiv = document.getElementById('message');
            msgDiv.innerHTML = `<div class="${isError ? 'error' : 'success'}">${text}</div>`;
            setTimeout(() => msgDiv.innerHTML = '', 3000);
        }
        
        function showTab(tab) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            if (tab === 'pending') {
                document.querySelectorAll('.tab')[0].classList.add('active');
                document.getElementById('pending-tab').classList.add('active');
                loadPendingHotels();
            } else {
                document.querySelectorAll('.tab')[1].classList.add('active');
                document.getElementById('all-tab').classList.add('active');
                loadAllHotels();
            }
        }
        
        async function loadPendingHotels() {
            try {
                const response = await fetch(`${API_URL}/hotels.php`);
                const data = await response.json();
                if (data.success && data.data.length > 0) {
                    const pending = data.data.filter(h => h.status === 'pending');
                    if (pending.length > 0) {
                        document.getElementById('pendingHotels').innerHTML = `
                            <div class="hotel-grid">
                                ${pending.map(hotel => `
                                    <div class="hotel-card">
                                        <img src="${hotel.image}" onerror="this.src='https://via.placeholder.com/350x200?text=No+Image'">
                                        <div class="info">
                                            <h3>${escapeHtml(hotel.name)}</h3>
                                            <p>📍 ${escapeHtml(hotel.location)}</p>
                                            <p>💰 $${hotel.price}/night <span style="text-decoration:line-through;">$${hotel.originalPrice}</span></p>
                                            <p>⭐ ${hotel.rating}</p>
                                            <p>👤 Owner: ${escapeHtml(hotel.owner_name || 'Unknown')}</p>
                                            <p class="status-pending">Status: ${hotel.status || 'pending'}</p>
                                            <button class="btn-approve" onclick="approveHotel('${hotel.id}', 'approve')">✅ Approve</button>
                                            <button class="btn-reject" onclick="approveHotel('${hotel.id}', 'reject')">❌ Reject</button>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        `;
                    } else {
                        document.getElementById('pendingHotels').innerHTML = '<p>No pending hotels to approve.</p>';
                    }
                } else {
                    document.getElementById('pendingHotels').innerHTML = '<p>No hotels found.</p>';
                }
            } catch (error) {
                document.getElementById('pendingHotels').innerHTML = '<p>Error loading hotels</p>';
            }
        }
        
        async function loadAllHotels() {
            try {
                const response = await fetch(`${API_URL}/hotels.php`);
                const data = await response.json();
                if (data.success && data.data.length > 0) {
                    document.getElementById('allHotels').innerHTML = `
                        <div class="hotel-grid">
                            ${data.data.map(hotel => `
                                <div class="hotel-card">
                                    <img src="${hotel.image}" onerror="this.src='https://via.placeholder.com/350x200?text=No+Image'">
                                    <div class="info">
                                        <h3>${escapeHtml(hotel.name)}</h3>
                                        <p>📍 ${escapeHtml(hotel.location)}</p>
                                        <p>💰 $${hotel.price}/night</p>
                                        <p>⭐ ${hotel.rating}</p>
                                        <p>👤 Owner: ${escapeHtml(hotel.owner_name || 'Unknown')}</p>
                                        <p>Status: <span class="${hotel.status === 'approved' ? 'status-approved' : 'status-pending'}">${hotel.status || 'pending'}</span></p>
                                        <button class="btn-reject" onclick="deleteHotel('${hotel.id}')">🗑️ Delete</button>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    `;
                } else {
                    document.getElementById('allHotels').innerHTML = '<p>No hotels found.</p>';
                }
            } catch (error) {
                document.getElementById('allHotels').innerHTML = '<p>Error loading hotels</p>';
            }
        }
        
        async function approveHotel(id, action) {
            try {
                const response = await fetch(`${API_URL}/admin/approve.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ hotel_id: id, action: action })
                });
                const data = await response.json();
                if (data.success) {
                    showMessage(data.message, false);
                    loadPendingHotels();
                    loadAllHotels();
                } else {
                    showMessage(data.message, true);
                }
            } catch (error) {
                showMessage('Error processing request', true);
            }
        }
        
        async function deleteHotel(id) {
            if (!confirm('Delete this hotel permanently?')) return;
            try {
                const response = await fetch(`${API_URL}/owner/hotels.php?id=${id}`, { method: 'DELETE' });
                const data = await response.json();
                if (data.success) {
                    showMessage(data.message, false);
                    loadPendingHotels();
                    loadAllHotels();
                } else {
                    showMessage(data.message, true);
                }
            } catch (error) {
                showMessage('Error deleting hotel', true);
            }
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        loadPendingHotels();
    </script>
</body>
</html>