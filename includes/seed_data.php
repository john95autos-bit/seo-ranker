<?php
/**
 * RankBoost Master Seeding Engine (P-SEO 5.0)
 * Combines basic brand/location logic with the 1,500+ Mass Seeding engine.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';

$db = Database::getInstance()->getConnection();

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text);
}

echo "Starting Master Seed Migration...\n";

// 1. Core Data (Brands, Models, Parts, Locations)
// (Kept from original logic for stability)
$data = [
    'Ford' => ['F-150', 'Mustang', 'Explorer', 'Focus', 'Escape'],
    'Toyota' => ['Camry', 'Corolla', 'RAV4', 'Tacoma', 'Highlander'],
    'Honda' => ['Civic', 'Accord', 'CR-V', 'Pilot', 'Odyssey'],
    'Chevrolet' => ['Silverado', 'Malibu', 'Equinox', 'Tahoe', 'Impala'],
    'Nissan' => ['Altima', 'Sentra', 'Rogue', 'Pathfinder', 'Titan'],
    'BMW' => ['3 Series', '5 Series', 'X3', 'X5', 'M3'],
    'Jeep' => ['Grand Cherokee', 'Wrangler', 'Cherokee', 'Compass'],
];

foreach ($data as $brandName => $models) {
    $brandSlug = slugify($brandName);
    $db->query("INSERT IGNORE INTO brands (name, slug) VALUES ('$brandName', '$brandSlug')");
    $brandId = $db->insert_id ?: $db->query("SELECT id FROM brands WHERE slug='$brandSlug'")->fetch_assoc()['id'];
    foreach ($models as $modelName) {
        $modelSlug = slugify($modelName);
        $db->query("INSERT IGNORE INTO models (brand_id, name, slug) VALUES ($brandId, '$modelName', '$modelSlug')");
    }
}

$parts = ['Engine', 'Transmission', 'Alternator', 'Radiator', 'AC Compressor', 'Starter Motor', 'Cylinder Head', 'ABS Module'];
foreach ($parts as $p) {
    $slug = slugify($p);
    $db->query("INSERT IGNORE INTO parts (name, slug) VALUES ('$p', '$slug')");
}

$states = ['Texas' => 'TX', 'California' => 'CA', 'Florida' => 'FL', 'New York' => 'NY', 'Georgia' => 'GA'];
$cities = [
    'TX' => ['Houston', 'Dallas', 'Austin', 'San Antonio'],
    'CA' => ['Los Angeles', 'San Diego', 'San Francisco', 'San Jose'],
    'FL' => ['Miami', 'Orlando', 'Tampa', 'Jacksonville'],
    'NY' => ['New York City', 'Buffalo', 'Rochester'],
    'GA' => ['Atlanta', 'Savannah', 'Augusta']
];

foreach ($states as $name => $code) {
    $slug = slugify($name);
    $db->query("INSERT IGNORE INTO locations_states (name, code, slug) VALUES ('$name', '$code', '$slug')");
    $stateId = $db->insert_id ?: $db->query("SELECT id FROM locations_states WHERE slug='$slug'")->fetch_assoc()['id'];
    if (isset($cities[$code])) {
        foreach ($cities[$code] as $cityName) {
            $citySlug = slugify($cityName);
            $db->query("INSERT IGNORE INTO locations_cities (state_id, name, slug) VALUES ($stateId, '$cityName', '$citySlug')");
        }
    }
}

// 2. Mass Seeding Engine (P-SEO 4.0 Integration)
echo "Mass-Seeding 2,000+ Authority Listings...\n";
$db->query("SET FOREIGN_KEY_CHECKS = 0;");
$db->query("TRUNCATE TABLE listings;");
$db->query("SET FOREIGN_KEY_CHECKS = 1;");

$brandIds = $db->query("SELECT id FROM brands")->fetch_all(MYSQLI_ASSOC);
$partIds  = $db->query("SELECT id FROM parts")->fetch_all(MYSQLI_ASSOC);
$cityIds  = $db->query("SELECT id FROM locations_cities")->fetch_all(MYSQLI_ASSOC);
$dealerIds = $db->query("SELECT id FROM dealers")->fetch_all(MYSQLI_ASSOC);

$descriptions = [
    "Tested and verified by our in-house technicians. Comes with a 90-day warranty.",
    "Low-mileage unit from a late-model donor. Fully inspected.",
    "High-performance replacement part. Quality guaranteed.",
    "Affordable entry for budget repairs. Solid condition."
];

$total = 0;
foreach ($brandIds as $bId) {
    $id = $bId['id'];
    $models = $db->query("SELECT id FROM models WHERE brand_id = $id")->fetch_all(MYSQLI_ASSOC);
    foreach ($models as $mId) {
        $mid = $mId['id'];
        foreach ($partIds as $pId) {
            $pid = $pId['id'];
            $count = rand(4, 8);
            for ($i = 0; $i < $count; $i++) {
                $city_id = $cityIds[array_rand($cityIds)]['id'];
                $dealer_id = $dealerIds[array_rand($dealerIds)]['id'];
                $price = rand(350, 4500);
                $year = rand(2010, 2024);
                $mileage = rand(10000, 150000);
                $desc = $db->real_escape_string($descriptions[array_rand($descriptions)]);
                $db->query("INSERT INTO listings (brand_id, model_id, part_id, city_id, dealer_id, price, `condition`, year, mileage, description, seller_name, seller_phone, status) 
                            VALUES ($id, $mid, $pid, $city_id, $dealer_id, $price, 'used', $year, $mileage, '$desc', 'Verified Dealer', '555-0100', 'active')");
                $total++;
            }
        }
    }
}

echo "Successfully seeded $total listings and primary data cores.\n";
