<?php
require __DIR__ . '/config/Database.php';

try {
    $db = (new \Config\Database())->getConnection();
    
    // Drop the columns
    $db->exec("ALTER TABLE cells DROP COLUMN IF EXISTS meeting_day CASCADE;");
    $db->exec("ALTER TABLE cells DROP COLUMN IF EXISTS meeting_time CASCADE;");
    $db->exec("ALTER TABLE cells DROP COLUMN IF EXISTS description CASCADE;");
    
    echo "Columns dropped successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
