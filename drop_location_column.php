<?php
require __DIR__ . '/config/Database.php';

try {
    $db = (new \Config\Database())->getConnection();
    
    // Drop the column
    $db->exec("ALTER TABLE cells DROP COLUMN IF EXISTS location CASCADE;");
    
    echo "Column 'location' dropped successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
