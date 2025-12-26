<?php
require_once "../includes/config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request");
}

// --------------------
// Get & sanitize data
// --------------------
$name     = trim($_POST['name'] ?? '');
$contact  = trim($_POST['contact'] ?? '');
$address  = trim($_POST['address'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';
$type     = $_POST['type'] ?? 'individual';

// --------------------
// Validation
// --------------------
if ($name === "" || $contact === "" || $address === "" || $password === "" || $confirm === "") {
    die("All fields are required");
}

if ($password !== $confirm) {
    die("Password and Confirm Password do not match");
}

if (!in_array($type, ['individual', 'reseller'])) {
    die("Invalid user type");
}

// --------------------
// Check duplicate contact
// --------------------
$check = $conn->prepare("SELECT id FROM users WHERE contact = ?");
$check->execute([$contact]);

if ($check->rowCount() > 0) {
    die("This contact number is already registered");
}

// --------------------
// Password hash
// --------------------
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// --------------------
// Insert user
// --------------------
$sql = "INSERT INTO users (name, contact, address, password, type)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt->execute([$name, $contact, $address, $hashedPassword, $type])) {
    echo "<script>
            alert('Registration successful! Please login.');
            window.location.href = 'login.html';
          </script>";
} else {
    echo "Registration failed. Try again.";
}
