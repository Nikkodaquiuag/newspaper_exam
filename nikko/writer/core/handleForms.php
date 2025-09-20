<?php
require_once '../classloader.php';

// Start session immediately
$userObj->startSession();

// Helper for redirect with message
function redirectWithMessage($url, $message, $status = "400") {
    $_SESSION['message'] = $message;
    $_SESSION['status']  = $status;
    header("Location: $url");
    exit;
}

// Helper for image upload
function handleImageUpload($fileField = 'image') {
    if (!empty($_FILES[$fileField]['name'])) {
        $uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $filename = time() . '_' . basename($_FILES[$fileField]['name']);
        $target   = $uploadDir . $filename;

        if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $target)) {
            return 'uploads/' . $filename;
        }
    }
    return null;
}

//
// ======================
// LOGIN
// ======================
if (isset($_POST['loginUserBtn'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        if ($userObj->loginUser($email, $password)) {
            header("Location: ../index.php");
            exit;
        } else {
            redirectWithMessage("../login.php", "Username/password invalid");
        }
    } else {
        redirectWithMessage("../login.php", "Please fill in all fields");
    }
}

//
// ======================
// LOGOUT
// ======================
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../index.php");
    exit;
}

//
// ======================
// REGISTER NEW USER
// ======================
if (isset($_POST['insertNewUserBtn'])) {
    $username         = htmlspecialchars(trim($_POST['username'] ?? ''));
    $email            = htmlspecialchars(trim($_POST['email'] ?? ''));
    $password         = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($username && $email && $password && $confirm_password) {
        if ($password === $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                if ($userObj->registerUser($username, $email, $password)) {
                    redirectWithMessage("../login.php", "Registration successful! Please log in.", "200");
                } else {
                    redirectWithMessage("../register.php", "An error occurred during registration.");
                }
            } else {
                redirectWithMessage("../register.php", "$username is already taken.");
            }
        } else {
            redirectWithMessage("../register.php", "Passwords do not match.");
        }
    } else {
        redirectWithMessage("../register.php", "All fields are required.");
    }
}

//
// ======================
// INSERT ARTICLE
// ======================
if (isset($_POST['insertArticleBtn'])) {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $author_id   = $_SESSION['user_id'] ?? null;

    if (!$author_id) redirectWithMessage("../login.php", "Please log in first.");

    if ($title && $description && $category_id) {
        $image_url = handleImageUpload('image');

        if ($articleObj->createArticle($title, $description, $author_id, $category_id, $image_url)) {
            redirectWithMessage("../index.php", "Article submitted successfully!", "200");
        } else {
            redirectWithMessage("../index.php", "Failed to create article.");
        }
    } else {
        redirectWithMessage("../index.php", "All fields are required to submit an article.");
    }
}

//
// ======================
// UPDATE ARTICLE
// ======================
if (isset($_POST['updateArticleBtn'])) {
    $article_id  = intval($_POST['article_id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);

    if (!$article_id) redirectWithMessage("../index.php", "Invalid article selected.");

    $image_url = handleImageUpload('image');

    if ($articleObj->updateArticle($article_id, $title, $description, $category_id, $image_url)) {
        redirectWithMessage("../index.php", "Article updated successfully!", "200");
    } else {
        redirectWithMessage("../index.php", "Failed to update article.");
    }
}

// ======================
// CATEGORY MANAGEMENT
// ======================

// Insert Category
if (isset($_POST['insertCategoryBtn'])) {
    $name = trim($_POST['name'] ?? '');

    if (!empty($name)) {
        $exists = $articleObj->executeQuerySingle(
            "SELECT category_id FROM categories WHERE name = ?",
            [$name]
        );

        if ($exists) {
            redirectWithMessage("../index.php", "Category already exists.");
        } else {
            $sql = "INSERT INTO categories (name, created_at) VALUES (?, NOW())";
            if ($articleObj->executeNonQuery($sql, [$name])) {
                redirectWithMessage("../index.php", "Category added successfully!", "200");
            } else {
                redirectWithMessage("../index.php", "Failed to add category.");
            }
        }
    } else {
        redirectWithMessage("../index.php", "Category name cannot be empty.");
    }
}

// Update Category Name
if (isset($_POST['updateCategoryNameBtn'])) {
    $category_id = $_POST['category_id'] ?? null;
    $name = trim($_POST['name'] ?? '');

    if ($category_id && !empty($name)) {
        $sql = "UPDATE categories SET name = ? WHERE category_id = ?";
        if ($articleObj->executeNonQuery($sql, [$name, $category_id])) {
            redirectWithMessage("../index.php", "Category updated successfully!", "200");
        } else {
            redirectWithMessage("../index.php", "Failed to update category.");
        }
    } else {
        redirectWithMessage("../index.php", "Invalid category data.");
    }
}

// Delete Category
if (isset($_POST['deleteCategoryBtn'])) {
    $category_id = $_POST['category_id'] ?? null;

    if ($category_id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        if ($articleObj->executeNonQuery($sql, [$category_id])) {
            redirectWithMessage("../index.php", "Category deleted successfully!", "200");
        } else {
            redirectWithMessage("../index.php", "Failed to delete category.");
        }
    } else {
        redirectWithMessage("../index.php", "Invalid category ID.");
    }
}

// Update Article's Category
if (isset($_POST['updateCategoryBtn'])) {
    $article_id = $_POST['article_id'] ?? null;
    $category_id = $_POST['category_id'] ?? null;

    if ($article_id && $category_id) {
        $sql = "UPDATE articles SET category_id = ? WHERE article_id = ?";
        if ($articleObj->executeNonQuery($sql, [$category_id, $article_id])) {
            redirectWithMessage("../index.php", "Article category updated!", "200");
        } else {
            redirectWithMessage("../index.php", "Failed to update article category.");
        }
    } else {
        redirectWithMessage("../index.php", "Invalid article or category.");
    }
}
