<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Luxestay</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FAF8F5; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .container { max-width: 500px; width: 100%; }
        .logo { text-align: center; margin-bottom: 40px; }
        .logo-icon { width: 50px; height: 50px; background: #A08B7A; border-radius: 15px; display: inline-flex; align-items: center; justify-content: center; color: white; font-size: 24px; }
        .logo-text { font-size: 28px; font-weight: 600; color: #5A4A3A; margin-left: 10px; }
        .card { background: white; border-radius: 28px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .tabs { display: flex; gap: 48px; justify-content: center; margin-bottom: 30px; border-bottom: 2px solid #F0EBE3; }
        .tab { padding: 12px 0; cursor: pointer; font-weight: 600; font-size: 18px; background: none; border: none; color: #8B7E72; }
        .tab.active { color: #A08B7A; border-bottom: 2px solid #A08B7A; margin-bottom: -2px; }
        .form-panel { display: none; }
        .form-panel.active { display: block; }
        .form-group { margin-bottom: 24px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #5A4A3A; }
        input, select { width: 100%; padding: 14px 16px; border: 1px solid #E0D5C8; border-radius: 16px; font-size: 15px; background: #FAF8F5; }
        input:focus { outline: none; border-color: #A08B7A; background: white; }
        .btn { width: 100%; padding: 14px; background: #A08B7A; color: white; border: none; border-radius: 40px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #8B7665; }
        .error { background: #FEE2E2; color: #DC2626; padding: 12px; border-radius: 16px; margin-bottom: 20px; font-size: 14px; }
        .success { background: #D4F5F0; color: #00A699; padding: 12px; border-radius: 16px; margin-bottom: 20px; font-size: 14px; }
        .back-link { text-align: center; margin-top: 24px; }
        .back-link a { color: #A08B7A; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"><span class="logo-icon">L</span><span class="logo-text">Luxestay</span></div>
        <div class="card">
            <div id="messageContainer"></div>
            <div class="tabs">
                <button class="tab active" onclick="showPanel('signin')">Sign In</button>
                <button class="tab" onclick="showPanel('signup')">Create account</button>
            </div>
            <div id="signin-panel" class="form-panel active">
                <form id="signinForm">
                    <div class="form-group"><label>Email</label><input type="email" id="signinEmail" required></div>
                    <div class="form-group"><label>Password</label><input type="password" id="signinPassword" required></div>
                    <button type="submit" class="btn">Sign In</button>
                </form>
            </div>
            <div id="signup-panel" class="form-panel">
                <form id="signupForm">
                    <div class="form-group"><label>First name</label><input type="text" id="firstName" required></div>
                    <div class="form-group"><label>Last name</label><input type="text" id="lastName" required></div>
                    <div class="form-group"><label>Email</label><input type="email" id="regEmail" required></div>
                    <div class="form-group"><label>Password</label><input type="password" id="regPassword" required></div>
                    <div class="form-group"><label>I want to</label>
                        <select id="role">
                            <option value="user">Book hotels as a traveler</option>
                            <option value="owner">List my hotels as a business owner</option>
                        </select>
                    </div>
                    <button type="submit" class="btn">Create account</button>
                </form>
            </div>
        </div>
        <div class="back-link"><a href="index.php">← Back to home</a></div>
    </div>
    <script>
        const API_URL = 'http://localhost/TRIVAGO/api';
        
        function showMessage(message, isError = true) {
            const container = document.getElementById('messageContainer');
            container.innerHTML = `<div class="${isError ? 'error' : 'success'}">${message}</div>`;
            setTimeout(() => container.innerHTML = '', 5000);
        }
        
        function showPanel(panel) {
            document.getElementById('signin-panel').classList.remove('active');
            document.getElementById('signup-panel').classList.remove('active');
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            if (panel === 'signin') {
                document.getElementById('signin-panel').classList.add('active');
                document.querySelectorAll('.tab')[0].classList.add('active');
            } else {
                document.getElementById('signup-panel').classList.add('active');
                document.querySelectorAll('.tab')[1].classList.add('active');
            }
        }
        
        document.getElementById('signinForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            try {
                const response = await fetch(`${API_URL}/auth.php?action=signin`, {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: document.getElementById('signinEmail').value, password: document.getElementById('signinPassword').value })
                });
                const data = await response.json();
                if (data.success) {
                    showMessage('Login successful! Redirecting...', false);
                    if (data.data.role === 'admin') setTimeout(() => window.location.href = 'admin.php', 1000);
                    else if (data.data.role === 'owner') setTimeout(() => window.location.href = 'owner-dashboard.php', 1000);
                    else setTimeout(() => window.location.href = 'index.php', 1000);
                } else showMessage(data.message);
            } catch (error) { showMessage('Network error. Please try again.'); }
        });
        
        document.getElementById('signupForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            try {
                const response = await fetch(`${API_URL}/auth.php?action=signup`, {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        first_name: document.getElementById('firstName').value, 
                        last_name: document.getElementById('lastName').value, 
                        email: document.getElementById('regEmail').value, 
                        password: document.getElementById('regPassword').value,
                        role: document.getElementById('role').value
                    })
                });
                const data = await response.json();
                if (data.success) {
                    showMessage('Account created! Please sign in.', false);
                    // Clear form and switch to sign in panel
                    document.getElementById('regEmail').value = '';
                    document.getElementById('regPassword').value = '';
                    document.getElementById('firstName').value = '';
                    document.getElementById('lastName').value = '';
                    showPanel('signin');
                } else showMessage(data.message);
            } catch (error) { showMessage('Network error. Please try again.'); }
        });
    </script>
</body>
</html>