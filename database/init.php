<?php

require_once __DIR__ . '/../config/database.php';

use Config\Database;

$database = new Database();
$db = $database->getConnection();

if ($db === null) {
    die("Failed to connect to the database. Please check config/database.php settings and ensure PostgreSQL is running.");
}

$sqlFilePath = __DIR__ . '/schema.sql';
if (!file_exists($sqlFilePath)) {
    die("schema.sql file not found.");
}

$sql = file_get_contents($sqlFilePath);

try {
    echo "Executing schema.sql...\n";
    $db->exec($sql);
    echo "Database initialized successfully!\n";
} catch (PDOException $e) {
    echo "Error initializing database: " . $e->getMessage() . "\n";
}
