<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Trivago</title>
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
        .btn:disabled { opacity: 0.6; cursor: not-allowed; }
        .error { background: #FEE2E2; color: #DC2626; padding: 12px; border-radius: 16px; margin-bottom: 20px; font-size: 14px; }
        .success { background: #D4F5F0; color: #00A699; padding: 12px; border-radius: 16px; margin-bottom: 20px; font-size: 14px; }
        .back-link { text-align: center; margin-top: 24px; }
        .back-link a { color: #A08B7A; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo"><span class="logo-icon">T</span><span class="logo-text">Trivago</span></div>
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
                            <option value="traveller">✈️ Book hotels as a traveler</option>
                            <option value="owner">🏨 List my hotels as a business owner</option>
                            <option value="admin">👑 Administrator (Manage platform)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn">Create account</button>
                </form>
            </div>
        </div>
        <div class="back-link"><a href="index.php">← Back to home</a></div>
    </div>

    <!-- Firebase SDKs -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>
    
    <script>
        // Firebase Configuration
        const firebaseConfig = {
            apiKey: "AIzaSyAOrynwjsSc5wV9wffOAQwDTJ_jqlfg-fY",
            authDomain: "trivago-hotel-booking.firebaseapp.com",
            databaseURL: "https://trivago-hotel-booking-default-rtdb.firebaseio.com",
            projectId: "trivago-hotel-booking",
            storageBucket: "trivago-hotel-booking.firebasestorage.app",
            messagingSenderId: "583688036856",
            appId: "1:583688036856:web:a354e7704d7a0804e9360d"
        };
        
        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
        const auth = firebase.auth();
        const db = firebase.firestore();
        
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
        
        // SIGN IN - Redirects based on role (admin, owner, traveller)
        document.getElementById('signinForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('signinEmail').value;
            const password = document.getElementById('signinPassword').value;
            const submitBtn = e.target.querySelector('button');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Signing in...';
            
            try {
                const userCredential = await auth.signInWithEmailAndPassword(email, password);
                const user = userCredential.user;
                
                // Get user data from Firestore
                const userDoc = await db.collection('users').doc(user.uid).get();
                
                if (userDoc.exists) {
                    const userData = userDoc.data();
                    const role = userData.role; // 'admin', 'owner', or 'traveller'
                    const name = `${userData.first_name} ${userData.last_name}`;
                    
                    // Set PHP session
                    await fetch(`${API_URL}/set-session.php`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            user_id: user.uid,
                            email: email,
                            name: name,
                            role: role
                        })
                    });
                    
                    showMessage('Login successful! Redirecting...', false);
                    
                    // Redirect based on role
                    setTimeout(() => {
                        if (role === 'admin') {
                            window.location.href = 'admin.php';
                        } else if (role === 'owner') {
                            window.location.href = 'owner-dashboard.php';
                        } else {
                            window.location.href = 'index.php';
                        }
                    }, 1000);
                } else {
                    showMessage('User data not found. Please contact support.');
                }
                
            } catch (error) {
                console.error(error);
                if (error.code === 'auth/user-not-found') {
                    showMessage('No account found with this email');
                } else if (error.code === 'auth/wrong-password') {
                    showMessage('Incorrect password');
                } else {
                    showMessage(error.message || 'Login failed');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Sign In';
            }
        });
        
        // SIGN UP - Creates user with role (admin, owner, or traveller)
        document.getElementById('signupForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('regEmail').value;
            const password = document.getElementById('regPassword').value;
            const role = document.getElementById('role').value;
            const submitBtn = e.target.querySelector('button');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Creating account...';
            
            try {
                // 1. Create user in Firebase Auth
                const userCredential = await auth.createUserWithEmailAndPassword(email, password);
                const user = userCredential.user;
                
                console.log('User created:', user.uid);
                
                // 2. Save user data to Firestore with role
                const userData = {
                    first_name: firstName,
                    last_name: lastName,
                    email: email,
                    role: role, // 'admin', 'owner', or 'traveller'
                    created_at: new Date().toISOString(),
                    status: 'active'
                };
                
                await db.collection('users').doc(user.uid).set(userData);
                console.log('User data saved to Firestore');
                
                showMessage('Account created successfully! Please sign in.', false);
                
                // 3. Sign out
                await auth.signOut();
                
                // 4. Clear form
                document.getElementById('regEmail').value = '';
                document.getElementById('regPassword').value = '';
                document.getElementById('firstName').value = '';
                document.getElementById('lastName').value = '';
                
                // 5. Switch to sign in panel
                showPanel('signin');
                
            } catch (error) {
                console.error('Signup error:', error);
                
                if (error.code === 'auth/email-already-in-use') {
                    showMessage('Email already registered. Please sign in instead.');
                } else if (error.code === 'auth/weak-password') {
                    showMessage('Password should be at least 6 characters');
                } else if (error.code === 'permission-denied') {
                    showMessage('Firestore permission denied. Please check your security rules.');
                } else {
                    showMessage(error.message || 'Registration failed. Please try again.');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Create account';
            }
        });
    </script>
</body>
</html>