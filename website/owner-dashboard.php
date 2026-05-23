<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userRole = getUserRole($_SESSION['user_id']);
if ($userRole !== ROLE_OWNER && $userRole !== ROLE_ADMIN) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Owner Dashboard - Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FAF8F5; color: #5A4A3A; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: #5A4A3A; color: white; padding: 20px; text-align: center; margin-bottom: 30px; }
        .header h1 { margin-bottom: 10px; }
        .card { background: white; border-radius: 16px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .card h2 { margin-bottom: 20px; color: #A08B7A; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #5A4A3A; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #E0D5C8; border-radius: 8px; font-family: inherit; }
        .btn { background: #A08B7A; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
        .btn:hover { background: #8B7665; }
        .delete-btn { background: #DC2626; color: white; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
        .hotel-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; margin-top: 20px; }
        .hotel-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .hotel-card img { width: 100%; height: 200px; object-fit: cover; }
        .hotel-card .info { padding: 16px; }
        .hotel-card h3 { margin-bottom: 8px; }
        .status-pending { color: #F59E0B; font-weight: 600; }
        .status-approved { color: #10B981; font-weight: 600; }
        .status-rejected { color: #DC2626; font-weight: 600; }
        .success { background: #D4F5F0; color: #00A699; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .error { background: #FEE2E2; color: #DC2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .image-preview { margin-top: 10px; max-width: 200px; }
        .image-preview img { width: 100%; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏨 Business Owner Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
        <p><a href="index.php" style="color: white;">← Back to Home</a> | <a href="logout.php" style="color: white;">Logout</a></p>
    </div>
    
    <div class="container">
        <div id="message"></div>
        
        <div class="card">
            <h2>➕ Add New Hotel</h2>
            <form id="addHotelForm" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Hotel Name *</label>
                    <input type="text" id="hotelName" required>
                </div>
                <div class="form-group">
                    <label>Location *</label>
                    <input type="text" id="hotelLocation" placeholder="City, Country" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="hotelDescription" rows="3" placeholder="Describe your hotel..."></textarea>
                </div>
                <div class="form-group">
                    <label>Current Price (USD per night) *</label>
                    <input type="number" id="hotelPrice" required>
                </div>
                <div class="form-group">
                    <label>Original Price (USD per night) *</label>
                    <input type="number" id="hotelOriginalPrice" required>
                </div>
                <div class="form-group">
                    <label>Rating (0-5)</label>
                    <input type="number" step="0.1" id="hotelRating" value="4.5">
                </div>
                <div class="form-group">
                    <label>Image URL *</label>
                    <input type="url" id="hotelImage" placeholder="https://..." required>
                    <div id="imagePreview" class="image-preview"></div>
                </div>
                <div class="form-group">
                    <label>Amenities (comma separated)</label>
                    <input type="text" id="hotelAmenities" placeholder="Free WiFi, Pool, Breakfast, Spa, Parking">
                </div>
                <button type="submit" class="btn">Submit Hotel for Approval</button>
            </form>
        </div>
        
        <div class="card">
            <h2>🏨 My Hotels</h2>
            <div id="hotelsList">Loading...</div>
        </div>
    </div>
    
    <script>
        const API_URL = 'http://localhost/TRIVAGO/api';
        
        function showMessage(text, isError = false) {
            const msgDiv = document.getElementById('message');
            msgDiv.innerHTML = `<div class="${isError ? 'error' : 'success'}">${text}</div>`;
            setTimeout(() => msgDiv.innerHTML = '', 3000);
        }
        
        // Image preview
        document.getElementById('hotelImage').addEventListener('input', function() {
            const url = this.value;
            const previewDiv = document.getElementById('imagePreview');
            if (url) {
                previewDiv.innerHTML = `<img src="${url}" onerror="this.src='https://via.placeholder.com/200x150?text=Invalid+Image+URL'">`;
            } else {
                previewDiv.innerHTML = '';
            }
        });
        
        async function loadMyHotels() {
            try {
                const response = await fetch(`${API_URL}/owner/hotels.php`);
                const data = await response.json();
                if (data.success && data.data.length > 0) {
                    document.getElementById('hotelsList').innerHTML = `
                        <div class="hotel-grid">
                            ${data.data.map(hotel => `
                                <div class="hotel-card">
                                    <img src="${hotel.image}" onerror="this.src='https://via.placeholder.com/350x200?text=No+Image'">
                                    <div class="info">
                                        <h3>${escapeHtml(hotel.name)}</h3>
                                        <p>📍 ${escapeHtml(hotel.location)}</p>
                                        <p>💰 $${hotel.price}/night <span style="text-decoration:line-through;color:#999;">$${hotel.originalPrice}</span></p>
                                        <p>⭐ ${hotel.rating} (${hotel.reviews} reviews)</p>
                                        <p>Status: <span class="status-${hotel.status || 'pending'}">${hotel.status || 'pending'}</span></p>
                                        <button class="delete-btn" onclick="deleteHotel('${hotel.id}')">Delete Hotel</button>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    `;
                } else {
                    document.getElementById('hotelsList').innerHTML = '<p>No hotels found. Add your first hotel above!</p>';
                }
            } catch (error) {
                document.getElementById('hotelsList').innerHTML = '<p>Error loading hotels</p>';
            }
        }
        
        async function deleteHotel(id) {
            if (!confirm('Are you sure you want to delete this hotel? This action cannot be undone.')) return;
            try {
                const response = await fetch(`${API_URL}/owner/hotels.php?id=${id}`, { method: 'DELETE' });
                const data = await response.json();
                if (data.success) {
                    showMessage(data.message, false);
                    loadMyHotels();
                } else {
                    showMessage(data.message, true);
                }
            } catch (error) {
                showMessage('Error deleting hotel', true);
            }
        }
        
        document.getElementById('addHotelForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const hotelData = {
                name: document.getElementById('hotelName').value,
                location: document.getElementById('hotelLocation').value,
                description: document.getElementById('hotelDescription').value,
                price: parseInt(document.getElementById('hotelPrice').value),
                originalPrice: parseInt(document.getElementById('hotelOriginalPrice').value),
                rating: parseFloat(document.getElementById('hotelRating').value),
                reviews: 0,
                image: document.getElementById('hotelImage').value,
                amenities: document.getElementById('hotelAmenities').value.split(',').map(a => a.trim()).filter(a => a)
            };
            
            // Validate
            if (!hotelData.name || !hotelData.location || !hotelData.price || !hotelData.originalPrice || !hotelData.image) {
                showMessage('Please fill in all required fields', true);
                return;
            }
            
            try {
                const response = await fetch(`${API_URL}/owner/hotels.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(hotelData)
                });
                const data = await response.json();
                if (data.success) {
                    showMessage('Hotel submitted for admin approval!', false);
                    document.getElementById('addHotelForm').reset();
                    document.getElementById('imagePreview').innerHTML = '';
                    loadMyHotels();
                } else {
                    showMessage(data.message, true);
                }
            } catch (error) {
                showMessage('Error adding hotel', true);
            }
        });
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        loadMyHotels();
    </script>
</body>
</html>