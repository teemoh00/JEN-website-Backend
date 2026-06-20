<?php
require_once __DIR__ . '/../config/database.php';
$db = (new \Config\Database())->getConnection();
$stmt = $db->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $u) {
    echo "User: " . $u['email'] . "\n";
    echo "Hash: " . $u['password_hash'] . "\n";
    echo "Verify 'password': " . (password_verify('password', $u['password_hash']) ? 'true' : 'false') . "\n";
    echo "Verify 'random123': " . (password_verify('random123', $u['password_hash']) ? 'true' : 'false') . "\n";
    echo "Verify '': " . (password_verify('', $u['password_hash']) ? 'true' : 'false') . "\n";
    echo "--------------------------\n";
}
