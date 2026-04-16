<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

// Auth check (Admin only for exports generally, but let's allow all authenticated users for now)
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$type = $_GET['type'] ?? 'backlinks';
$db = Database::getInstance()->getConnection();

if ($type === 'backlinks') {
    $filename = "rankboost_backlinks_" . date('Y-m-d') . ".csv";
    $query = "SELECT b.*, c.name as campaign_name FROM backlinks b JOIN campaigns c ON c.id = b.campaign_id ORDER BY b.created_at DESC";
    $headers = ['ID', 'Campaign', 'Source Name', 'Source URL', 'Target URL', 'Anchor', 'Type', 'Status', 'DA', 'Submitted At'];
} elseif ($type === 'outreach') {
    $filename = "rankboost_outreach_" . date('Y-m-d') . ".csv";
    $query = "SELECT o.*, c.name as campaign_name FROM outreach o JOIN campaigns c ON c.id = o.campaign_id ORDER BY o.created_at DESC";
    $headers = ['ID', 'Campaign', 'Prospect URL', 'Prospect Name', 'Email', 'Type', 'Status', 'Follow-up Date', 'Created At'];
} else {
    die("Invalid export type");
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');
fputcsv($output, $headers);

$result = $db->query($query);
while ($row = $result->fetch_assoc()) {
    if ($type === 'backlinks') {
        $line = [
            $row['id'], $row['campaign_name'], $row['source_name'], $row['source_url'], 
            $row['target_url'], $row['anchor_text'], $row['type'], $row['status'], 
            $row['da'], $row['submitted_at']
        ];
    } else {
        $line = [
            $row['id'], $row['campaign_name'], $row['prospect_url'], $row['prospect_name'], 
            $row['contact_email'], $row['type'], $row['status'], $row['follow_up_date'], 
            $row['created_at']
        ];
    }
    fputcsv($output, $line);
}
fclose($output);
exit;
