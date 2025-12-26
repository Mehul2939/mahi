<?php
session_start();
include "../../includes/config.php"; // DB connection
include "./navbar/reseller-navbar.php";

// Redirect if not logged in as reseller
if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'reseller') {
    header("Location: ../login.php");
    exit;
}

// Handle form submission
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $confirm_password = $_POST['confirm_password'];

    if ($_POST['password'] !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, contact, address, password, type, credit, status) VALUES (?, ?, ?, ?, 'individual', 50, 'active')");
        if ($stmt->execute([$name, $contact, $address, $password])) {
            $user_id = $conn->lastInsertId();

            // Link with reseller
            $stmt2 = $conn->prepare("INSERT INTO reseller_users (reseller_id, user_id) VALUES (?, ?)");
            $stmt2->execute([$_SESSION['user_id'], $user_id]);

            $message = "User created successfully!";
        } else {
            $message = "Error: Contact may already exist!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create User</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; }
.card { border-radius: 1rem; }
</style>
</head>
<body>
<div class="container mt-4">
  <div class="card shadow p-4">
    <h3>Create New User</h3>
    <?php if($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Contact Number</label>
        <input type="text" name="contact" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Create User</button>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
