<?php
require_once __DIR__ . '/../config.php';
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$res = $db->query("SHOW TABLES");
$tables = [];
while($row = $res->fetch_array()) $tables[] = $row[0];
print_r($tables);
