<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
$db = Database::getInstance()->getConnection();

echo "Auditing 'backlinks' table...\n";
$res = $db->query("SELECT id, type, source_url FROM backlinks");
while ($row = $res->fetch_assoc()) {
    $t = $row['type'];
    $hex = bin2hex($t);
    echo "ID: {$row['id']} | Type: '{$t}' | Hex: [{$hex}] | URL: {$row['source_url']}\n";
}

echo "\nAuditing 'outreach' table...\n";
$res = $db->query("SELECT id, type, prospect_url FROM outreach");
while ($row = $res->fetch_assoc()) {
    $t = $row['type'];
    $hex = bin2hex($t);
    echo "ID: {$row['id']} | Type: '{$t}' | Hex: [{$hex}] | URL: {$row['prospect_url']}\n";
}
