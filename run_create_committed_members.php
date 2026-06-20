<?php
require_once __DIR__ . '/config/database.php';
$db = (new \Config\Database())->getConnection();

try {
    // Drop the column we added earlier
    $db->exec("ALTER TABLE members DROP COLUMN IF EXISTS commitment_status");
    
    // Create the new dedicated table
    $db->exec("CREATE TABLE IF NOT EXISTS committed_members (
        id SERIAL PRIMARY KEY,
        member_id INTEGER REFERENCES members(id) ON DELETE CASCADE,
        commitment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(member_id)
    )");
    
    echo "Successfully created committed_members table.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
