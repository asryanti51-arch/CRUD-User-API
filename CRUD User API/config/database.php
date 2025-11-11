<?php
$host = "localhost";
$db_name = "crud";
$username = "root";
$password = "Assryy020804@!";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die(json_encode([
        "success" => false,
        "message" => "Koneksi gagal: " . $e->getMessage()
    ]));
}
?>
