<?php
/**
 * P-SEO 4.0 Massive Seeding Engine (Fixed)
 * Generates 2,000+ realistic listings.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

$db = Database::getInstance()->getConnection();
$db->query("SET FOREIGN_KEY_CHECKS = 0;");
$db->query("TRUNCATE TABLE listings;");
$db->query("SET FOREIGN_KEY_CHECKS = 1;");

echo "Scaling Inventory to 2,000+ listings...\n";

// 1. Get IDs
$brandIds = $db->query("SELECT id FROM brands")->fetch_all(MYSQLI_ASSOC);
$partIds  = $db->query("SELECT id FROM parts")->fetch_all(MYSQLI_ASSOC);
$cityIds  = $db->query("SELECT id FROM locations_cities")->fetch_all(MYSQLI_ASSOC);
$dealerIds = $db->query("SELECT id FROM dealers")->fetch_all(MYSQLI_ASSOC);

$totalCreated = 0;
$descriptions = [
    "Tested and verified by our in-house technicians. Comes with a 90-day warranty.",
    "Low-mileage unit in excellent condition. Ships nationwide.",
    "OEM part pulled from a running vehicle. Quality guaranteed.",
    "Affordable replacement option. Fully inspected and ready to install.",
    "Premium quality used part. High performance and reliability."
];

$conditions = ['new', 'used', 'rebuilt'];

foreach ($brandIds as $bId) {
    $brand_id = $bId['id'];
    $models = $db->query("SELECT id FROM models WHERE brand_id = $brand_id")->fetch_all(MYSQLI_ASSOC);

    foreach ($models as $mId) {
        $model_id = $mId['id'];

        foreach ($partIds as $pId) {
            $part_id = $pId['id'];

            // Increase density for search authority
            $quantity = rand(4, 6);
            for ($i = 0; $i < $quantity; $i++) {
                $city_id = $cityIds[array_rand($cityIds)]['id'];
                $dealer_id = $dealerIds ? $dealerIds[array_rand($dealerIds)]['id'] : null;
                
                $price = rand(450, 4800);
                $mileage = rand(15000, 120000);
                $year = rand(2012, 2024);
                $desc = $db->real_escape_string($descriptions[array_rand($descriptions)]);
                $cond = $conditions[array_rand($conditions)];
                
                $sql = "INSERT INTO listings (`brand_id`, `model_id`, `part_id`, `city_id`, `dealer_id`, `price`, `mileage`, `year`, `description`, `condition`, `seller_name`, `seller_phone`, `status`, `impressions`) 
                        VALUES ($brand_id, $model_id, $part_id, $city_id, " . ($dealer_id ?: 'NULL') . ", $price, $mileage, $year, '$desc', '$cond', 'Verified Dealer', '555-0100', 'active', " . rand(10, 200) . ")";
                
                $db->query($sql);
                $totalCreated++;
            }
        }
    }
}

echo "Successfully injected $totalCreated high-authority listings!\n";
