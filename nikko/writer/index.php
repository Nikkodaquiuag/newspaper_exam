<?php
require_once 'classloader.php';

// Redirect if not logged in
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Redirect admins to admin dashboard
if ($userObj->isAdmin()) {
    header("Location: ../admin/index.php");
    exit;
}

// Fetch categories for dropdown
$categories = $articleObj->getCategories();

// Fetch writer’s articles
$user_id = $_SESSION['user_id'];
$myArticles = $articleObj->getArticlesByUserID($user_id);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Writer Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container py-4">
    <h2 class="text-center mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>

    <!-- Submit New Article -->
    <div class="card mb-4 p-3">
        <h4>Submit a New Article</h4>
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Title" class="form-control mb-2" required>
            <textarea name="description" placeholder="Content" class="form-control mb-2" required></textarea>
            
            <!-- Category dropdown -->
            <select name="category_id" class="form-control mb-2" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['category_id']; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="file" name="image" accept="image/*" class="form-control mb-2">
            <button type="submit" name="insertArticleBtn" class="btn btn-primary">Submit Article</button>
        </form>
    </div>

    <!-- My Articles -->
    <div class="card p-3 mb-4">
        <h4>My Articles</h4>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Update Category</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($myArticles): ?>
                    <?php foreach ($myArticles as $article): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($article['title']); ?></td>
                            <td><?php echo htmlspecialchars($article['name']); ?></td>
                            <td><?php echo $article['is_active'] ? 'Published' : 'Pending'; ?></td>
                            <td>
                                <form action="core/handleForms.php" method="POST" class="form-inline">
                                    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                                    <select name="category_id" class="form-control mr-2" required>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['category_id']; ?>" 
                                                <?php if ($cat['category_id'] == $article['category_id']) echo 'selected'; ?>>
                                                <?php echo htmlspecialchars($cat['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="updateCategoryBtn" class="btn btn-sm btn-warning">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">No articles submitted yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Manage Categories -->
    <div class="card p-3">
        <h4>Manage Categories</h4>

        <!-- Add new category -->
        <form action="core/handleForms.php" method="POST" class="form-inline mb-3">
            <input type="text" name="name" placeholder="New Category" class="form-control mr-2" required>
            <button type="submit" name="insertCategoryBtn" class="btn btn-success">Add Category</button>
        </form>

        <!-- List all categories with edit/delete -->
        <ul class="list-group">
            <?php foreach ($categories as $cat): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <form action="core/handleForms.php" method="POST" class="form-inline">
                        <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                        <input type="text" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>" class="form-control mr-2" required>
                        <button type="submit" name="updateCategoryNameBtn" class="btn btn-sm btn-warning mr-2">Update</button>
                        <button type="submit" name="deleteCategoryBtn" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?');">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

</body>
</html>
