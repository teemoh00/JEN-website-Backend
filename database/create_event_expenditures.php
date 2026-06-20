<?php
require_once __DIR__ . '/../config/database.php';

try {
    $db = new \Config\Database();
    $conn = $db->getConnection();

    // Table: event_expenditures
    $sql = "
    CREATE TABLE IF NOT EXISTS event_expenditures (
        id SERIAL PRIMARY KEY,
        budget_item_id INT NOT NULL,
        description VARCHAR(255) NOT NULL,
        amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        vendor VARCHAR(150),
        date_incurred DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (budget_item_id) REFERENCES event_budget_items(id) ON DELETE CASCADE
    );
    ";

    $conn->exec($sql);

    echo "event_expenditures table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
