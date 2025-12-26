<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Welcome | WhatsApp Bulk System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap CDN -->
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
      color: #fff;
    }
    .card {
      border-radius: 15px;
    }
    .btn-custom {
      width: 100%;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8">
        <div class="card shadow-lg p-4 text-center text-dark">
          <h2 class="mb-3">Welcome to WhatsApp Bulk Platform</h2>
          <p class="mb-4 text-muted">
            Please choose how you want to continue
          </p>

          <div class="row">
            <!-- Individual User -->
            <div class="col-md-6 mb-4">
              <div class="border rounded p-3 h-100">
                <h4 class="mb-3">👤 Individual User</h4>

                <a href="./pages/login.php" class="btn btn-primary btn-custom">
                  Login
                </a>

                <a href="./pages/register.php" class="btn btn-outline-primary btn-custom">
                  Sign Up
                </a>
              </div>
            </div>

            <!-- Reseller User -->
            <div class="col-md-6 mb-4">
              <div class="border rounded p-3 h-100">
                <h4 class="mb-3">🧑‍💼 Reseller User</h4>

                <a href="reseller-login.html" class="btn btn-success btn-custom">
                  Login
                </a>

                <a href="reseller-signup.html" class="btn btn-outline-success btn-custom">
                  Sign Up
                </a>
              </div>
            </div>
          </div>

          <p class="mt-3 text-muted">
            © 2025 WhatsApp Bulk System
          </p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
