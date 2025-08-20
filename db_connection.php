<?php
// db_connection.php
$host = "localhost";
$dbname = "jobsphere_db";
$username = "jobsphere_user";
$password = "Shashank@4857A";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>