<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'seo_rankboost');

define('SITE_NAME', 'RankBoost SEO');
define('SITE_URL', 'http://localhost/ranking');

// Session Security Setup
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Global Auth Guard (Bypass for CLI scripts)
$isCli = (php_sapi_name() === 'cli');
$currentFile = basename($_SERVER['PHP_SELF'] ?? '');
$publicPages = ['login.php', 'router.php', 'sitemap.xml.php'];

if (!$isCli && !isset($_SESSION['user_id']) && !in_array($currentFile, $publicPages)) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

define('MY_WEBSITE_URL', '');     // Set your website URL here
define('MY_WEBSITE_NAME', '');    // Set your website name here
define('MY_WEBSITE_DESC', '');    // Set your website description here
define('MY_WEBSITE_KEYWORDS', ''); // Set your target keywords here
