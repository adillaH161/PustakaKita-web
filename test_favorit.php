<?php
session_start();

// Set some test favorites
$_SESSION['favorite_books'] = [1, 2];

echo "Current Session Data:<br>";
echo "<pre>";
var_dump($_SESSION['favorite_books']);
echo "</pre>";

// Test toggle like endpoint
echo "<h3>Testing Toggle Like Endpoint</h3>";
echo "<button onclick='testToggleLike()'>Add Book 3 to Favorites</button>";
echo "<button onclick='testRemoveFavorit()'>Remove Book 1 from Favorites</button>";
echo "<br><br>";

echo "<h3>Current Favorites:</h3>";
echo "<pre>";
echo json_encode($_SESSION['favorite_books'] ?? [], JSON_PRETTY_PRINT);
echo "</pre>";

// Test favorit page
echo "<h3>Test Favorit Page</h3>";
echo "<a href='{$_SERVER['REQUEST_URI']}/../public/favorit'>View Favorit Page</a>";
?>

<script>
function testToggleLike() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    
    fetch('/aplikasi-digital/public/buku/toggle-like', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            buku_id: 3,
            action: 'like'
        })
    })
    .then(r => r.json())
    .then(data => {
        console.log('Response:', data);
        alert(JSON.stringify(data, null, 2));
        location.reload();
    })
    .catch(e => {
        console.error('Error:', e);
        alert('Error: ' + e.message);
    });
}

function testRemoveFavorit() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    
    fetch('/aplikasi-digital/public/buku/toggle-like', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            buku_id: 1,
            action: 'unlike'
        })
    })
    .then(r => r.json())
    .then(data => {
        console.log('Response:', data);
        alert(JSON.stringify(data, null, 2));
        location.reload();
    })
    .catch(e => {
        console.error('Error:', e);
        alert('Error: ' + e.message);
    });
}
</script>
