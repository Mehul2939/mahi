<?php
session_start();
include "../../includes/config.php"; // DB connection
include "./navbar/reseller-navbar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'reseller') {
    header("Location: ../login.php");
    exit;
}

// Fetch users created by this reseller
$stmt = $conn->prepare("
    SELECT u.id, u.name, u.contact, u.credit, u.status, u.created_at
    FROM users u
    JOIN reseller_users r ON u.id = r.user_id
    WHERE r.reseller_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; }
.card { border-radius: 1rem; }
.table tbody tr { cursor: pointer; transition: background 0.2s; }
.table tbody tr:hover { background-color: #e9f7ef; }
</style>
</head>
<body>
<div class="container mt-4">
  <div class="card shadow p-4">
    <h3>Users Created by You</h3>
    <table class="table table-striped mt-3">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Contact</th>
          <th>Credit</th>
          <th>Status</th>
          <th>Created At</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $index => $user): ?>
        <tr onclick="window.location='./reseller-users-operations.php?user_id=<?= $user['id'] ?>'">
          <td><?= $index + 1 ?></td>
          <td><?= htmlspecialchars($user['name']) ?></td>
          <td><?= htmlspecialchars($user['contact']) ?></td>
          <td><?= $user['credit'] ?></td>
          <td>
            <?php if($user['status'] === 'active'): ?>
                <span class="badge bg-success">Active</span>
            <?php else: ?>
                <span class="badge bg-danger">Blocked</span>
            <?php endif; ?>
          </td>
          <td><?= $user['created_at'] ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($users)): ?>
        <tr><td colspan="6" class="text-center">No users created yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
