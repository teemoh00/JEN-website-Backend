<?php
require 'config/database.php';

try {
    $db = (new \Config\Database())->getConnection();

    $db->exec("ALTER TABLE event_attendance ADD COLUMN IF NOT EXISTS status VARCHAR(50) DEFAULT 'Pending';");
    $db->exec("ALTER TABLE event_attendance ADD COLUMN IF NOT EXISTS check_in_time TIMESTAMP NULL;");

    echo "event_attendance table migrated successfully.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
