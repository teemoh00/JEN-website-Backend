<?php
require 'config/database.php';

try {
    $db = (new \Config\Database())->getConnection();

    $db->exec("DROP TABLE IF EXISTS events;");

    $query = "
    CREATE TABLE events (
        id SERIAL PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        type VARCHAR(100) NOT NULL,
        start_date DATE NOT NULL,
        start_time TIME NOT NULL,
        end_date DATE NOT NULL,
        end_time TIME NOT NULL,
        venue VARCHAR(255) NOT NULL,
        description TEXT,
        target_attendees INTEGER DEFAULT 0,
        facilitation_fee DECIMAL(10,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ";

    $db->exec($query);
    echo "Events table recreated successfully.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
