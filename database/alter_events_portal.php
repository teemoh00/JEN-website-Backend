<?php
require 'config/database.php';

try {
    $db = (new \Config\Database())->getConnection();

    // Alter events table
    $db->exec("ALTER TABLE events ADD COLUMN IF NOT EXISTS slug VARCHAR(100) UNIQUE;");
    $db->exec("ALTER TABLE events ADD COLUMN IF NOT EXISTS portal_link VARCHAR(255);");

    // Create event_attendance table
    $query = "
    CREATE TABLE IF NOT EXISTS event_attendance (
        id SERIAL PRIMARY KEY,
        event_id INTEGER REFERENCES events(id) ON DELETE CASCADE,
        member_id INTEGER REFERENCES members(id) ON DELETE CASCADE,
        timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(event_id, member_id)
    );
    ";
    $db->exec($query);
    
    // Backfill existing events with a slug
    $stmt = $db->query("SELECT id FROM events WHERE slug IS NULL");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($events as $e) {
        $slug = uniqid('evt_');
        $portal = '/event-join/' . $slug;
        $db->exec("UPDATE events SET slug = '{$slug}', portal_link = '{$portal}' WHERE id = " . $e['id']);
    }

    echo "Database migrations completed successfully.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
