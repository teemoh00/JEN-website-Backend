<?php
require 'config/database.php';

try {
    $db = (new \Config\Database())->getConnection();

    $db->exec("ALTER TABLE members ADD COLUMN IF NOT EXISTS gender VARCHAR(10) DEFAULT 'Female';");
    
    // Update schema.sql as well for posterity
    file_put_contents('database/schema.sql', str_replace(
        "residence VARCHAR(255),", 
        "residence VARCHAR(255),\n    gender VARCHAR(10) DEFAULT 'Female',", 
        file_get_contents('database/schema.sql')
    ));

    echo "members table migrated to add gender.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
