<?php
require_once __DIR__ . '/../config/database.php';

try {
    $db = new \Config\Database();
    $conn = $db->getConnection();

    // Add quantity and price_per_unit columns
    $sql = "
    ALTER TABLE event_expenditures 
    ADD COLUMN quantity DECIMAL(10,2) DEFAULT 1.00,
    ADD COLUMN price_per_unit DECIMAL(10,2) DEFAULT 0.00;
    ";

    $conn->exec($sql);

    // Update existing rows
    $updateSql = "
    UPDATE event_expenditures 
    SET price_per_unit = amount, quantity = 1.00 
    WHERE price_per_unit = 0.00 OR price_per_unit IS NULL;
    ";
    $conn->exec($updateSql);

    echo "event_expenditures table altered successfully.\n";
} catch (PDOException $e) {
    echo "Error altering table: " . $e->getMessage() . "\n";
}
