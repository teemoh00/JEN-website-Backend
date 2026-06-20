<?php
require_once __DIR__ . '/../config/database.php';

try {
    $db = (new \Config\Database())->getConnection();
    $sql = file_get_contents(__DIR__ . '/create_meetings.sql');
    $db->exec($sql);
    echo "Meetings module tables created successfully.\n";
} catch (\PDOException $e) {
    echo "Error creating meetings module tables: " . $e->getMessage() . "\n";
}
