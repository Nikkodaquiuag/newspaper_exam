<?php $current = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar navbar-expand-lg navbar-dark admin-nav py-3 shadow-sm">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <!-- Left: Brand -->
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php" style="font-family: 'Fredoka', cursive; font-size: 2rem; letter-spacing:2px;">
      <i class="fa-solid fa-crown me-2 text-warning"></i> Admin Panel
    </a>

    <!-- Right: Horizontal Menu -->
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav flex-row">
        <li class="nav-item mx-2">
          <a class="nav-link <?php echo $current==='index.php' ? 'active' : ''; ?>" href="index.php">
            <i class="fa-solid fa-gauge-high me-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link <?php echo $current==='articles_from_students.php' ? 'active' : ''; ?>" href="articles_from_students.php">
            <i class="fa-solid fa-hourglass-half me-1"></i> Pending Articles
          </a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link <?php echo $current==='articles_submitted.php' ? 'active' : ''; ?>" href="articles_submitted.php">
            <i class="fa-solid fa-file-lines me-1"></i> All Articles
          </a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link text-danger" href="core/handleForms.php?logoutUserBtn=1">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Log out
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Styles -->
<link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
<style>
  .admin-nav {
    background: radial-gradient(circle at 20% 80%, #ffd54f 0%, #ffb347 70%, #212121 100%);
    border-bottom-left-radius: 22px;
    border-bottom-right-radius: 22px;
    box-shadow: 0 2px 20px #ffd54f44;
  }
  .navbar-brand {
    color: #fffde7 !important;
    letter-spacing: 2px;
  }
  .nav-link {
    color: #fffde7 !important;
    font-family: 'Fredoka', cursive;
    font-size: 1.08rem;
    transition: background 0.12s, color 0.12s;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
  }
  .nav-link.active, .nav-link:hover {
    color: #ffd54f !important;
    font-weight: bold;
    background: #fffde722;
  }
</style>
