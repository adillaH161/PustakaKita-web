<?php
// Test actual controller response

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;

$app = require_once __DIR__ . '/bootstrap/app.php';

// Get latest ulasan
$ulasan = Ulasan::with('user', 'likes')->latest()->first();

if ($ulasan) {
    $response = [
        'success' => true,
        'message' => 'Ulasan berhasil ditambahkan!',
        'ulasan' => [
            'id' => $ulasan->id,
            'nama' => $ulasan->user->name ?? 'Anonymous',
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($ulasan->user->name ?? 'Anonymous'),
            'rating' => $ulasan->rating,
            'teks' => $ulasan->teks,
            'tanggal' => $ulasan->created_at->diffForHumans(),
            'likes' => $ulasan->likes->count(),
            'is_liked' => false,
            'user_id' => $ulasan->user_id,
            'replies' => [],
        ]
    ];

    echo "Raw rating from model: " . var_export($ulasan->rating, true) . "\n";
    echo "Rating type: " . gettype($ulasan->rating) . "\n";
    echo "Rating in response array: " . var_export($response['ulasan']['rating'], true) . "\n\n";
    echo "Full JSON Response:\n";
    echo json_encode($response, JSON_PRETTY_PRINT);
} else {
    echo "No ulasan found";
}
?>
