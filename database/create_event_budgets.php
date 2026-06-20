<?php
require_once __DIR__ . '/../config/database.php';

try {
    $db = new \Config\Database();
    $conn = $db->getConnection();

    // Table: event_budgets
    $sql1 = "
    CREATE TABLE IF NOT EXISTS event_budgets (
        id SERIAL PRIMARY KEY,
        event_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        version_number INT NOT NULL DEFAULT 1,
        notes TEXT,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
    );
    ";
    
    // Table: event_budget_items
    $sql2 = "
    CREATE TABLE IF NOT EXISTS event_budget_items (
        id SERIAL PRIMARY KEY,
        budget_id INT NOT NULL,
        category VARCHAR(100) NOT NULL,
        description VARCHAR(255) NOT NULL,
        estimated_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        actual_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        vendor VARCHAR(150),
        notes TEXT,
        status VARCHAR(50) DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (budget_id) REFERENCES event_budgets(id) ON DELETE CASCADE
    );
    ";

    $conn->exec($sql1);
    $conn->exec($sql2);

    echo "event_budgets and event_budget_items tables created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
