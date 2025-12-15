<?php
// db_config.php - Database configuration and PDO connection

try {
    $pdo = new PDO('mysql:host=localhost;dbname=travel_company', 'root', ''); 
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Connection failed: ' . htmlspecialchars($e->getMessage()));
}
?>