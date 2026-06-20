<?php
require 'config/database.php';

try {
    $db = (new \Config\Database())->getConnection();

    $query = "
    CREATE TABLE IF NOT EXISTS event_sessions (
        id SERIAL PRIMARY KEY,
        event_id INTEGER REFERENCES events(id) ON DELETE CASCADE,
        title VARCHAR(255) NOT NULL,
        day_name VARCHAR(50) NOT NULL,
        session_type VARCHAR(50) NOT NULL,
        start_time TIME NOT NULL,
        end_time TIME NOT NULL,
        speaker VARCHAR(150),
        location VARCHAR(150),
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ";
    
    $db->exec($query);

    // Update schema.sql for posterity
    $schemaContent = file_get_contents('database/schema.sql');
    if (strpos($schemaContent, 'CREATE TABLE event_sessions') === false) {
        $schemaUpdate = "
CREATE TABLE event_sessions (
    id SERIAL PRIMARY KEY,
    event_id INTEGER REFERENCES events(id) ON DELETE CASCADE,
    title VARCHAR(255) NOT NULL,
    day_name VARCHAR(50) NOT NULL,
    session_type VARCHAR(50) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    speaker VARCHAR(150),
    location VARCHAR(150),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
";
        file_put_contents('database/schema.sql', $schemaContent . $schemaUpdate);
    }

    echo "event_sessions table created successfully.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
