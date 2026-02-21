<?php
// Test via cURL to simulate real HTTP request
$ch = curl_init();

$url = 'http://localhost/buku/21/pinjam';
$data = json_encode(['durasi' => 7]);

$headers = [
    'Content-Type: application/json',
    'X-CSRF-TOKEN: ' . str_repeat('0', 80), // Dummy CSRF token
    'Accept: application/json',
    'Cookie: XSRF-TOKEN=test; laravel_session=test'
];

curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $data,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_TIMEOUT => 10
]);

echo "Testing pinjam endpoint via cURL...\n";
echo "URL: $url\n";
echo "Data: $data\n\n";

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

curl_close($ch);

echo "HTTP Code: $httpCode\n";
if ($error) {
    echo "cURL Error: $error\n";
} else {
    echo "Response: $response\n";
}
?>
