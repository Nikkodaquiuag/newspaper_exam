<?php require_once 'writer/classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>School Publication Homepage</title>

  <!-- Bootstrap & Fonts -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" 
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <!-- Custom Styles -->
  <style>
    body {
      font-family: "Baloo 2", Arial, sans-serif;
      background-color: #f8f9fa;
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
    }
    h1, h2, h3, h4, h5 {
      font-family: "Fredoka", cursive;
    }
    .navbar {
      background: radial-gradient(circle at 20% 80%, #ffd54f 0%, #ffb347 70%, #212121 100%);
      border-bottom-left-radius: 22px;
      border-bottom-right-radius: 22px;
      box-shadow: 0 2px 20px #ffd54f44;
    }
    .navbar-brand {
      font-size: 2rem;
      font-family: 'Fredoka', cursive;
      color: #fffde7 !important;
      letter-spacing: 2px;
    }
    .nav-link {
      font-size: 1.05rem;
      font-family: 'Fredoka', cursive;
      color: #fffde7 !important;
      margin-left: 1rem;
      transition: background 0.12s, color 0.12s;
    }
    .nav-link:hover, .nav-link.active {
      color: #ffd54f !important;
      font-weight: bold;
      background: #fffde722;
      border-radius: 8px;
      padding: 0.3rem 0.6rem;
    }
    .page-wrapper {
      background-color: #fffde7;
      border-radius: 20px;
      max-width: 1200px;
      margin: 40px auto;
      padding: 40px;
      box-shadow: 0 8px 32px rgba(255, 205, 66, 0.18);
    }
    .card {
      border-radius: 18px;
      background: #fff9ea;
      box-shadow: 0 4px 24px rgba(255, 205, 66, 0.2);
      border: none;
    }
    .badge-dark {
      background-color: #212121;
      font-family: 'Fredoka', cursive;
    }
  </style>
</head>
<body>

<!-- Top Navbar with Horizontal Menu -->
<nav class="navbar navbar-expand-lg navbar-dark px-4 py-3">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="#">School Publication</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav flex-row">
        <li class="nav-item mx-2">
          <a class="nav-link" href="writer/register.php">Writer Register</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link" href="admin/register.php">Admin Register</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="page-wrapper">
  <h2 class="h3 text-center mb-4">Hello there and welcome to the main homepage!</h2>

  <div class="row mt-3">
    <div class="col-md-6 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <h1 class="h4 mb-3">Writer</h1>
          <img src="https://static.wixstatic.com/media/b31d161c2d5b4abf8c9d06c62e5fe2ff.jpg/v1/fill/w_568,h_378,al_c,q_80,usm_0.66_1.00_0.01,enc_avif,quality_auto/b31d161c2d5b4abf8c9d06c62e5fe2ff.jpg" class="img-fluid rounded mb-3">
          <p class="text-muted">Content writers craft engaging and informative material that helps businesses showcase their products or services, strengthen brand authority, attract and retain customers, and increase website traffic while boosting conversions.</p>
          <p class="mb-0">Don't have an account yet? <a href="writer/register.php">Register here!</a></p>
        </div>
      </div>
    </div>
    <div class="col-md-6 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <h1 class="h4 mb-3">Admin</h1>
          <img src="https://media.rerecruitment.com/uploads/2024/04/iStock-1466985705.jpg?w=2000&h=1333&scale.option=fill&cw=2000&ch=1333&cx=center&cy=center" class="img-fluid rounded mb-3">
          <p class="text-muted">Admin writers hold a crucial role in shaping content teams. They serve as the top editorial authority, overseeing the entire editorial workflow while ensuring that all published content aligns with the publication’s vision and strategic goals.</p>
          <p class="mb-0">Don't have an account yet? <a href="admin/register.php">Register here!</a></p>
        </div>
      </div>
    </div>
  </div>

  <h3 class="h4 text-center mt-4 mb-3">All Articles</h3>
  <div class="row">
    <?php $articles = $articleObj->getActiveArticles(); ?>
    <?php foreach ($articles as $article) { ?>
    <div class="col-md-6 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <h1 class="h4 mb-2"><?php echo $article['title']; ?></h1> 
          <?php if (!empty($article['image_url'])) { ?>
            <img src="./<?php echo $article['image_url']; ?>" class="img-fluid rounded mb-2" alt="Article image">
          <?php } ?>
          <?php if ($article['is_admin'] == 1) { ?>
            <p class="mb-1"><span class="badge badge-dark">Message From Admin</span></p>
          <?php } ?>
          <small class="d-block text-muted mb-2">
            <strong><?php echo $article['username']; ?></strong> • <?php echo date('M d, Y', strtotime($article['created_at'])); ?>
          </small>
          <p class="mb-0"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
        </div>
      </div>  
    </div>
    <?php } ?>   
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
