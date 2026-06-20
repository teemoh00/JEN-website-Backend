<?php
require_once 'config/database.php';

$db = (new \Config\Database())->getConnection();

$query = "CREATE TABLE IF NOT EXISTS devotionals (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    slug VARCHAR(255),
    scripture_reference VARCHAR(255) NOT NULL,
    author VARCHAR(255),
    scripture_text TEXT NOT NULL,
    message TEXT NOT NULL,
    kingdom_insight TEXT,
    prayer TEXT,
    featured_image VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

try {
    $db->exec($query);
    echo "Table 'devotionals' created successfully.\n";
} catch (\PDOException $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
