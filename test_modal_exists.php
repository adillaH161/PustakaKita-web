<?php
// Simple test to verify modal is generated in HTML
// NOTE: /admin/buku route requires authentication
// Running locally via curl with authenticated session

// Try to get the content by making direct curl request with auth session
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/aplikasi-digital/admin/buku');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

// Add headers to simulate browser
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'User-Agent: Mozilla/5.0',
    'Cookie: XSRF-TOKEN=test'
]);

$html = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Status: $httpCode<br>";
if ($error) {
    echo "cURL Error: $error<br>";
}

if ($httpCode === 200 && !empty($html)) {
    // Check if editBukuModal exists in HTML
    if (strpos($html, 'id="editBukuModal"') !== false) {
        echo "✅ editBukuModal element found in HTML<br>";
    } else {
        echo "❌ editBukuModal element NOT found in HTML<br>";
    }

    // Check if button with onclick exists
    if (preg_match('/onclick="openEditBukuModal/', $html)) {
        echo "✅ Button with openEditBukuModal onclick found<br>";
    } else {
        echo "❌ Button with openEditBukuModal onclick NOT found<br>";
    }

    // Check if openEditBukuModal function is defined
    if (strpos($html, 'function openEditBukuModal') !== false) {
        echo "✅ openEditBukuModal function defined<br>";
    } else {
        echo "❌ openEditBukuModal function NOT defined<br>";
    }

    // Extract and show sample onclick
    preg_match('/onclick="(.*?openEditBukuModal.*?)"/', $html, $matches);
    if (!empty($matches[1])) {
        echo "<br>📋 Sample onclick attribute:<br>";
        echo htmlspecialchars(substr($matches[1], 0, 200) . (strlen($matches[1]) > 200 ? "..." : ""));
    }
} else {
    echo "⚠️ Could not fetch /admin/buku page (HTTP $httpCode)<br>";
    echo "Note: Admin routes require authentication. Use browser to test.<br>";
}
?>
