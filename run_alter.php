<?php
require_once __DIR__ . '/config/database.php';
$db = (new \Config\Database())->getConnection();
$db->exec(file_get_contents(__DIR__ . '/database/alter_meetings3.sql'));
echo "Done";
