<?php
// Database connection details
$host = "localhost";
$user = "root";
$password = "";
$dbname = "rock_concert_db";
$dsn = "mysql:host={$host};dbname={$dbname}";

try {
    // Establishing PDO connection
    $pdo = new PDO($dsn, $user, $password);
    
    // Set PHP timezone to Philippine Standard Time
    $pdo->exec("SET time_zone = '+08:00';");
    
    // Set error mode to exception for easier debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
