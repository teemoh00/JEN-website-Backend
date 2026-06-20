<?php
require_once __DIR__ . '/../config/database.php';

try {
    $db = new \Config\Database();
    $conn = $db->getConnection();

    // Add unit column
    $sql = "
    ALTER TABLE event_expenditures 
    ADD COLUMN unit VARCHAR(50) DEFAULT 'pcs';
    ";

    $conn->exec($sql);

    echo "event_expenditures table added unit column successfully.\n";
} catch (PDOException $e) {
    echo "Error altering table: " . $e->getMessage() . "\n";
}
