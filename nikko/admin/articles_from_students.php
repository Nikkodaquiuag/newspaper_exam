<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}
if (!$userObj->isAdmin()) {
    header("Location: ../writer/index.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel - Student Articles</title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Baloo 2', Arial, sans-serif;
      background: linear-gradient(135deg, #ffd6e0 0%, #b5fffc 100%);
      min-height: 100vh;
    }
    .page-wrapper {
      background: #fffde7;
      border-radius: 20px;
      max-width: 1200px;
      margin: 40px auto;
      padding: 40px 30px;
      box-shadow: 0 8px 32px rgba(255,205,66,0.18);
    }
    .articleCard {
      border-radius: 18px;
      background: #fff9ea;
      box-shadow: 0 4px 24px rgba(255,205,66,0.2);
      border: none;
      margin-bottom: 1.5rem;
    }
    .card-body h1 {
      font-family: 'Fredoka', cursive;
      font-size: 1.3rem;
      color: #d33b7a;
      margin-bottom: 0.6rem;
    }
    .btn-admin {
      background: linear-gradient(90deg,#ffd54f,#ffb347);
      color: #212121;
      border: none;
      border-radius: 18px;
      font-weight: bold;
      font-family: 'Baloo 2', cursive;
    }
    .btn-admin:hover { background: linear-gradient(90deg,#ffb347,#ffd54f); }
    .form-control, .form-control-file, select {
      border-radius: 14px;
      border: 2px solid #ffd54f;
      background: #fffde7;
    }
    .img-fluid {
      max-height: 180px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 2px 16px #ffd54f33;
    }
    .edit-form { margin-top: 1rem; } /* always visible */
    .status-pending { color: #ff9800; font-weight: bold; }
    .status-active { color: #43a047; font-weight: bold; }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container page-wrapper">

  <div class="display-4 text-center mb-5">
    <i class="fa-solid fa-users-line me-2"></i> Student Articles
  </div>

  <!-- Student Articles -->
  <div class="row">
    <?php $articles = $articleObj->getArticles(); ?>
    <?php foreach ($articles as $article) { ?>
      <div class="col-md-6 mb-4">
        <div class="card articleCard">
          <div class="card-body">
            <h1 class="h5 mb-2"><?php echo htmlspecialchars($article['title']); ?></h1> 
            <?php if (!empty($article['image_url'])) { ?>
              <img src="../<?php echo $article['image_url']; ?>" class="img-fluid mb-2" alt="Article image">
            <?php } ?>
            <small class="d-block text-muted mb-2"><?php echo htmlspecialchars($article['username']); ?> • <?php echo date('M d, Y h:i A', strtotime($article['created_at'])); ?></small>

            <span class="<?php echo $article['is_active']==0?'status-pending':'status-active'; ?>">
              <i class="fa-solid <?php echo $article['is_active']==0?'fa-circle-exclamation':'fa-circle-check'; ?> me-1"></i>
              Status: <?php echo $article['is_active']==0?'PENDING':'ACTIVE'; ?>
            </span>

            <p class="mt-2"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

            <!-- Status Update -->
            <form class="updateArticleStatus mt-2">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <select name="is_active" class="form-control is_active_select" article_id="<?php echo $article['article_id']; ?>">
                <option value="">Select status</option>
                <option value="0" <?php if ($article['is_active']==0) echo "selected"; ?>>Pending</option>
                <option value="1" <?php if ($article['is_active']==1) echo "selected"; ?>>Active</option>
              </select>
            </form>

            <!-- Edit Form -->
            <div class="edit-form">
              <h5>Edit Article</h5>
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <input type="text" class="form-control mt-2" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                <textarea name="description" class="form-control mt-2"><?php echo htmlspecialchars($article['content']); ?></textarea>
                <select name="category_id" class="form-control mt-2">
                  <option value="">-- Select Category --</option>
                  <?php foreach ($articleObj->getCategories() as $cat) { 
                    $selected = ($article['category_id'] == $cat['category_id']) ? 'selected' : '';
                  ?>
                    <option value="<?php echo $cat['category_id']; ?>" <?php echo $selected; ?>>
                      <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                  <?php } ?>
                </select>
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="submit" class="btn btn-admin btn-sm float-end mt-2" name="editArticleBtn" value="Save">
              </form>
              <form action="core/handleForms.php" method="POST" class="mt-2">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="submit" class="btn btn-danger btn-sm" name="deleteArticleBtn" value="Delete Article" onclick="return confirm('Are you sure?')">
              </form>
            </div>

          </div>
        </div>
      </div>
    <?php } ?>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script>
$('.is_active_select').on('change', function () {
    var formData = {
        article_id: $(this).attr('article_id'),
        status: $(this).val(),
        updateArticleVisibility: 1
    };
    if (formData.article_id !== "" && formData.status !== "") {
        $.ajax({
            type: "POST",
            url: "core/handleForms.php",
            data: formData,
            success: function (data) { if(data) location.reload(); else alert("Update failed"); }
        });
    }
});
</script>

</body>
</html>
