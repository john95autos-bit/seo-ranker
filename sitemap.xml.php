<?php
/**
 * Smart Dynamic XML Sitemap (P-SEO 4.0)
 * Filters out low-value pages (0 listings) to preserve crawl budget and authority.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

$db = Database::getInstance()->getConnection();
$baseUrl = rtrim(get_setting('site_url', SITE_URL), '/') . '/';

// 1. Core Pages (Marketing/Public oriented only)
$corePages = ['index.php'];
foreach ($corePages as $p) {
    echo '<url><loc>' . $baseUrl . $p . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
}

// 2. High-Value Programmatic Pages (Only those with 1+ listings)
// Strategy: SELECT only combinations that physically exist in the listings table
$high_value_sql = "
    SELECT DISTINCT b.slug as b_slug, m.slug as m_slug, p.slug as p_slug, s.slug as s_slug
    FROM listings l
    JOIN brands b ON l.brand_id = b.id
    JOIN models m ON l.model_id = m.id
    JOIN parts p ON l.part_id = p.id
    JOIN locations_cities c ON l.city_id = c.id
    JOIN locations_states s ON c.state_id = s.id
    WHERE l.status = 'active'
    LIMIT 5000";

$res = $db->query($high_value_sql);
while ($row = $res->fetch_assoc()) {
    $url = $baseUrl . $row['b_slug'] . '-' . $row['m_slug'] . '-' . $row['p_slug'] . '-for-sale-' . $row['s_slug'];
    echo '<url>';
    echo '<loc>' . $url . '</loc>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>0.8</priority>';
    echo '</url>';
}

// 3. Programmatic Guides (Replacement Costs)
$guide_sql = "
    SELECT DISTINCT b.slug as b_slug, m.slug as m_slug, p.slug as p_slug
    FROM listings l
    JOIN brands b ON l.brand_id = b.id
    JOIN models m ON l.model_id = m.id
    JOIN parts p ON l.part_id = p.id
    LIMIT 500";

$resG = $db->query($guide_sql);
while ($row = $resG->fetch_assoc()) {
    $url = $baseUrl . 'replacement-cost-for-' . $row['b_slug'] . '-' . $row['m_slug'] . '-' . $row['p_slug'];
    echo '<url><loc>' . $url . '</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>';
}

// 4. Expert Comparisons (Head-to-Head)
// We pair the top 2 models of each brand against each other for each part
$comp_sql = "
    SELECT b1.slug as b1, m1.slug as m1, b2.slug as b2, m2.slug as m2, p.slug as p
    FROM models m1
    JOIN brands b1 ON m1.brand_id = b1.id
    JOIN parts p
    JOIN models m2 ON m2.id != m1.id
    JOIN brands b2 ON m2.brand_id = b2.id
    WHERE b1.slug IN ('ford', 'toyota', 'honda') AND b2.slug IN ('chevrolet', 'nissan')
    LIMIT 300";

$resC = $db->query($comp_sql);
while ($row = $resC->fetch_assoc()) {
    $url = $baseUrl . $row['b1'] . '-' . $row['m1'] . '-vs-' . $row['b2'] . '-' . $row['m2'] . '-' . $row['p'];
    echo '<url><loc>' . $url . '</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';
}

echo '</urlset>';
