<?php 
require_once 'classloader.php'; 

if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}
if (!$userObj->isAdmin()) {
    header("Location: ../writer/index.php");
    exit;
}

$categories = $articleObj->getCategories();
$articles = $articleObj->getActiveArticles();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Panel</title>

<!-- Bootstrap & Fonts -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2&family=Fredoka:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    font-family: 'Baloo 2', Arial, sans-serif;
    background: linear-gradient(135deg, #FFDEE9 0%, #B5FFFC 100%);
    min-height: 100vh;
}
h1, h2, h3, h4, h5 { font-family: 'Fredoka', cursive; }
.admin-nav {
    background: radial-gradient(circle at 20% 80%, #ffd54f 0%, #ffb347 70%, #212121 100%);
    border-bottom-left-radius: 22px;
    border-bottom-right-radius: 22px;
    box-shadow: 0 2px 20px #ffd54f44;
}
.navbar-brand { color: #fffde7 !important; font-size: 2rem; }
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
.page-wrapper {
    background-color: #fffde7;
    border-radius: 20px;
    max-width: 1200px;
    margin: 40px auto;
    padding: 40px;
    box-shadow: 0 8px 32px rgba(255, 205, 66, 0.18);
}
.form-control { border-radius: 14px; border: 2px solid #ffd54f; background: #fff9ea; }
.btn-dark { border-radius: 14px; background-color: #212121; font-weight: bold; }
.card {
    border-radius: 18px;
    background: #fff9ea;
    box-shadow: 0 4px 24px rgba(255, 205, 66, 0.2);
    border: none;
}
.badge-dark { background-color: #212121; font-family: 'Fredoka', cursive; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark admin-nav py-3 shadow-sm">
<div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
        <i class="fa-solid fa-crown me-2 text-warning"></i> Admin Panel
    </a>
    <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav flex-row">
            <li class="nav-item mx-2">
                <a class="nav-link active" href="index.php"><i class="fa-solid fa-gauge-high me-1"></i> Dashboard</a>
            </li>
            <li class="nav-item mx-2">
                <a class="nav-link" href="articles_from_students.php"><i class="fa-solid fa-hourglass-half me-1"></i> Pending Articles</a>
            </li>
            <li class="nav-item mx-2">
                <a class="nav-link" href="articles_submitted.php"><i class="fa-solid fa-file-lines me-1"></i> All Articles</a>
            </li>
            <li class="nav-item mx-2">
                <a class="nav-link text-danger" href="core/handleForms.php?logoutUserBtn=1"><i class="fa-solid fa-right-from-bracket me-1"></i> Log out</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<div class="page-wrapper">
<h2 class="h3 text-center mb-4">Welcome, <span class="text-success"><?php echo htmlspecialchars($_SESSION['username']); ?></span></h2>

<!-- Category Management -->
<hr class="my-5">
<h3 class="h4 text-center mb-4">Manage Categories</h3>
<form action="core/handleForms.php" method="POST" class="mb-4 d-flex gap-2">
    <input type="text" class="form-control" name="name" placeholder="New category name">
    <button type="submit" class="btn btn-dark" name="insertCategoryBtn"><i class="fa-solid fa-plus"></i> Add</button>
</form>

<div class="list-group mb-5">
<?php if (!empty($categories)) { ?>
    <?php foreach ($categories as $cat) { ?>
    <div class="list-group-item d-flex justify-content-between align-items-center">
        <strong><?php echo htmlspecialchars($cat['name']); ?></strong>
        <div>
            <form action="core/handleForms.php" method="POST" class="d-inline">
                <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                <input type="text" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>" class="form-control d-inline-block w-auto">
                <button type="submit" name="updateCategoryBtn" class="btn btn-sm btn-success"><i class="fa-solid fa-pen"></i></button>
            </form>
            <form action="core/handleForms.php" method="POST" class="d-inline ms-2">
                <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                <button type="submit" name="deleteCategoryBtn" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="fa-solid fa-trash"></i></button>
            </form>
        </div>
    </div>
    <?php } ?>
<?php } else { ?>
<p class="text-center text-muted">No categories added yet.</p>
<?php } ?>
</div>

<!-- Articles -->
<h3 class="h4 text-center mb-4">Published Articles</h3>
<?php if (!empty($articles)) { ?>
<?php foreach ($articles as $article) { ?>
<div class="card mt-4 shadow">
    <div class="card-body">
        <h5 class="mb-2"><?php echo htmlspecialchars($article['title']); ?></h5>
        <?php if (!empty($article['category_name'])) { ?>
            <p class="mb-1"><span class="badge badge-dark"><?php echo htmlspecialchars($article['category_name']); ?></span></p>
        <?php } ?>
        <small class="d-block text-muted mb-2">
            <strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('M d, Y', strtotime($article['created_at'])); ?>
        </small>
        <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

        <!-- Edit Article Form -->
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="mt-3">
            <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
            <div class="mb-2">
                <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" placeholder="Title">
            </div>
            <div class="mb-2">
                <textarea class="form-control" name="description" rows="3" placeholder="Content"><?php echo htmlspecialchars($article['content']); ?></textarea>
            </div>
            <div class="mb-2">
                <select class="form-control" name="category_id">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat) { ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo ($article['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-2">
                <input type="file" name="image" class="form-control">
            </div>
            <button type="submit" name="editArticleBtn" class="btn btn-success btn-sm">Update Article</button>
            <button type="submit" name="deleteArticleBtn" class="btn btn-danger btn-sm" onclick="return confirm('Delete this article?')">Delete Article</button>
        </form>
    </div>
</div>
<?php } ?>
<?php } else { ?>
<p class="text-center text-muted">No published articles yet.</p>
<?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
