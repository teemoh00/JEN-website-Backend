<?php
require 'config/database.php';
$db = (new \Config\Database())->getConnection();
$stmt = $db->query("SELECT column_name FROM information_schema.columns WHERE table_name = 'events'");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
