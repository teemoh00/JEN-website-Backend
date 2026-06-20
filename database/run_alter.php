<?php
require_once __DIR__ . '/../config/database.php';
$db = (new \Config\Database())->getConnection();
$sql = file_get_contents(__DIR__ . '/alter_members_dob.sql');
$db->exec($sql);
echo "Members table altered dob successfully.\n";
