<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

header('Content-Type: application/json');

try {
    $books = \App\Models\Buku::limit(10)->get();
    
    $response = [
        'total_books' => \App\Models\Buku::count(),
        'sample_books' => $books->map(function($b) {
            return [
                'id' => $b->id,
                'judul' => $b->judul,
                'pengarang' => $b->pengarang,
                'cover' => $b->cover,
                'cover_url' => $b->cover ? asset('storage/' . $b->cover) : null
            ];
        })->toArray()
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    
} catch (\Exception $e) {
    echo json_encode([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
}
?>
