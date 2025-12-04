<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - SB Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

  <style>
    body {
      background: url('./images/auth-bg.avif') no-repeat center center/cover;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
      position: relative;
    }

    /* Overlay */
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(34, 58, 102, 0.6); /* #223a66 with 0.6 opacity */
      z-index: 0;
    }

    .card {
      border-radius: 18px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
      animation: fadeInUp 0.8s ease-in-out;
      overflow: hidden;
      z-index: 1;
      background: rgba(255, 255, 255, 0.95);
      max-width: 420px;
      margin: 0 auto;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .card-header {
      background: linear-gradient(135deg, #223a66, #1a2b4f);
      color: #fff;
      text-align: center;
      padding: 25px;
    }

    .card-header h3 {
      font-weight: 600;
      letter-spacing: 1px;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #e0e0e0;
      transition: 0.3s;
    }

    .form-control:focus {
      border-color: #223a66;
      box-shadow: 0 0 8px rgba(34, 58, 102, 0.5);
    }

    .form-floating label {
      color: #223a66;
      font-weight: 500;
    }

    .btn-primary {
      background: linear-gradient(135deg, #223a66, #1a2b4f);
      border: none;
      border-radius: 12px;
      padding: 12px;
      font-size: 1rem;
      transition: all 0.3s ease-in-out;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(34, 58, 102, 0.6);
    }

    .card-footer {
      background-color: #f8f9fc;
      text-align: center;
      padding: 15px;
    }

    .card-footer a {
      color: #223a66;
      font-weight: 600;
      text-decoration: none;
    }

    .card-footer a:hover {
      color: #1a2b4f;
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="card">
          <div class="card-header">
            <h3><i class="fas fa-sign-in-alt"></i> Login</h3>
          </div>

          <div class="card-body p-4">
            <?php
            session_start();
            if (isset($_SESSION['message'])) {
            ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message'];
                unset($_SESSION['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php } ?>

            <form action="loginregisterquery.php" method="POST">
              <!-- username -->
              <div class="form-floating mb-3">
                <input class="form-control" id="inputUsername" name="username" type="text" placeholder="Enter your username" required />
                <label for="inputUsername">Username</label>
              </div>

              <!-- password -->
              <div class="form-floating mb-3">
                <input class="form-control" id="inputPassword" name="password" type="password" placeholder="Enter password" required />
                <label for="inputPassword">Password</label>
              </div>

              <!-- login button -->
              <div class="d-grid">
                <button class="btn btn-primary" type="submit" name="login">
                  <i class="fas fa-unlock me-2"></i> Login
                </button>
              </div>
            </form>
          </div>

   

           <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
            <div>
              <small>Don't have an account? </small>
              <a href="register.php" class="fw-semibold text-decoration-none" style="color: #223a66;">
               Register Here
              </a>
            </div>
            <div>
              <a href="../user/index.php" class="btn btn-outline-primary btn-sm" style="border-color: #223a66; color: #223a66;">
                <i class="fas fa-arrow-left me-1"></i> Back to Home
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
