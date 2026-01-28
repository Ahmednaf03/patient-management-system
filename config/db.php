<?php
define('BASE_URL', '/pms');   // because your URL is localhost/pms

$host = "localhost";
$dbname = "hospital_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo "Connected successfully <br>";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>