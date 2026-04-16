<?php
/**
 * Programmatic SEO Router
 * Handles virtual URLs for the Auto Parts Engine
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$url = $_GET['url'] ?? '';
$url = trim($url, '/');

if (empty($url)) {
    include __DIR__ . '/index.php';
    exit;
}

// 1. Basic Routing for Programmatic Pages
// Pattern: {brand}-{model}-{part}-for-sale-{location}
$pattern_sale = '/^([a-z0-9-]+)-([a-z0-9-]+)-([a-z0-9-]+)-for-sale-([a-z0-9-]+)$/i';

// 2. Comparison Routing
// Pattern: {brand1}-{model1}-vs-{brand2}-{model2}-{part}
$pattern_vs   = '/^([a-z0-9-]+)-([a-z0-9-]+)-vs-([a-z0-9-]+)-([a-z0-9-]+)-([a-z0-9-]+)$/i';

// 3. Buyer Guide Routing
// Pattern: best-{part}-for-{brand}-{model}
$pattern_best = '/^best-([a-z0-9-]+)-for-([a-z0-9-]+)-([a-z0-9-]+)$/i';

$db = Database::getInstance()->getConnection();

// --- HANDLE SALES ROUTE ---
if (preg_match($pattern_sale, $url, $matches)) {
    $brand_slug = $matches[1];
    $model_slug = $matches[2];
    $part_slug  = $matches[3];
    $loc_slug   = $matches[4];

    $brand = $db->query("SELECT * FROM brands WHERE slug = '" . $db->real_escape_string($brand_slug) . "'")->fetch_assoc();
    $part  = $db->query("SELECT * FROM parts WHERE slug = '" . $db->real_escape_string($part_slug) . "'")->fetch_assoc();
    $state = $db->query("SELECT * FROM locations_states WHERE slug = '" . $db->real_escape_string($loc_slug) . "'")->fetch_assoc();
    $city  = !$state ? $db->query("SELECT * FROM locations_cities WHERE slug = '" . $db->real_escape_string($loc_slug) . "'")->fetch_assoc() : null;

    if ($brand && $part && ($state || $city)) {
        $active_brand = $brand;
        $active_part  = $part;
        $active_loc   = $state ?: $city;
        $is_state     = (bool)$state;
        include __DIR__ . '/pages/p_seo_template.php';
        exit;
    }
}

// --- HANDLE VS ROUTE ---
if (preg_match($pattern_vs, $url, $matches)) {
    $brand1_slug = $matches[1];
    $model1_slug = $matches[2];
    $brand2_slug = $matches[3];
    $model2_slug = $matches[4];
    $part_slug   = $matches[5];

    $brand1 = $db->query("SELECT * FROM brands WHERE slug = '" . $db->real_escape_string($brand1_slug) . "'")->fetch_assoc();
    $brand2 = $db->query("SELECT * FROM brands WHERE slug = '" . $db->real_escape_string($brand2_slug) . "'")->fetch_assoc();
    
    // Try primary match for part
    $part = $db->query("SELECT * FROM parts WHERE slug = '" . $db->real_escape_string($part_slug) . "'")->fetch_assoc();
    // Fallback if plural (e.g. engines -> engine)
    if (!$part && substr($part_slug, -1) === 's') {
        $singular = rtrim($part_slug, 's');
        $part = $db->query("SELECT * FROM parts WHERE slug = '" . $db->real_escape_string($singular) . "'")->fetch_assoc();
    }

    if ($brand1 && $brand2 && $part) {
        $comp_brand1 = $brand1;
        $comp_brand2 = $brand2;
        $active_part = $part;
        $model1_name = ucwords(str_replace('-', ' ', $model1_slug));
        $model2_name = ucwords(str_replace('-', ' ', $model2_slug));
        
        $pageTitle = "$brand1[name] $model1_name vs $brand2[name] $model2_name $part[name] Comparison";
        include __DIR__ . '/pages/comparison_template.php';
        exit;
    }
}

// --- HANDLE BEST ROUTE ---
if (preg_match($pattern_best, $url, $matches)) {
    $part_slug  = $matches[1];
    $brand_slug = $matches[2];
    $model_slug = $matches[3];

    $brand = $db->query("SELECT * FROM brands WHERE slug = '" . $db->real_escape_string($brand_slug) . "'")->fetch_assoc();
    $part  = $db->query("SELECT * FROM parts WHERE slug = '" . $db->real_escape_string($part_slug) . "'")->fetch_assoc();

    if ($brand && $part) {
        $active_brand = $brand;
        $active_part  = $part;
        $model_name   = ucwords(str_replace('-', ' ', $model_slug));
        
        $pageTitle = "Buyer's Guide: Best $part[name] for $brand[name] $model_name";
        include __DIR__ . '/pages/guide_template.php';
        exit;
    }
}

// --- HANDLE REPLACEMENT COST ROUTE ---
// Pattern: replacement-cost-for-{brand}-{model}-{part}
if (preg_match('/^replacement-cost-for-([a-z0-9-]+)-([a-z0-9-]+)-([a-z0-9-]+)$/i', $url, $matches)) {
    $brand_slug = $matches[1];
    $model_slug = $matches[2];
    $part_slug  = $matches[3];

    $brand = $db->query("SELECT * FROM brands WHERE slug = '" . $db->real_escape_string($brand_slug) . "'")->fetch_assoc();
    $part  = $db->query("SELECT * FROM parts WHERE slug = '" . $db->real_escape_string($part_slug) . "'")->fetch_assoc();

    if ($brand && $part) {
        $active_brand = $brand;
        $active_part  = $part;
        $model_slug   = $model_slug; // Re-using variable
        include __DIR__ . '/pages/blog_template.php';
        exit;
    }
}

// 4. Fallback to standard pages or 404
if (file_exists(__DIR__ . '/pages/' . $url . '.php') && strpos($url, '..') === false) {
    include __DIR__ . '/pages/' . $url . '.php';
} else {
    http_response_code(404);
    include __DIR__ . '/pages/404.php';
}
