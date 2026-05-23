<?php
define('FIREBASE_API_KEY', 'AIzaSyAOrynwjsSc5wV9wffOAQwDTJ_jqlfg-fY');

$email = 'testuser@example.com';
$password = 'test123456';

$url = 'https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=' . FIREBASE_API_KEY;
$data = ['email' => $email, 'password' => $password, 'returnSecureToken' => true];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $httpCode . "<br><br>";
echo "Response: <br>";
print_r(json_decode($response, true));
?>