<?php
require 'src/Config/Database.php';
$db = (new \Src\Config\Database())->getConnection();
$stmt = $db->query("SELECT tablename FROM pg_catalog.pg_tables WHERE schemaname != 'pg_catalog' AND schemaname != 'information_schema'");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
