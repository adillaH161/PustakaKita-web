<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Books Check</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        h1 { color: #2e8b57; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f5f5f5; font-weight: 600; }
        tr:hover { background: #f9f9f9; }
        .cover-path { font-family: monospace; font-size: 12px; background: #f0f0f0; padding: 5px; border-radius: 3px; }
        img { max-width: 100px; max-height: 150px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <h1>📚 Database Books - Cover Check</h1>
    <p>Memeriksa path dan file cover buku di database</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Cover Column Value</th>
                <th>Generated Path</th>
                <th>File Exists?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $books = \App\Models\Buku::all();
                
                foreach ($books as $book) {
                    $coverPath = $book->cover;
                    $storageExists = file_exists(base_path('storage/app/public/' . $coverPath));
                    $publicExists = file_exists(public_path('storage/' . $coverPath));
                    
                    echo '<tr>';
                    echo '<td>' . $book->id . '</td>';
                    echo '<td>' . substr($book->judul, 0, 30) . '...</td>';
                    echo '<td><span class="cover-path">' . ($coverPath ?: 'NULL') . '</span></td>';
                    echo '<td>';
                    if ($coverPath) {
                        echo '<span class="cover-path">storage/' . $coverPath . '</span>';
                    } else {
                        echo '<span style="color: red;">NO COVER</span>';
                    }
                    echo '</td>';
                    echo '<td>';
                    if ($publicExists) {
                        echo '✅ YES (public/storage/)';
                    } else if ($storageExists) {
                        echo '⚠️ Storage only';
                    } else {
                        echo '❌ NOT FOUND';
                    }
                    echo '</td>';
                    echo '</tr>';
                }
            } catch (\Exception $e) {
                echo '<tr><td colspan="5">Error: ' . $e->getMessage() . '</td></tr>';
            }
            ?>
        </tbody>
    </table>
    
    <h2 style="margin-top: 30px;">📁 File System Check</h2>
    <p>Lokasi file cover yang harus ada:</p>
    <ul>
        <li><code>public/storage/</code> - Symlink ke <code>storage/app/public/</code></li>
        <li><code>storage/app/public/</code> - Lokasi penyimpanan file asli</li>
    </ul>
    
    <?php
    $symlink_path = public_path('storage');
    $storage_path = storage_path('app/public');
    
    echo '<h3>Status:</h3>';
    echo '<ul>';
    echo '<li>' . (is_dir($storage_path) ? '✅' : '❌') . ' storage/app/public/ exists</li>';
    echo '<li>' . (is_link($symlink_path) ? '✅' : (is_dir($symlink_path) ? '⚠️' : '❌')) . ' public/storage/ symlink/folder</li>';
    echo '</ul>';
    ?>
</div>
</body>
</html>
