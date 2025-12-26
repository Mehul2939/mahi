<?php
session_start();
include "../../includes/config.php"; // DB connection
include "./navbar/reseller-navbar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'reseller') {
    header("Location: ../login.php");
    exit;
}

// Fetch credit history of users created by this reseller
$stmt = $conn->prepare("
    SELECT u.name AS user_name, c.type, c.amount, c.description, c.created_at
    FROM credits_history c
    JOIN users u ON c.user_id = u.id
    JOIN reseller_users r ON u.id = r.user_id
    WHERE r.reseller_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$credits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Credit History</title>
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
    <h3>Credit History</h3>
    <table class="table table-hover mt-3">
      <thead>
        <tr>
          <th>#</th>
          <th>User</th>
          <th>Type</th>
          <th>Amount</th>
          <th>Description</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($credits as $index => $credit): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($credit['user_name']) ?></td>
          <td><?= ucfirst($credit['type']) ?></td>
          <td><?= $credit['amount'] ?></td>
          <td><?= htmlspecialchars($credit['description']) ?></td>
          <td><?= $credit['created_at'] ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($credits)): ?>
        <tr><td colspan="6" class="text-center">No credit history found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
