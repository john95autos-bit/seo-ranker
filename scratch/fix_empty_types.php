<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
$db = Database::getInstance()->getConnection();

echo "Starting data normalization...\n";

// 1. Backlinks
$res1 = $db->query("UPDATE backlinks SET type = 'other' WHERE type = '' OR type IS NULL");
if ($res1) {
    echo "Fixed " . $db->affected_rows . " records in 'backlinks' table.\n";
} else {
    echo "Error updating backlinks: " . $db->error . "\n";
}

// 2. Outreach
$res2 = $db->query("UPDATE outreach SET type = 'other' WHERE type = '' OR type IS NULL");
if ($res2) {
    echo "Fixed " . $db->affected_rows . " records in 'outreach' table.\n";
} else {
    echo "Error updating outreach: " . $db->error . "\n";
}

echo "Normalization complete.\n";
