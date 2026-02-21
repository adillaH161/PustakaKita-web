<?php
// Put this in public folder for testing
header('Content-Type: application/json');

try {
    // Test database directly
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=perpus_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check table columns
    $columns = $pdo->query('DESCRIBE peminjaman')->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'test' => 'peminjaman_table_columns',
        'columns' => array_map(fn($col) => $col['Field'], $columns)
    ]);
    
} catch (\Exception $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>
