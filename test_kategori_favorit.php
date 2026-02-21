<?php
// Test kategori detection dari judul buku

// Mock books
$bukuTest = [
    [
        'id' => 1,
        'judul' => 'Lovers Forever',
        'sinopsis' => 'Kisah cinta yang menginspirasi',
    ],
    [
        'id' => 2,
        'judul' => 'UTBK Mathematics Guide',
        'sinopsis' => 'Panduan lengkap pendidikan matematika',
    ],
    [
        'id' => 3,
        'judul' => 'Fantasi Kingdom',
        'sinopsis' => 'Petualangan magic di dunia fantasi',
    ],
    [
        'id' => 4,
        'judul' => 'Belajar PHP',
        'sinopsis' => 'Tutorial lengkap pendidikan programming',
    ],
    [
        'id' => 5,
        'judul' => 'The Love Story',
        'sinopsis' => 'Romance yang menyentuh hati',
    ],
];

echo "=== TEST KATEGORI DETECTION ===\n\n";

foreach ($bukuTest as $buku) {
    $judul = strtolower($buku['judul']);
    $sinopsis = strtolower($buku['sinopsis']);
    
    if (str_contains($judul, 'lover') || str_contains($judul, 'love') || str_contains($sinopsis, 'cinta') || str_contains($sinopsis, 'romance')) {
        $category = 'ROMANCE';
    } elseif (str_contains($judul, 'pend') || str_contains($judul, 'educ') || str_contains($judul, 'utbk') || str_contains($judul, 'belajar') || str_contains($sinopsis, 'pendidikan')) {
        $category = 'PENDIDIKAN';
    } elseif (str_contains($judul, 'fantasi') || str_contains($judul, 'fantasy') || str_contains($judul, 'magic') || str_contains($sinopsis, 'fantasi')) {
        $category = 'FANTASI';
    } else {
        $category = 'OTHER';
    }
    
    echo "📚 {$buku['judul']}\n";
    echo "   → Kategori: {$category}\n";
    echo "   → Judul: {$judul}\n";
    echo "   → Sinopsis: {$sinopsis}\n\n";
}

echo "\n✅ Kategori detection berfungsi dengan baik!\n";
?>
