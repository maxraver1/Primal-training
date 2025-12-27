<?php
require_once 'app/Config/Database.php';

$database = new Database();
$db = $database->connect();

if ($db) {
    try {
        $stmt = $db->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "Table: users\n";
        foreach ($columns as $column) {
            echo "Field: {$column['Field']} - Type: {$column['Type']}\n";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
