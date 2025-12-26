<?php
session_start();
include "../../includes/config.php"; // DB connection
include "./navbar/reseller-navbar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'reseller') {
    header("Location: login.php");
    exit;
}

// Disable cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Fetch reseller current credit from DB
$stmt_credit = $conn->prepare("SELECT credit FROM users WHERE id=?");
$stmt_credit->execute([$_SESSION['user_id']]);
$reseller_credit = $stmt_credit->fetchColumn();

// Count total users created by this reseller
$stmt_users = $conn->prepare("
    SELECT COUNT(*) FROM reseller_users WHERE reseller_id=?
");
$stmt_users->execute([$_SESSION['user_id']]);
$total_users = $stmt_users->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reseller Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background-color: #f8f9fa; min-height: 100vh; }
.card { border-radius: 1rem; transition: transform 0.2s, box-shadow 0.2s; }
.card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
.stats h6 { font-size: 0.9rem; font-weight: 500; color: #6c757d; }
.stats h3, .stats h5, .stats h4 { font-weight: 700; }
.actions .btn { border-radius: 50px; padding: 0.6rem 1.5rem; font-weight: 600; }
.welcome-text { margin-top: 20px; margin-bottom: 30px; }
</style>
</head>
<body>

<div class="container-fluid">
  <!-- Welcome Header -->
  <div class="row welcome-text">
    <div class="col-12">
      <h2 class="text-success">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
      <p class="text-muted">Here is your reseller overview.</p>
    </div>
  </div>

  <!-- Stats Cards -->
  <div class="row g-4">
    <div class="col-md-3">
      <div class="card shadow stats text-center p-3 bg-white">
        <h6>Your Credit</h6>
        <h3 class="text-success"><?= $reseller_credit ?></h3>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow stats text-center p-3 bg-white">
        <h6>Account Type</h6>
        <h5 class="text-info">Reseller</h5>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow stats text-center p-3 bg-white">
        <h6>Total Users</h6>
        <h4><?= $total_users ?></h4>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow stats text-center p-3 bg-white">
        <h6>Status</h6>
        <h5 class="text-success">Active</h5>
      </div>
    </div>
  </div>

  <!-- Action Buttons -->
  <div class="card shadow mt-5 p-4 bg-white">
    <h5 class="mb-3">Reseller Actions</h5>
    <hr>
    <div class="actions d-flex flex-wrap gap-3">
      <a href="./reseller-create-user.php" class="btn btn-success">Create User</a>
      <a href="./reseller-credit.php" class="btn btn-secondary">Credit History</a>
      <a href="./reseller-users-operations.php" class="btn btn-dark">Manage Users</a>
    </div>
  </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
