<?php
session_start();
include "../../includes/config.php";

// Check login
if(!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'individual'){
    header("Location: login.php");
    exit;
}

$msg = '';

if(isset($_POST['add_contact'])){
    $name = trim($_POST['name']);
    $number = trim($_POST['number']);
    $user_id = $_SESSION['user_id'];

    if($name == '' || $number == ''){
        $msg = "<div class='alert alert-danger'>All fields are required.</div>";
    } else {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO contacts (user_id, name, number) VALUES (?, ?, ?)");
        if($stmt->execute([$user_id, $name, $number])){
            $msg = "<div class='alert alert-success'>Contact added successfully.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Failed to add contact.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Contact</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<?php include "./Individual-navbar/navbar.php"; ?>

<div class="container mt-4">
  <h3>Add New Contact</h3>

  <?= $msg ?>

  <div class="card shadow p-4 mt-3">
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Contact Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="number" class="form-control" required>
      </div>

      <button type="submit" name="add_contact" class="btn btn-primary">Add Contact</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
