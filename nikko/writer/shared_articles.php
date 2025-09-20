<?php
require_once 'classloader.php';

if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

if ($userObj->isAdmin()) {
    header("Location: ../admin/index.php");
    exit;
}

$sharedArticles = $articleObj->getSharedArticlesForUser($_SESSION['user_id']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shared Articles</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container py-4">
    <h2 class="text-center mb-4">Shared Articles</h2>

    <?php foreach ($sharedArticles as $article) { ?>
        <div class="card mb-3 p-3">
            <h5><?php echo htmlspecialchars($article['title']); ?> <small class="text-muted">by <?php echo htmlspecialchars($article['author_name']); ?></small></h5>
            <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            <?php if (!empty($article['image_url'])) { ?>
                <img src="../<?php echo $article['image_url']; ?>" style="max-width: 200px;" alt="Article Image">
            <?php } ?>
            <!-- Edit Form -->
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="mt-2">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="text" name="title" class="form-control mb-2" value="<?php echo htmlspecialchars($article['title']); ?>" required>
                <textarea name="description" class="form-control mb-2" rows="3" required><?php echo htmlspecialchars($article['content']); ?></textarea>
                <input type="file" name="image" class="form-control mb-2">
                <button type="submit" name="editArticleBtn" class="btn btn-primary btn-sm">Save Changes</button>
            </form>
        </div>
    <?php } ?>
</div>
</body>
</html>
