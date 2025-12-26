<?php
session_start();
include "../../includes/config.php"; // DB connection
include "./navbar/reseller-navbar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'reseller') {
    header("Location: ../login.php");
    exit;
}

// Fetch reseller credit
$stmt_credit = $conn->prepare("SELECT credit FROM users WHERE id=?");
$stmt_credit->execute([$_SESSION['user_id']]);
$reseller_credit = $stmt_credit->fetchColumn();

// Handle add credit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_credit'], $_POST['user_id'], $_POST['amount'])) {
    $user_id = intval($_POST['user_id']);
    $amount = intval($_POST['amount']);

    if ($amount > 0 && $amount <= $reseller_credit) {
        // Add credit to user
        $stmt = $conn->prepare("UPDATE users SET credit = credit + ? WHERE id=?");
        $stmt->execute([$amount, $user_id]);

        // Deduct from reseller
        $stmt2 = $conn->prepare("UPDATE users SET credit = credit - ? WHERE id=?");
        $stmt2->execute([$amount, $_SESSION['user_id']]);

        // Insert into credit history
        $stmt3 = $conn->prepare("INSERT INTO credits_history (user_id, type, amount, description) VALUES (?, 'add', ?, 'Added by reseller')");
        $stmt3->execute([$user_id, $amount]);

        header("Location: reseller-users-operations.php");
        exit;
    } else {
        $error = "Invalid amount or insufficient credit!";
    }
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
.table th, .table td { vertical-align: middle; }
.table tbody tr:hover { background: #e9f7ef; cursor: pointer; }
</style>
</head>
<body>
<div class="container mt-4">

  <div class="d-flex justify-content-between mb-3">
    <h3>Users Created by You</h3>
    <h5>Reseller Credit: <span class="text-success"><?= $reseller_credit ?></span></h5>
  </div>

  <?php if(isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="card shadow p-4">
    <table class="table table-striped table-hover mt-3">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Contact</th>
          <th>Credit</th>
          <th>Status</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($users as $index => $user): ?>
        <tr>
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
          <td class="d-flex gap-1">
            <!-- Status toggle -->
            <?php if($user['status'] === 'active'): ?>
              <a href="?action=block&user_id=<?= $user['id'] ?>" class="btn btn-sm btn-warning">Block</a>
            <?php else: ?>
              <a href="?action=active&user_id=<?= $user['id'] ?>" class="btn btn-sm btn-success">Activate</a>
            <?php endif; ?>

            <!-- Add Credit Modal Trigger -->
            <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#addCreditModal" data-userid="<?= $user['id'] ?>" data-username="<?= htmlspecialchars($user['name']) ?>">Add Credit</button>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($users)): ?>
        <tr><td colspan="7" class="text-center">No users created yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Credit Modal -->
<div class="modal fade" id="addCreditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Credit to User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="user_id" id="modalUserId">
          <div class="mb-3">
            <label>User</label>
            <input type="text" class="form-control" id="modalUserName" readonly>
          </div>
          <div class="mb-3">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control" min="1" max="<?= $reseller_credit ?>" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_credit" class="btn btn-success">Add Credit</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fill modal with user data
var addCreditModal = document.getElementById('addCreditModal');
addCreditModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var userId = button.getAttribute('data-userid');
    var userName = button.getAttribute('data-username');
    document.getElementById('modalUserId').value = userId;
    document.getElementById('modalUserName').value = userName;
});
</script>
</body>
</html>
