<?php require_once 'classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin Registration</title>

  <!-- Bootstrap & Fonts -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Baloo 2', Arial, sans-serif;
      background: linear-gradient(135deg, #ffd6e0 0%, #b5fffc 100%);
      min-height: 100vh;
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
    }
    h1, h2, h3, h4, h5 {
      font-family: 'Fredoka', cursive;
    }
    .navbar {
      background: radial-gradient(circle at 20% 80%, #ffd54f 0%, #ffb347 70%, #212121 100%);
      border-bottom-left-radius: 22px;
      border-bottom-right-radius: 22px;
      box-shadow: 0 2px 20px #ffd54f44;
    }
    .navbar-brand {
      color: #fffde7 !important;
      font-size: 2rem;
      font-family: 'Fredoka', cursive;
      letter-spacing: 2px;
    }
    .card {
      border-radius: 20px;
      background: #fffde7;
      box-shadow: 0 8px 32px rgba(255,205,66,0.18);
    }
    .card-header {
      background: none;
      border-bottom: none;
      text-align: center;
    }
    .form-control {
      border-radius: 14px;
      border: 2px solid #ffd54f;
      background: #fff9ea;
      font-family: 'Baloo 2', cursive;
    }
    .btn-admin {
      background: linear-gradient(90deg,#ffd54f,#ffb347);
      color: #212121;
      border: none;
      border-radius: 18px;
      font-weight: bold;
      font-family: 'Baloo 2', cursive;
      transition: background 0.16s;
    }
    .btn-admin:hover {
      background: linear-gradient(90deg,#ffb347,#ffd54f);
      color: #212121;
    }
    .login-message {
      font-size: 1rem;
      font-weight: bold;
      margin-bottom: 1rem;
    }
    a {
      color: #d33b7a;
      font-weight: bold;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand mx-auto" href="../index.php"><i class="fa-solid fa-crown text-warning me-2"></i> Homepage</a>
    </div>
  </nav>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 p-5">
        <div class="card shadow">
          <?php  
          if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            $color = $_SESSION['status'] == "200" ? "green" : "red";
            echo "<div class='login-message text-$color'>{$_SESSION['message']}</div>";
            unset($_SESSION['message']);
            unset($_SESSION['status']);
          }
          ?>
          <div class="card-header">
            <h2>Welcome to the Admin Side</h2>
            <p class="text-muted">Register now as an admin</p>
          </div>
          <form action="core/handleForms.php" method="POST">
            <div class="card-body">
              <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" name="username" id="username" required>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" id="email" required>
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
              </div>
              <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
              </div>
              <div class="form-group mt-4">
                <input type="submit" class="btn btn-admin float-right" name="insertNewUserBtn" value="Register">
              </div>
              <p class="mt-4">Already have an account? <a href="login.php">Login here!</a></p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/yourkitid.js" crossorigin="anonymous"></script>
</body>
</html>
