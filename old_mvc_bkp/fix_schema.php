<?php
require_once 'app/Config/Database.php';

$database = new Database();
$db = $database->connect();

if ($db) {
    try {
        echo "Updating 'users' table schema...\n";

        // Drop existing to ensure fresh start with correct columns
        $db->exec("DROP TABLE IF EXISTS programs");
        $db->exec("DROP TABLE IF EXISTS coaches");
        $db->exec("DROP TABLE IF EXISTS users");

        // Recreate Users Table with CORRECT columns
        $db->exec("CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('trainee', 'coach', 'admin') DEFAULT 'trainee',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        echo "Users table updated (first_name, last_name, role added).\n";

        // Recreate Coaches Profiles
        $db->exec("CREATE TABLE coaches (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            specialty VARCHAR(100),
            experience_years INT,
            bio TEXT,
            profile_image VARCHAR(255),
            philosophy TEXT,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        echo "Coaches table ready.\n";

        // Recreate Training Programs
        $db->exec("CREATE TABLE programs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            coach_id INT NOT NULL,
            title VARCHAR(100) NOT NULL,
            description TEXT,
            level ENUM('beginner', 'intermediate', 'advanced'),
            price DECIMAL(10, 2),
            FOREIGN KEY (coach_id) REFERENCES coaches(id) ON DELETE CASCADE
        )");
        echo "Programs table ready.\n";

        echo "\nSchema repair complete! 🚀";

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
