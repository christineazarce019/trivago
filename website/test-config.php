<?php
require_once 'config.php';

echo "<h1>Firebase Connection Test</h1>";
echo "<hr>";

echo "<h2>Step 1: Check if config.php is loaded</h2>";
if (defined('FIREBASE_URL')) {
    echo "✅ FIREBASE_URL is defined<br>";
    echo "URL: " . FIREBASE_URL . "<br>";
} else {
    echo "❌ FIREBASE_URL is NOT defined. Check config.php<br>";
}

echo "<h2>Step 2: Check if functions exist</h2>";
if (function_exists('firebaseGet')) {
    echo "✅ firebaseGet() function exists<br>";
} else {
    echo "❌ firebaseGet() function missing<br>";
}

echo "<h2>Step 3: Test Firebase Connection</h2>";
$test = firebaseGet('test');

if ($test === null) {
    echo "✅ Firebase connection successful!<br>";
    echo "No data found at 'test' path yet (that's fine).<br>";
} elseif (is_array($test)) {
    echo "✅ Firebase is working! Found " . count($test) . " items.<br>";
} else {
    echo "⚠️ Got response but unexpected format.<br>";
}

echo "<h2>Step 4: Try to read hotels</h2>";
$hotels = firebaseGet('hotels');

if ($hotels === null) {
    echo "📝 No hotels found in Firebase yet.<br>";
    echo "You can add hotels using the admin panel.<br>";
} elseif (is_array($hotels)) {
    echo "✅ Found " . count($hotels) . " hotels in Firebase!<br>";
    foreach ($hotels as $key => $hotel) {
        echo "- " . $hotel['name'] . "<br>";
    }
}

echo "<h2>Step 5: Try to read destinations</h2>";
$destinations = firebaseGet('destinations');

if ($destinations === null) {
    echo "📝 No destinations found in Firebase yet.<br>";
} elseif (is_array($destinations)) {
    echo "✅ Found " . count($destinations) . " destinations!<br>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ul>";
echo "<li>If all checks passed ✅, go to <a href='admin.php'>admin.php</a> to add hotels</li>";
echo "<li>If you see errors, check that your Firebase URL in config.php is correct</li>";
echo "<li>Make sure your Firebase Realtime Database is in 'test mode'</li>";
echo "</ul>";
?>