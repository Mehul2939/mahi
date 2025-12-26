<?php
session_start();
require_once "../includes/config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request");
}

$contact  = trim($_POST['contact'] ?? '');
$password = $_POST['password'] ?? '';

if ($contact === "" || $password === "") {
    die("All fields are required");
}

// --------------------
// Fetch user
// --------------------
$stmt = $conn->prepare("SELECT * FROM users WHERE contact = ? LIMIT 1");
$stmt->execute([$contact]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Invalid contact or password");
}

// --------------------
// Check status
// --------------------
if ($user['status'] === 'block') {
    die("Your account is blocked. Contact admin.");
}

// --------------------
// Verify password
// --------------------
if (!password_verify($password, $user['password'])) {
    die("Invalid contact or password");
}

// --------------------
// Login success (session)
// --------------------
$_SESSION['user_id']   = $user['id'];
$_SESSION['name']      = $user['name'];
$_SESSION['contact']   = $user['contact'];
$_SESSION['type']      = $user['type'];
$_SESSION['credit']    = $user['credit'];

// --------------------
// Role based redirect
// --------------------
if ($user['type'] === 'reseller') {
    header("Location: ../pages/reseller/reseller-dashboard.php");
} else {
    header("Location: ../pages/Individual/dashboard.php");
}

exit;
