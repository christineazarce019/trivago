<?php
require_once 'config.php';
session_start();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($method === 'POST') {
    switch($action) {
        case 'signup': handleSignup($input); break;
        case 'signin': handleSignin($input); break;
        case 'logout': handleLogout(); break;
        case 'reset': handleReset($input); break;
        default: sendResponse(false, 'Invalid action', null, 400);
    }
} else {
    sendResponse(false, 'Method not allowed', null, 405);
}

function handleSignup($data) {
    $firstName = trim($data['first_name'] ?? '');
    $lastName = trim($data['last_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $role = isset($data['role']) ? $data['role'] : ROLE_USER;

    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        sendResponse(false, 'All fields are required', null, 400);
    }

    $name = $firstName . ' ' . $lastName;
    $url = 'https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=' . FIREBASE_API_KEY;
    $firebaseData = ['email' => $email, 'password' => $password, 'returnSecureToken' => true];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($firebaseData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode == 200 && isset($result['idToken'])) {
        $userProfile = [
            'name' => $name,
            'email' => $email,
            'created_at' => date('Y-m-d H:i:s'),
            'role' => $role
        ];
        firebasePost('users/' . $result['localId'], $userProfile);

        $_SESSION['user_id'] = $result['localId'];
        $_SESSION['user_email'] = $result['email'];
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = $role;
        $_SESSION['id_token'] = $result['idToken'];

        sendResponse(true, 'Signup successful', [
            'user_id' => $result['localId'],
            'email' => $result['email'],
            'name' => $name,
            'role' => $role
        ]);
    } else {
        $error = isset($result['error']['message']) ? str_replace('_', ' ', $result['error']['message']) : 'Registration failed';
        sendResponse(false, $error, null, 400);
    }
}

function handleSignin($data) {
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        sendResponse(false, 'Email and password are required', null, 400);
    }

    $url = 'https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key=' . FIREBASE_API_KEY;
    $firebaseData = ['email' => $email, 'password' => $password, 'returnSecureToken' => true];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($firebaseData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = json_decode($response, true);

    if ($httpCode == 200 && isset($result['idToken'])) {
        $userData = firebaseGet('users/' . $result['localId']);
        $userName = $userData['name'] ?? explode('@', $email)[0];
        $userRole = $userData['role'] ?? ROLE_USER;

        $_SESSION['user_id'] = $result['localId'];
        $_SESSION['user_email'] = $result['email'];
        $_SESSION['user_name'] = $userName;
        $_SESSION['user_role'] = $userRole;
        $_SESSION['id_token'] = $result['idToken'];

        sendResponse(true, 'Login successful', [
            'user_id' => $result['localId'],
            'email' => $result['email'],
            'name' => $userName,
            'role' => $userRole
        ]);
    } else {
        sendResponse(false, 'Invalid email or password', null, 401);
    }
}

function handleLogout() {
    session_destroy();
    sendResponse(true, 'Logout successful');
}

function handleReset($data) {
    $email = trim($data['email'] ?? '');
    if (empty($email)) sendResponse(false, 'Email is required', null, 400);

    $url = 'https://identitytoolkit.googleapis.com/v1/accounts:sendOobCode?key=' . FIREBASE_API_KEY;
    $firebaseData = ['requestType' => 'PASSWORD_RESET', 'email' => $email];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($firebaseData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode == 200) {
        sendResponse(true, 'Password reset email sent!');
    } else {
        sendResponse(false, 'Failed to send reset email', null, 400);
    }
}
?>