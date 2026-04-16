<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "Connected successfully\n";
    $res = $db->query("SELECT COUNT(*) as c FROM backlinks");
    if ($res) {
        $row = $res->fetch_assoc();
        echo "Total Backlinks: " . $row['c'] . "\n";
        
        $res2 = $db->query("SELECT type, COUNT(*) as cnt FROM backlinks GROUP BY type");
        while($r = $res2->fetch_assoc()) {
            echo "Type: [" . ($r['type'] ?: 'EMPTY') . "] Count: " . $r['cnt'] . "\n";
        }
    } else {
        echo "Query failed: " . $db->error . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
