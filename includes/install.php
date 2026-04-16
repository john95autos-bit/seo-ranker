<?php
require_once dirname(__DIR__) . '/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db(DB_NAME);

$tables = [];

// Campaigns table
$tables[] = "CREATE TABLE IF NOT EXISTS `campaigns` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `website_url` VARCHAR(500) NOT NULL,
    `website_name` VARCHAR(255) NOT NULL,
    `website_desc` TEXT,
    `keywords` TEXT,
    `status` ENUM('active','paused','completed') DEFAULT 'active',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB";

// Backlinks table
$tables[] = "CREATE TABLE IF NOT EXISTS `backlinks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `campaign_id` INT NOT NULL,
    `source_url` VARCHAR(1000) NOT NULL,
    `source_name` VARCHAR(255),
    `target_url` VARCHAR(500) NOT NULL,
    `anchor_text` VARCHAR(255),
    `type` ENUM('directory','web20','social','forum','qa','citation','other') DEFAULT 'other',
    `status` ENUM('pending','submitted','approved','live','rejected','dead') DEFAULT 'pending',
    `da` INT DEFAULT 0,
    `notes` TEXT,
    `submitted_at` DATETIME,
    `last_checked` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`campaign_id`) REFERENCES `campaigns`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB";

// Directories table (master list)
$tables[] = "CREATE TABLE IF NOT EXISTS `directories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `url` VARCHAR(500) NOT NULL,
    `category` VARCHAR(100),
    `da` INT DEFAULT 0,
    `is_free` TINYINT(1) DEFAULT 1,
    `requires_reciprocal` TINYINT(1) DEFAULT 0,
    `submit_url` VARCHAR(500),
    `notes` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB";

// Web2.0 platforms table
$tables[] = "CREATE TABLE IF NOT EXISTS `web20_platforms` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `url` VARCHAR(255) NOT NULL,
    `register_url` VARCHAR(255),
    `da` INT DEFAULT 0,
    `link_type` ENUM('dofollow','nofollow','mixed') DEFAULT 'dofollow',
    `notes` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB";

// Outreach table
$tables[] = "CREATE TABLE IF NOT EXISTS `outreach` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `campaign_id` INT NOT NULL,
    `prospect_url` VARCHAR(500) NOT NULL,
    `prospect_name` VARCHAR(255),
    `contact_email` VARCHAR(255),
    `type` ENUM('guest_post','broken_link','resource_page','partnership') DEFAULT 'guest_post',
    `status` ENUM('prospect','contacted','replied','accepted','rejected','published') DEFAULT 'prospect',
    `notes` TEXT,
    `follow_up_date` DATE,
    `contacted_at` DATETIME,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`campaign_id`) REFERENCES `campaigns`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB";

// Settings table
$tables[] = "CREATE TABLE IF NOT EXISTS `settings` (
    `name` VARCHAR(100) PRIMARY KEY,
    `value` TEXT
) ENGINE=InnoDB";

foreach ($tables as $sql) {
    if (!$conn->query($sql)) {
        die("Error creating table: " . $conn->error . "<br>SQL: $sql");
    }
}

// Insert default directories (high DA, legitimate)
$directories = [
    // General Directories
    ['DMOZ Alternative - Curlie', 'https://curlie.org', 'general', 90, 1, 0, 'https://curlie.org/add.html'],
    ['Best of the Web', 'https://botw.org', 'general', 68, 0, 0, 'https://botw.org/submit/'],
    ['AboutUs', 'https://aboutus.com', 'general', 55, 1, 0, 'https://aboutus.com'],
    ['Jasmine Directory', 'https://www.jasminedirectory.com', 'general', 40, 1, 0, 'https://www.jasminedirectory.com/submit-url.php'],
    ['Directory World', 'https://www.directory-world.com', 'general', 35, 1, 0, 'https://www.directory-world.com/add_url.php'],
    ['Alive Directory', 'https://www.alivedirectory.com', 'general', 38, 1, 0, 'https://www.alivedirectory.com/add_url.php'],
    ['Family Friendly Sites', 'https://www.familyfriendlysites.com', 'general', 30, 1, 0, 'https://www.familyfriendlysites.com/add_url.php'],
    ['SoMuch.com', 'https://www.somuch.com', 'general', 52, 1, 0, 'https://www.somuch.com/submit-links/'],
    ['A-1 Web Directory', 'https://www.a1webdirectory.org', 'general', 42, 1, 0, 'https://www.a1webdirectory.org/submit/'],
    ['Directory Critic', 'https://www.directorycritic.com', 'general', 36, 1, 0, 'https://www.directorycritic.com/submit-url.php'],

    // Business Directories
    ['Google Business Profile', 'https://business.google.com', 'business', 100, 1, 0, 'https://business.google.com/create'],
    ['Bing Places', 'https://www.bingplaces.com', 'business', 95, 1, 0, 'https://www.bingplaces.com'],
    ['Yelp', 'https://www.yelp.com', 'business', 93, 1, 0, 'https://biz.yelp.com/signup'],
    ['Yellow Pages', 'https://www.yellowpages.com', 'business', 91, 1, 0, 'https://www.yellowpages.com/add-listing'],
    ['Foursquare', 'https://foursquare.com', 'business', 88, 1, 0, 'https://foursquare.com/add-place'],
    ['Manta', 'https://www.manta.com', 'business', 79, 1, 0, 'https://www.manta.com/claim'],
    ['Hotfrog', 'https://www.hotfrog.com', 'business', 72, 1, 0, 'https://www.hotfrog.com/AddBusiness.aspx'],
    ['Cylex', 'https://www.cylex.us.com', 'business', 65, 1, 0, 'https://www.cylex.us.com/free-registration.html'],
    ['Brownbook', 'https://www.brownbook.net', 'business', 62, 1, 0, 'https://www.brownbook.net/add-business/'],
    ['n49', 'https://www.n49.com', 'business', 55, 1, 0, 'https://www.n49.com/business/add/'],
    ['MerchantCircle', 'https://www.merchantcircle.com', 'business', 70, 1, 0, 'https://www.merchantcircle.com/signup'],
    ['Tupalo', 'https://tupalo.com', 'business', 53, 1, 0, 'https://tupalo.com/en/users/sign_up'],
    ['2FindLocal', 'https://www.2findlocal.com', 'business', 56, 1, 0, 'https://www.2findlocal.com/Set/AddABusiness'],
    ['EZlocal', 'https://ezlocal.com', 'business', 52, 1, 0, 'https://ezlocal.com/free-listing'],

    // Ecommerce Specific
    ['Shopify Community', 'https://community.shopify.com', 'ecommerce', 93, 1, 0, 'https://community.shopify.com'],
    ['Google Shopping', 'https://shopping.google.com', 'ecommerce', 100, 1, 0, 'https://merchants.google.com'],
    ['PriceGrabber', 'https://www.pricegrabber.com', 'ecommerce', 76, 0, 0, 'https://www.pricegrabber.com'],
    ['Nextag', 'https://www.nextag.com', 'ecommerce', 72, 0, 0, 'https://www.nextag.com'],
    ['Shopping.com', 'https://www.shopping.com', 'ecommerce', 80, 0, 0, 'https://www.shopping.com'],
    ['Become', 'https://www.become.com', 'ecommerce', 68, 0, 0, 'https://www.become.com'],

    // Social Bookmarking (White-hat)
    ['Reddit', 'https://www.reddit.com', 'social', 96, 1, 0, 'https://www.reddit.com/submit'],
    ['Mix.com', 'https://mix.com', 'social', 77, 1, 0, 'https://mix.com'],
    ['Digg', 'https://digg.com', 'social', 92, 1, 0, 'https://digg.com'],
    ['Scoop.it', 'https://www.scoop.it', 'social', 78, 1, 0, 'https://www.scoop.it'],
    ['Pearltrees', 'https://www.pearltrees.com', 'social', 72, 1, 0, 'https://www.pearltrees.com'],
    ['Flipboard', 'https://flipboard.com', 'social', 91, 1, 0, 'https://flipboard.com'],

    // Article/Content Directories
    ['Medium', 'https://medium.com', 'article', 96, 1, 0, 'https://medium.com/new-story'],
    ['EzineArticles', 'https://ezinearticles.com', 'article', 88, 1, 0, 'https://ezinearticles.com/submit/'],
    ['Hubpages', 'https://hubpages.com', 'article', 80, 1, 0, 'https://hubpages.com/hubs/new'],
    ['Vocal Media', 'https://vocal.media', 'article', 71, 1, 0, 'https://vocal.media'],
    ['Articlebiz', 'https://www.articlebiz.com', 'article', 52, 1, 0, 'https://www.articlebiz.com/submit/'],

    // Q&A Platforms
    ['Quora', 'https://www.quora.com', 'qa', 93, 1, 0, 'https://www.quora.com'],
    ['Stack Exchange', 'https://stackexchange.com', 'qa', 95, 1, 0, 'https://stackexchange.com'],
    ['Yahoo Answers (archive)', 'https://answers.yahoo.com', 'qa', 95, 1, 0, null],
];

$stmt = $conn->prepare("INSERT IGNORE INTO `directories` (`name`, `url`, `category`, `da`, `is_free`, `requires_reciprocal`, `submit_url`) VALUES (?,?,?,?,?,?,?)");
foreach ($directories as $d) {
    $stmt->bind_param("sssiiis", $d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $d[6]);
    $stmt->execute();
}

// Insert Web 2.0 platforms
$web20 = [
    ['WordPress.com', 'https://wordpress.com', 'https://wordpress.com/start/', 97, 'mixed'],
    ['Blogger', 'https://blogger.com', 'https://www.blogger.com/blog/create', 99, 'dofollow'],
    ['Tumblr', 'https://www.tumblr.com', 'https://www.tumblr.com/register', 90, 'nofollow'],
    ['Medium', 'https://medium.com', 'https://medium.com/m/signin', 96, 'nofollow'],
    ['Weebly', 'https://www.weebly.com', 'https://www.weebly.com/signup', 93, 'dofollow'],
    ['Wix', 'https://www.wix.com', 'https://users.wix.com/signin', 95, 'dofollow'],
    ['Squarespace', 'https://www.squarespace.com', 'https://account.squarespace.com/register', 94, 'dofollow'],
    ['LiveJournal', 'https://www.livejournal.com', 'https://www.livejournal.com/create/', 82, 'dofollow'],
    ['Jimdo', 'https://www.jimdo.com', 'https://www.jimdo.com', 82, 'dofollow'],
    ['Yola', 'https://www.yola.com', 'https://www.yola.com/get-started', 75, 'dofollow'],
    ['Webnode', 'https://www.webnode.com', 'https://www.webnode.com/register/', 74, 'dofollow'],
    ['Pen.io', 'https://pen.io', 'https://pen.io', 52, 'dofollow'],
    ['Strikingly', 'https://www.strikingly.com', 'https://www.strikingly.com', 77, 'dofollow'],
];

$stmt2 = $conn->prepare("INSERT IGNORE INTO `web20_platforms` (`name`, `url`, `register_url`, `da`, `link_type`) VALUES (?,?,?,?,?)");
foreach ($web20 as $w) {
    $stmt2->bind_param("sssis", $w[0], $w[1], $w[2], $w[3], $w[4]);
    $stmt2->execute();
}

echo "<h2 style='font-family:sans-serif;color:green;'>Installation Complete!</h2>";
echo "<p style='font-family:sans-serif;'>Database <strong>" . DB_NAME . "</strong> created with all tables and seed data.</p>";
echo "<p style='font-family:sans-serif;'><a href='../index.php'>Go to Dashboard &rarr;</a></p>";

$conn->close();
