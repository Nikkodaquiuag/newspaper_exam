<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Page | Writer</title>

  <!-- Bootstrap & Fonts -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Baloo 2', Arial, sans-serif;
      background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      min-height: 100vh;
    }
    h1, h2, h3, h4, h5 {
      font-family: 'Fredoka', cursive;
    }
    .custom-nav {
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
    .btn-kid {
      background: linear-gradient(90deg,#ffd54f,#ffb347);
      color: #212121;
      border: none;
      border-radius: 18px;
      font-weight: bold;
      font-family: 'Baloo 2', cursive;
      transition: background 0.16s;
    }
    .btn-kid:hover {
      background: linear-gradient(90deg,#ffb347,#ffd54f);
      color: #212121;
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

  <nav class="navbar navbar-expand-xl navbar-dark custom-nav">
    <div class="container-fluid">
      <a class="navbar-brand mx-auto" href="../index.php"><i class="fa-solid fa-feather-pointed text-warning me-2"></i> Homepage</a>
    </div>
  </nav>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 p-5">
        <div class="card shadow">
          <div class="card-header">
            <h2>Welcome to the Writer's Dashboard</h2>
            <p class="text-muted">Login to continue</p>
          </div>
          <form action="core/handleForms.php" method="POST">
            <div class="card-body">
              <?php  
              if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                $color = $_SESSION['status'] == "200" ? "green" : "red";
                echo "<div class='mb-3 text-$color font-weight-bold'>{$_SESSION['message']}</div>";
                unset($_SESSION['message']);
                unset($_SESSION['status']);
              }
              ?>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" id="email" required>
              </div>
              <div class="form-group mt-3">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
              </div>
              <div class="form-group mt-4">
                <input type="submit" class="btn btn-kid float-right" name="loginUserBtn" value="Login">
              </div>
              <p class="mt-4">Don't have an account yet? <a href="register.php">Register here!</a></p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
