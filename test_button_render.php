<?php
// Test button rendering
echo "Testing button onclick attribute:<br><br>";

$book_id = 1;
$book_judul = "Test Buku";
$book_pengarang = "Test Author";
$book_penerbit = "Test Publisher";
$book_stok = 5;
$book_kategori_id = 1;
$book_cover = "test.jpg";
$book_deskripsi = "Test deskripsi";

// Simulate what Blade would generate
echo "Generated onclick:<br>";
echo "<button type=\"button\" class=\"btn-edit\" onclick=\"console.log('Button clicked'); openEditBukuModal(";
echo $book_id . ", ";
echo "'" . addslashes($book_judul) . "', ";
echo "'" . addslashes($book_pengarang) . "', ";
echo "'" . addslashes($book_penerbit) . "', ";
echo $book_stok . ", ";
echo $book_kategori_id . ", ";
echo "'" . $book_cover . "', ";
echo "'" . addslashes($book_deskripsi) . "'";
echo ");\">";
echo "Edit</button><br><br>";

echo "<hr><br>";
echo "Testing string values with quotes:<br>";
$test_with_quotes = "Buku \"Spesial\"";
echo "Original: $test_with_quotes<br>";
echo "Addslashes: " . addslashes($test_with_quotes) . "<br>";
echo "In onclick would be: onclick=\"openFunc('" . addslashes($test_with_quotes) . "')\"<br>";
?>
