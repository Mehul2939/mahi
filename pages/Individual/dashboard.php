<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'individual') {
    header("Location: login.php");
    exit;
}

// Disable cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Individual Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body { background: #f4f6f9; }
    .card { border-radius: 15px; }
  </style>
</head>
<body>

<!-- Include Navbar -->
<?php include "./Individual-navbar/navbar.php"; ?>

<div class="container mt-4">
  <h3>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h3>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card shadow p-3 text-center">
        <h5>Your Credit</h5>
        <h2 class="text-success"><?= $_SESSION['credit'] ?></h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow p-3 text-center">
        <h5>Account Type</h5>
        <h4 class="text-info">Individual</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow p-3 text-center">
        <h5>Status</h5>
        <h4 class="text-success">Active</h4>
      </div>
    </div>
  </div>

  <div class="card shadow mt-4 p-4">
    <h5>Quick Actions</h5>
    <hr>
    <a href="send-message.php" class="btn btn-primary me-2 mb-2">Send Message</a>
    <a href="message-history.php" class="btn btn-secondary mb-2">Message History</a>
    <a href="add-device.php" class="btn btn-success me-2 mb-2">Add Device</a>
    <a href="add-contact.php" class="btn btn-warning me-2 mb-2">Add Contact</a>
    <a href="make-template.php" class="btn btn-info me-2 mb-2">Make Template</a>
    <a href="generate-api.php" class="btn btn-dark mb-2">Generate API Key</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
