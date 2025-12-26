<?php
// session start and protection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['type'] !== 'reseller') {
    header("Location: ../login.php");
    exit;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success px-3">
    <a class="navbar-brand" href="reseller-dashboard.php">WhatsApp Bulk - Reseller</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#resellerNavbar" aria-controls="resellerNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="resellerNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link" href="reseller-dashboard.php">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reseller-users.php">Manage Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reseller-credit.php">Credit History</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reseller-create-user.php">Create User</a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-light text-success ms-2" href="../logout.php">Logout</a>
            </li>
        </ul>
    </div>
</nav>

<!-- Bootstrap JS (needed for toggler) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
