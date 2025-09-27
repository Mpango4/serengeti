<?php
// admin/ajax/config.php

$db_host = "localhost";
$db_name = "hms";
$db_user = "root";
$db_pass = "";

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // For debugging only (hide message in production)
    die("Database connection failed: " . $e->getMessage());
}
?>
