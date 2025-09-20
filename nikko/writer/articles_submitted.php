<?php  
require_once 'classloader.php'; 

// Redirect if not logged in
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Redirect admin to admin dashboard
if ($userObj->isAdmin()) {
    header("Location: ../admin/index.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>School News - Home</title>

  <!-- Bootstrap & Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700&family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Custom Styles -->
  <style>
    body {
      background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
      font-family: 'Quicksand', 'Baloo 2', cursive, sans-serif;
    }
    .navbar-brand, .display-4, h1, h2 {
      font-family: 'Baloo 2', cursive;
      letter-spacing: 2px;
    }
    .card.articleCard {
      border-radius: 18px;
      background: #fff9ea;
      box-shadow: 0 4px 24px 0 rgb(255 205 66 / 20%);
      margin-bottom: 2rem;
      border: none;
      transition: transform .12s;
    }
    .card.articleCard:hover {
      transform: scale(1.02);
      box-shadow: 0 6px 40px 0 rgb(255 205 66 / 30%);
    }
    .btn-kid {
      background-color: #ffb347;
      color: #fff;
      border: none;
      border-radius: 20px;
      padding: 0.5rem 1.5rem;
      font-weight: bold;
      font-size: 1rem;
      box-shadow: 0 2px 8px 0 rgb(255 205 66 / 10%);
      transition: background .2s;
    }
    .btn-kid:hover {
      background-color: #ffcc80;
      color: #333;
    }
    .form-control {
      border-radius: 14px;
      border: 2px solid #ffb347;
      background: #fffde7;
    }
    .alert-info {
      background: #b5fffca6;
      color: #00575f;
      border-radius: 16px;
      font-size: 1.1rem;
      border: none;
    }
    .bg-admin {
      background: #ffd6e0 !important;
      color: #d33b7a !important;
      border-radius: 12px;
      font-weight: bold;
      padding: 3px 10px;
    }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container py-4">
  <div class="text-center mb-5">
    <div class="display-4 fw-bold text-primary">
      Hello <span class="text-success"><?php echo htmlspecialchars($_SESSION['username']); ?></span>!<br>
      <span style="font-size: 1.9rem;">Welcome to the School News Corner 📰✨</span>
    </div>
    <p class="lead mt-3 text-secondary">Share your story, read others, and help shape our school's digital newspaper!</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-8">

      <!-- Show session message if exists -->
      <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-info mb-4">
          <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
        </div>
      <?php endif; ?>

      <!-- Display All Submitted Articles by Writers -->
      <?php $articles = $articleObj->getArticles(); ?>
      <?php foreach ($articles as $article): ?>
        <div class="card articleCard">
          <div class="card-body">
            <h1 class="mb-2"><i class="fas fa-newspaper text-info"></i> <?php echo htmlspecialchars($article['title']); ?></h1>
            <small>
              <strong class="text-primary"><?php echo htmlspecialchars($article['username']); ?></strong> • 
              <?php echo date('M d, Y', strtotime($article['created_at'])); ?>
            </small>
            <?php if (!empty($article['image_url'])): ?>
              <img src="../<?php echo htmlspecialchars($article['image_url']); ?>" alt="Article image" class="img-fluid mb-2 rounded">
            <?php endif; ?>
            <p class="mt-3"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
          </div>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
