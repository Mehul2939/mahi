<?php
// ============================
// Database Configuration
// ============================

$host = "localhost";
$dbname = "bulkbymahi";
$username = "root";
$password = "";   // XAMPP default
$port = 3306;     // agar tumhara MySQL port alag ho to change karo

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // PDO error mode set
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
