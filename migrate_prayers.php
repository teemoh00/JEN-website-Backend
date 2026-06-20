<?php
require 'config/Database.php';
$dbConfig = new \Config\Database();
$db = $dbConfig->getConnection();

$sql = "
CREATE TABLE IF NOT EXISTS fasting_events (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fasting_commitments (
    id SERIAL PRIMARY KEY,
    fasting_event_id INTEGER REFERENCES fasting_events(id) ON DELETE CASCADE,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(50),
    days_fasting TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS prophetic_instructions (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    purpose VARCHAR(255),
    date DATE NOT NULL,
    status VARCHAR(50) DEFAULT 'Not Fulfilled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS prayer_schedules (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    schedule_details TEXT,
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS prayer_messages (
    id SERIAL PRIMARY KEY,
    subject VARCHAR(255),
    body TEXT NOT NULL,
    type VARCHAR(50) NOT NULL,
    recipient_group VARCHAR(100),
    status VARCHAR(50) DEFAULT 'Sent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
";

$db->exec($sql);
echo 'Tables created successfully.';
