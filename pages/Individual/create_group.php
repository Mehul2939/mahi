<?php
session_start();
include "../../includes/config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'individual'){
    header("Location: login.php");
    exit;
}

$msg = '';
$user_id = $_SESSION['user_id'];

// Fetch user's contacts
$contacts = $conn->prepare("SELECT id, name, number FROM contacts WHERE user_id = ?");
$contacts->execute([$user_id]);
$contacts = $contacts->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['create_group'])){
    $group_name = trim($_POST['group_name']);
    $selected_contacts = $_POST['contacts'] ?? [];

    if($group_name == '' || empty($selected_contacts)){
        $msg = "<div class='alert alert-danger'>Group name and at least one contact required.</div>";
    } else {
        // Insert group
        $stmt = $conn->prepare("INSERT INTO groups (user_id, group_name) VALUES (?, ?)");
        if($stmt->execute([$user_id, $group_name])){
            $group_id = $conn->lastInsertId();

            // Insert contacts into group_contacts
            $stmt2 = $conn->prepare("INSERT INTO group_contacts (group_id, contact_id) VALUES (?, ?)");
            foreach($selected_contacts as $contact_id){
                $stmt2->execute([$group_id, $contact_id]);
            }

            $msg = "<div class='alert alert-success'>Group created successfully.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Failed to create group.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Group</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<?php include "./Individual-navbar/navbar.php"; ?>

<div class="container mt-4">
<h3>Create New Group</h3>
<?= $msg ?>

<div class="card shadow p-4 mt-3">
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Group Name</label>
        <input type="text" name="group_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Select Contacts</label>
        <select name="contacts[]" class="form-select" multiple required>
            <?php foreach($contacts as $contact): ?>
                <option value="<?= $contact['id'] ?>"><?= $contact['name'] ?> (<?= $contact['number'] ?>)</option>
            <?php endforeach; ?>
        </select>
        <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple contacts.</small>
    </div>

    <button type="submit" name="create_group" class="btn btn-primary">Create Group</button>
</form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
