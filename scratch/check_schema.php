<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
$db = Database::getInstance()->getConnection();
$res = $db->query("SHOW TABLES");
if (!$res) die($db->error);
while($row = $res->fetch_array()) {
    echo $row[0] . "\n";
}
echo "--- DESCRIBE api_subscriptions ---\n";
$res = $db->query("DESCRIBE api_subscriptions");
if (!$res) echo $db->error;
else {
    while($row = $res->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
}
