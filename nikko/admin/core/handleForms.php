<?php  
require_once '../classloader.php';

// ===================
// USER HANDLERS
// ===================

if (isset($_POST['insertNewUserBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                if ($userObj->registerUser($username, $email, $password)) {
                    header("Location: ../login.php");
                    exit;
                } else {
                    $_SESSION['message'] = "An error occurred with the query!";
                }
            } else {
                $_SESSION['message'] = "$username is already taken as a username.";
            }
        } else {
            $_SESSION['message'] = "Please make sure both passwords match.";
        }
    } else {
        $_SESSION['message'] = "Please fill in all fields.";
    }
    $_SESSION['status'] = '400';
    header("Location: ../register.php");
    exit;
}

if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        if ($userObj->loginUser($email, $password)) {
            header("Location: ../index.php");
            exit;
        } else {
            $_SESSION['message'] = "Email or password is invalid.";
        }
    } else {
        $_SESSION['message'] = "Please fill in all fields.";
    }
    $_SESSION['status'] = '400';
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../index.php");
    exit;
}

// ===================
// ARTICLE HANDLERS
// ===================

if (isset($_POST['insertAdminArticleBtn'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $author_id = $_SESSION['user_id'];
    $category_id = $_POST['category_id'] ?? null;
    $image_url = null;

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_url = 'uploads/' . $filename;
        }
    }

    if ($articleObj->createArticle($title, $description, $author_id, $image_url, $category_id)) {
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['message'] = "Error inserting article.";
        $_SESSION['status'] = '400';
        header("Location: ../articles_submitted.php");
        exit;
    }
}

if (isset($_POST['editArticleBtn'])) {
    $article_id = (int)$_POST['article_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id'] ?? null;
    $image_url = null;

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_url = 'uploads/' . $filename;
        }
    }

    if ($articleObj->updateArticle($article_id, $title, $description, $image_url, $category_id)) {
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['message'] = "Error updating article.";
        $_SESSION['status'] = '400';
        header("Location: ../index.php");
        exit;
    }
}

if (isset($_POST['deleteArticleBtn'])) {
    $article_id = (int)$_POST['article_id'];
    $article = $articleObj->getArticles($article_id);
    $ok = $articleObj->deleteArticle($article_id);

    if ($ok && $article) {
        $articleObj->notifyUser($article['author_id'], 'Your article "' . $article['title'] . '" was deleted by an admin.');
    }
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['updateArticleVisibility'])) {
    $article_id = (int)$_POST['article_id'];
    $status = $_POST['status'];
    echo $articleObj->updateArticleVisibility($article_id, $status);
    exit;
}

if (isset($_POST['decideEditRequest'])) {
    $request_id = (int)$_POST['request_id'];
    $accept = (int)$_POST['accept'] === 1;
    $articleObj->decideEditRequest($request_id, $accept);
    echo 1;
    exit;
}

if (isset($_POST['requestEditAccess'])) {
    $article_id = (int)$_POST['article_id'];
    $requester_id = $_SESSION['user_id'];
    $articleObj->requestEditAccess($article_id, $requester_id);
    header("Location: ../index.php");
    exit;
}

// ===================
// CATEGORY HANDLERS
// ===================

if (isset($_POST['insertCategoryBtn'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    if (!empty($name)) {
        $articleObj->createCategory($name);
    }
    header("Location: ../index.php"); 
    exit;
}

if (isset($_POST['updateCategoryBtn'])) {
    $category_id = (int)$_POST['category_id'];
    $name = htmlspecialchars(trim($_POST['name']));
    if ($category_id && !empty($name)) {
        $articleObj->updateCategory($category_id, $name);
    }
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['deleteCategoryBtn'])) {
    $category_id = (int)$_POST['category_id'];
    if ($category_id) {
        $articleObj->deleteCategory($category_id);
    }
    header("Location: ../index.php");
    exit;
}
