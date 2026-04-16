<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

$db = Database::getInstance()->getConnection();

// 1. Create Users Table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'member',
    last_login DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($db->query($sql)) {
    echo "Users table created.\n";
} else {
    die("Error creating table: " . $db->error);
}

// 2. Insert Default Admin
$username = 'admin';
$password = 'admin123';
$email = 'admin@rankboost.com';
$hash = password_hash($password, PASSWORD_DEFAULT);

$check = $db->query("SELECT id FROM users WHERE username = '$username'");
if ($check->num_rows === 0) {
    if ($db->query("INSERT INTO users (username, email, password_hash, role) VALUES ('$username', '$email', '$hash', 'admin')")) {
        echo "Default admin user created (admin/admin123).\n";
    }
} else {
    echo "Admin user already exists.\n";
}
