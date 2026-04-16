<?php
/**
 * Lead Marketplace API (v3.0 - Hardened Integrity)
 * Features: Atomic Transactions, Daily Rotating Fingerprints, Rate Limiting, Secure Masking.
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';

$db = Database::getInstance()->getConnection();

// --- 0. RATE LIMITING (Basic IP-based) ---
$ip = $_SERVER['REMOTE_ADDR'];
$rate_file = sys_get_temp_dir() . '/rl_' . md5($ip) . '.txt';
$last_request = @file_get_contents($rate_file);
$now = time();

if ($last_request && ($now - $last_request) < 2) { // Max 30 req/min (2s cooldown)
    http_response_code(429);
    echo json_encode(['status' => 'error', 'message' => 'Too many requests. Please wait.']);
    exit;
}
file_put_contents($rate_file, $now);

// --- 1. DATA COLLECTION ---
$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['listing_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid listing_id']);
    exit;
}

$listing_id = (int)$data['listing_id'];
$ua         = $_SERVER['HTTP_USER_AGENT'];
$referrer   = $_SERVER['HTTP_REFERER'] ?? '';

// --- 2. BOT PROTECTION ---
$ua_low = strtolower($ua);
if (empty($ua) || preg_match('/bot|crawl|spider|wget|curl|lighthouse/i', $ua_low)) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Automated traffic denied']);
    exit;
}

// --- 3. DAILY ROTATING FINGERPRINT ---
$fingerprint = md5($ip . $ua . date('Y-m-d'));

// --- 4. ATOMIC TRANSACTION START ---
$db->begin_transaction();

try {
    // A. FETCH LISTING & DEALER (Lock for update for billing safety)
    $listingQuery = "SELECT l.seller_phone, l.dealer_id, d.balance, d.company_name 
                     FROM listings l
                     JOIN dealers d ON l.dealer_id = d.id
                     WHERE l.id = $listing_id FOR UPDATE";
    $listing = $db->query($listingQuery)->fetch_assoc();

    if (!$listing) throw new Exception("Listing or Dealer not found.");

    $dealer_id = (int)$listing['dealer_id'];
    $balance   = (float)$listing['balance'];
    $masked    = substr($listing['seller_phone'], 0, 8) . "XXX-XXXX"; // e.g., +1-555-XXX-XXXX

    // B. CHECK UNIQUENESS
    $check_sql = "SELECT id FROM leads 
                  WHERE listing_id = $listing_id 
                  AND fingerprint = '$fingerprint' 
                  AND date_day = CURRENT_DATE";
    $check_res = $db->query($check_sql);
    $is_unique = ($check_res && $check_res->num_rows == 0) ? 1 : 0;
    
    $duplicate_reason = null;
    if (!$is_unique) $duplicate_reason = "Daily Duplicate Fingerprint";

    // C. BILLING SAFETY CHECK
    if ($is_unique && $balance < 2.50) {
        $db->rollback();
        echo json_encode([
            'status' => 'error', 
            'message' => 'Dealer Unavailable', 
            'code' => 'INSUFFICIENT_FUNDS'
        ]);
        exit;
    }

    // D. DEDUCT BALANCE
    if ($is_unique) {
        $db->query("UPDATE dealers SET balance = balance - 2.50 WHERE id = $dealer_id");
    }

    // E. PERSIST LEAD
    $stmt = $db->prepare("INSERT INTO leads (listing_id, dealer_id, user_ip, fingerprint, user_agent, referrer, is_unique, duplicate_reason, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'new')");
    $stmt->bind_param("iissssis", $listing_id, $dealer_id, $ip, $fingerprint, $ua, $referrer, $is_unique, $duplicate_reason);
    $stmt->execute();

    // F. COMMIT TRANSACTION
    $db->commit();

    echo json_encode([
        'status'    => 'success',
        'is_unique' => (bool)$is_unique,
        'phone'     => $listing['seller_phone'],
        'masked'    => $masked,
        'cta'       => 'call_now'
    ]);

} catch (Exception $e) {
    $db->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
