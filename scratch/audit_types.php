<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
$db = Database::getInstance()->getConnection();

$tables = ['backlinks', 'outreach'];
foreach ($tables as $table) {
    echo "--- Table: $table ---\n";
    $res = $db->query("SELECT type, COUNT(*) as cnt FROM $table GROUP BY type");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $t = $row['type'] === '' ? 'EMPTY STRING' : ($row['type'] === null ? 'NULL' : $row['type']);
            echo "Type: [$t] Count: " . $row['cnt'] . "\n";
        }
    } else {
        echo "Query failed for $table: " . $db->error . "\n";
    }
}
echo "--- Search for 'Class' in outreach.php ---\n";
// outreach.php uses specific badges too.
