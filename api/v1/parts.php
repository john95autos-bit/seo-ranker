<?php
/**
 * Auto Parts API v1
 * Returns listings based on brand, model, part, and location
 */
header("Content-Type: application/json");
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/db.php';

$apiKey = $_GET['api_key'] ?? '';
if (empty($apiKey)) {
    http_response_code(401);
    echo json_encode(['error' => 'API Key is required']);
    exit;
}

$db = Database::getInstance()->getConnection();

// Validate API Key
$stmt = $db->prepare("SELECT id, usage_count FROM api_subscriptions WHERE api_key = ? AND status = 'active' LIMIT 1");
$stmt->bind_param("s", $apiKey);
$stmt->execute();
$res = $stmt->get_result();
$sub = $res->fetch_assoc();

if (!$sub) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid or revoked API Key']);
    exit;
}

// Update Usage
$db->query("UPDATE api_subscriptions SET usage_count = usage_count + 1 WHERE id = " . $sub['id']);

// Parse search params
$brandSlug = $_GET['brand'] ?? '';
$modelSlug = $_GET['model'] ?? '';
$partSlug  = $_GET['part'] ?? '';
$locSlug   = $_GET['location'] ?? '';

$where = ["l.status = 'active'"];
if ($brandSlug) {
    $where[] = "b.slug = '" . $db->real_escape_string($brandSlug) . "'";
}
if ($modelSlug) {
    $where[] = "m.slug = '" . $db->real_escape_string($modelSlug) . "'";
}
if ($partSlug) {
    $where[] = "p.slug = '" . $db->real_escape_string($partSlug) . "'";
}
if ($locSlug) {
    $where[] = "(c.slug = '" . $db->real_escape_string($locSlug) . "' OR s.slug = '" . $db->real_escape_string($locSlug) . "')";
}

$whereSql = implode(" AND ", $where);

$sql = "SELECT l.*, b.name as brand_name, m.name as model_name, p.name as part_name, c.name as city_name, s.name as state_name
        FROM listings l
        JOIN brands b ON l.brand_id = b.id
        JOIN models m ON l.model_id = m.id
        JOIN parts p ON l.part_id = p.id
        JOIN locations_cities c ON l.city_id = c.id
        JOIN locations_states s ON c.state_id = s.id
        WHERE $whereSql
        ORDER BY l.created_at DESC
        LIMIT 50";

$results = $db->query($sql)->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'success' => true,
    'count'   => count($results),
    'data'    => $results
]);
