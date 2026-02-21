<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Create a test HTTP POST request to the pinjam endpoint
header('Content-Type: text/html');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Direct Endpoint Test</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; }
        h1 { color: #2e8b57; }
        .section { margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 6px; border-left: 4px solid #2e8b57; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
        .success { color: #2e8b57; }
        .error { color: #ef5350; }
        button { background: #2e8b57; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 14px; }
        button:hover { background: #237d42; }
        #output { background: #f0f0f0; padding: 15px; margin-top: 15px; border-radius: 6px; white-space: pre-wrap; font-family: monospace; font-size: 12px; max-height: 400px; overflow-y: auto; }
    </style>
</head>
<body>
<div class="container">
    <h1>🧪 Direct Endpoint Test</h1>
    
    <div class="section">
        <h2>Test Configuration</h2>
        <p>This page tests the pinjam endpoint directly without going through the browser fetch API.</p>
        <p>Book ID: <code>1</code></p>
        <p>Duration: <code>7</code> days</p>
        <button onclick="testEndpoint()">Run Test</button>
    </div>
    
    <div id="output"></div>
    
    <div class="section" style="margin-top: 20px; background: #fffacd; border-left-color: #ffc107;">
        <h2>ℹ️ Info</h2>
        <p>This test bypasses the browser JavaScript and tests the Laravel endpoint directly via PHP.</p>
        <p>If this works, the issue is with the browser JavaScript/fetch. If this fails, the issue is with the endpoint.</p>
    </div>
</div>

<script>
function testEndpoint() {
    const output = document.getElementById('output');
    output.textContent = 'Testing...\n';
    
    // Call the PHP function
    fetch('test-endpoint-direct.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        }
    })
    .then(response => response.text())
    .then(text => {
        output.textContent = text;
    })
    .catch(error => {
        output.textContent = 'Error: ' + error.message;
    });
}

window.addEventListener('load', () => {
    const output = document.getElementById('output');
    output.textContent = 'Ready. Click "Run Test" button above.';
});
</script>
</body>
</html>
