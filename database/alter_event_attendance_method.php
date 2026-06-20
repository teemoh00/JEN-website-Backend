<?php
require 'config/database.php';

try {
    $db = (new \Config\Database())->getConnection();

    $db->exec("ALTER TABLE event_attendance ADD COLUMN IF NOT EXISTS check_in_method VARCHAR(50) DEFAULT 'Manual';");

    echo "event_attendance table migrated to add check_in_method.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
