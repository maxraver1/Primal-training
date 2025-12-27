<?php
require_once 'app/Config/Database.php';

$database = new Database();
$db = $database->connect();

if ($db) {
    try {
        $db->exec("UPDATE coaches SET profile_image = 'coach_marcus.png' WHERE profile_image = 'coach_marcus.jpg'");
        $db->exec("UPDATE coaches SET profile_image = 'coach_elena.png' WHERE profile_image = 'coach_elena.jpg'");
        echo "✅ Coaches image extensions updated to .png in database.\n";
    } catch (PDOException $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}
