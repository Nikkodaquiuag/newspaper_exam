<?php  
require_once 'Database.php';
require_once 'User.php';

/**
 * Handles article, category, notifications, and sharing features.
 * Extends Database for PDO-based queries.
 */
class Article extends Database {

    // =======================
    // ARTICLE METHODS
    // =======================

    /**
     * Creates a new article.
     */
    public function createArticle($title, $description, $author_id, $image_url = null, $category_id = null) {
        $sql = "INSERT INTO articles (title, content, author_id, image_url, category_id) 
                VALUES (?, ?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [$title, $description, $author_id, $image_url, $category_id]);
    }

    /**
     * Gets all articles or a single article by ID.
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, c.name AS category_name, u.username 
                    FROM articles a
                    LEFT JOIN categories c ON a.category_id = c.category_id
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    WHERE a.article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT a.*, c.name AS category_name, u.username 
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.category_id
                JOIN school_publication_users u ON a.author_id = u.user_id
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Gets only active (visible) articles.
     */
    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, c.name AS category_name, u.username 
                    FROM articles a
                    LEFT JOIN categories c ON a.category_id = c.category_id
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    WHERE a.article_id = ? AND a.is_active = 1";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT a.*, c.name AS category_name, u.username 
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.category_id
                JOIN school_publication_users u ON a.author_id = u.user_id
                WHERE a.is_active = 1 
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Gets articles created by a specific user.
     */
    public function getArticlesByUserID($user_id) {
        $sql = "SELECT a.*, c.name AS category_name, u.username 
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.category_id
                JOIN school_publication_users u ON a.author_id = u.user_id
                WHERE author_id = ? 
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     */
    public function updateArticle($id, $title, $content, $image_url = null, $category_id = null) {
        if ($image_url !== null) {
            $sql = "UPDATE articles 
                    SET title = ?, content = ?, image_url = ?, category_id = ? 
                    WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $image_url, $category_id, $id]);
        }
        $sql = "UPDATE articles 
                SET title = ?, content = ?, category_id = ? 
                WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$title, $content, $category_id, $id]);
    }

    /**
     * Updates only the category of an article.
     */
    public function updateArticleCategory($article_id, $category_id) {
        $sql = "UPDATE articles SET category_id = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$category_id, $article_id]);
    }

    /**
     * Updates the visibility (active/inactive) of an article.
     */
    public function updateArticleVisibility($id, $is_active) {
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$is_active, $id]);
    }

    /**
     * Deletes an article by ID.
     */
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    // ==========================
    // CATEGORY METHODS
    // ==========================

    /**
     * Creates a new category.
     */
    public function createCategory($name) {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        return $this->executeNonQuery($sql, [$name]);
    }

    /**
     * Gets all categories.
     */
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Gets a single category by ID.
     */
    public function getCategoryById($id) {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        return $this->executeQuerySingle($sql, [$id]);
    }

    /**
     * Updates a category.
     */
    public function updateCategory($id, $name) {
        $sql = "UPDATE categories SET name = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $id]);
    }

    /**
     * Deletes a category.
     */
    public function deleteCategory($id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    // ==========================
    // NOTIFICATIONS & SHARING
    // ==========================

    /**
     * Creates a notification for a user.
     */
    public function notifyUser($user_id, $message) {
        $sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $message]);
    }

    /**
     * Requests edit access for an article.
     */
    public function requestEditAccess($article_id, $requester_id) {
        $existing = $this->executeQuerySingle(
            "SELECT request_id FROM edit_requests 
             WHERE article_id = ? AND requester_id = ? AND status = 'pending'", 
            [$article_id, $requester_id]
        );
        if ($existing) {
            return true;
        }
        $sql = "INSERT INTO edit_requests (article_id, requester_id) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$article_id, $requester_id]);
    }

    /**
     * Decides whether to accept or reject an edit request.
     */
    public function decideEditRequest($request_id, $accept) {
        $req = $this->executeQuerySingle("SELECT * FROM edit_requests WHERE request_id = ?", [$request_id]);
        if (!$req) {
            return false;
        }
        $status = $accept ? 'accepted' : 'rejected';
        $this->executeNonQuery("UPDATE edit_requests SET status = ? WHERE request_id = ?", [$status, $request_id]);

        if ($accept) {
            $this->executeNonQuery(
                "INSERT IGNORE INTO shared_articles (article_id, shared_with_user_id) VALUES (?, ?)", 
                [$req['article_id'], $req['requester_id']]
            );
        }
        return true;
    }

    /**
     * Gets all articles shared with a specific user.
     */
    public function getSharedArticlesForUser($user_id) {
        $sql = "SELECT a.*, u.username AS author_name
                FROM shared_articles s
                JOIN articles a ON a.article_id = s.article_id
                JOIN school_publication_users u ON u.user_id = a.author_id
                WHERE s.shared_with_user_id = ?
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }
}
?>
