<?php
session_start();
include "../../includes/config.php";

// Check login
if(!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'individual'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Delete contact (optional)
if(isset($_GET['delete'])){
    $contact_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id=? AND user_id=?");
    $stmt->execute([$contact_id, $user_id]);
    header("Location: view-contacts.php");
    exit;
}

// Fetch user contacts
$stmt = $conn->prepare("SELECT * FROM contacts WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$contacts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Contacts</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<?php include "./Individual-navbar/navbar.php"; ?>

<div class="container mt-4">
  <h3>Your Contacts</h3>

  <div class="card shadow p-4 mt-3">
    <?php if(count($contacts) == 0): ?>
        <div class="alert alert-info">
            No contacts found. <a href="add-contact.php">Add a new contact</a>
        </div>
    <?php else: ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone Number</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($contacts as $index => $contact): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($contact['name']) ?></td>
                    <td><?= htmlspecialchars($contact['number']) ?></td>
                    <td><?= $contact['created_at'] ?></td>
                    <td>
                        <a href="view-contacts.php?delete=<?= $contact['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this contact?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
