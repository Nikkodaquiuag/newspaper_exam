<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Writer Panel</title>

  <!-- Fonts & Bootstrap -->
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Baloo 2', Arial, sans-serif;
      background: linear-gradient(135deg, #ffd6e0 0%, #b5fffc 100%);
      min-height: 100vh;
      margin: 0;
      padding: 0;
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
    .nav-item .nav-link {
      font-size: 1.05rem;
      font-family: 'Fredoka', cursive;
      color: #fffde7 !important;
      margin-left: 1rem;
      transition: background 0.12s, color 0.12s;
    }
    .nav-item .nav-link:hover, .nav-item .nav-link.active {
      color: #ffd54f !important;
      font-weight: bold;
      background: #fffde722;
      border-radius: 8px;
      padding: 0.3rem 0.6rem;
    }
  </style>
</head>
<body>

<?php $current = basename($_SERVER['PHP_SELF']); ?>

<!-- Top Navbar with Right-Aligned Horizontal Menu -->
<nav class="navbar navbar-expand-lg navbar-dark custom-nav px-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <i class="fa-solid fa-feather-pointed me-2 text-warning"></i> Writer Panel
    </a>
    <div class="ms-auto">
      <ul class="navbar-nav flex-row">
        <li class="nav-item">
          <a class="nav-link <?php echo $current==='index.php' ? 'active' : ''; ?>" href="index.php">
            <i class="fa-solid fa-house me-1"></i> Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current==='articles_submitted.php' ? 'active' : ''; ?>" href="articles_submitted.php">
            <i class="fa-solid fa-file-lines me-1"></i> Articles
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current==='shared_articles.php' ? 'active' : ''; ?>" href="shared_articles.php">
            <i class="fa-solid fa-share-nodes me-1"></i> Shared
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $current==='notifications.php' ? 'active' : ''; ?>" href="notifications.php">
            <i class="fa-solid fa-bell me-1"></i> Notifications
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-danger" href="core/handleForms.php?logoutUserBtn=1">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container mt-5">
  <h2>Welcome to your Writer Dashboard</h2>
  <p>This is where your main content will appear.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
