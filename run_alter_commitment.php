<?php
require_once __DIR__ . '/config/database.php';
$db = (new \Config\Database())->getConnection();

try {
    $db->exec("ALTER TABLE members ADD COLUMN commitment_status VARCHAR(100) DEFAULT 'Not Committed'");
    echo "Added commitment_status to members table.\n";
} catch (Exception $e) {
    echo "Error adding column: " . $e->getMessage() . "\n";
}
