<!DOCTYPE html>
<html>
<head>
    <title>Test Pinjam Endpoint</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial; margin: 40px; }
        .test-result { 
            margin: 20px 0; 
            padding: 15px; 
            border-radius: 8px; 
            border-left: 4px solid #2e8b57;
            background: #f0f8f5;
        }
        .test-result.error { 
            border-left-color: #ef5350;
            background: #fff5f5;
        }
        .loading { color: #999; }
        code { background: #f5f5f5; padding: 2px 6px; border-radius: 3px; }
    </style>
    
</head>
<body>
    <h1>🧪 Test Pinjam Endpoint</h1>
    
    <div id="status"></div>
    
    <button onclick="testPinjam()" style="padding: 10px 20px; background: #2e8b57; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px;">
        Click to Test Pinjam
    </button>
    
    <div id="results"></div>
    
    <script>
        function testPinjam() {
            const resultsDiv = document.getElementById('results');
            const statusDiv = document.getElementById('status');
            
            statusDiv.innerHTML = '<div class="test-result loading">⏳ Testing pinjam endpoint...</div>';
            resultsDiv.innerHTML = '';
            
            const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            
            const url = baseUrl + '/buku/1/pinjam';
            
            console.log('Test Details:');
            console.log('- URL:', url);
            console.log('- CSRF Token:', csrfToken ? csrfToken.substring(0, 10) + '...' : 'MISSING');
            console.log('- Method: POST');
            console.log('- Body: {"durasi": 7}');
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ durasi: 7 })
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', {
                    'content-type': response.headers.get('content-type')
                });
                
                return response.text().then(text => ({
                    status: response.status,
                    text: text
                }));
            })
            .then(({ status, text }) => {
                console.log('Response text:', text);
                
                let data = null;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('JSON parse failed:', e);
                }
                
                let html = '';
                html += '<div class="test-result' + (status === 200 && data?.success ? '' : ' error') + '">';
                html += '<strong>Status:</strong> ' + status + '<br>';
                html += '<strong>Response:</strong> <pre>' + JSON.stringify(data || text, null, 2) + '</pre>';
                
                if (status === 200 && data?.success) {
                    html += '<strong style="color: #2e8b57;">✅ SUCCESS!</strong>';
                } else if (status === 401) {
                    html += '<strong style="color: #ef5350;">❌ NOT AUTHENTICATED (401)</strong><br>';
                    html += 'Please <a href="/login">login</a> first';
                } else {
                    html += '<strong style="color: #ef5350;">❌ FAILED (Status: ' + status + ')</strong>';
                }
                
                html += '</div>';
                
                statusDiv.innerHTML = '';
                resultsDiv.innerHTML = html;
            })
            .catch(error => {
                console.error('Fetch error:', error);
                resultsDiv.innerHTML = '<div class="test-result error"><strong>❌ Network Error:</strong> ' + error.message + '</div>';
                statusDiv.innerHTML = '';
            });
        }
        
        // Auto test on load if user is logged in (check for CSRF token)
        window.addEventListener('load', () => {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (csrfToken) {
                // User appears to be logged in
            } else {
                document.getElementById('status').innerHTML = '<div class="test-result error">⚠️ You are not logged in. The test might fail with 401 error.</div>';
            }
        });
    </script>
</body>
</html>
