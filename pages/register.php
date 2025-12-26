<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0d6efd, #20c997);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 15px;
    }
  </style>
</head>

<body>
<?php
  $type = $_GET['type'] ?? 'individual'; // individual / reseller
  $typeLabel = ($type === 'reseller') ? 'Reseller User' : 'Individual User';
?>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-lg p-4">
        <h3 class="text-center mb-2">User Registration</h3>
        <p class="text-center text-muted mb-4">
          Register as <strong><?= htmlspecialchars($typeLabel) ?></strong>
        </p>

        <form method="POST" action="../api/register.php">

          <!-- User Type (hidden but controlled) -->
          <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">

          <!-- Name -->
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <!-- Contact -->
          <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control" required>
          </div>

          <!-- Address -->
          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2" required></textarea>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <!-- Confirm Password -->
          <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            Register
          </button>
        </form>

        <p class="text-center mt-3">
          Already have an account?
          <a href="../login.html">Login</a>
        </p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
