<?php
// Start session if not started
if(session_status() === PHP_SESSION_NONE) session_start();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">My Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarIndividual" aria-controls="navbarIndividual" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarIndividual">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="add-device.php">Add Device</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="add-contact.php">Add Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../../../../../mehul/wpbulk/pages/Individual/view-contacts.php">View Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="make-template.php">Make Template</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="generate-api.php">Generate API Key</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="send-message.php">Send Message</a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <span class="navbar-text text-white me-3">
            <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'; ?>
          </span>
        </li>
        <li class="nav-item">
          <a class="btn btn-danger" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
