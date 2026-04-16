<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
$db = Database::getInstance()->getConnection();
$res = $db->query("SELECT * FROM backlinks");
echo "Total Rows: " . $res->num_rows . "\n";
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " Type: [" . $row['type'] . "] Campaign ID: " . $row['campaign_id'] . "\n";
}
