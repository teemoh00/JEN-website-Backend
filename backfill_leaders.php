<?php

// Simple Autoloader
spl_autoload_register(function ($class) {
    $base_dir = __DIR__ . '/src/';
    $file = $base_dir . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

$db = (new \Config\Database())->getConnection();

// Backfill existing cell leaders
$stmt = $db->query("SELECT id, leader_name FROM cells WHERE leader_name IS NOT NULL");
$cells = $stmt->fetchAll(PDO::FETCH_ASSOC);

$updatedCount = 0;
foreach ($cells as $cell) {
    if (trim($cell['leader_name']) !== '') {
        $updateStmt = $db->prepare("UPDATE members SET cell_group_id = :cell_id WHERE full_name = :leader_name AND (cell_group_id IS NULL OR cell_group_id = '')");
        $updateStmt->execute([
            ':cell_id' => $cell['id'],
            ':leader_name' => trim($cell['leader_name'])
        ]);
        $updatedCount += $updateStmt->rowCount();
    }
}

echo "Backfilled $updatedCount leaders.\n";
