<?php
require_once 'Database.php';

class Article extends Database {

    // Create new article
    public function createArticle($title, $content, $author_id, $category_id, $image_url = null) {
        $sql = "INSERT INTO articles (title, content, image_url, author_id, category_id, is_active, created_at) 
                VALUES (?, ?, ?, ?, ?, 0, NOW())";
        return $this->executeNonQuery($sql, [$title, $content, $image_url, $author_id, $category_id]);
    }

    // Get article(s)
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, c.name, u.username 
                    FROM articles a
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    LEFT JOIN categories c ON a.category_id = c.category_id
                    WHERE a.article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, c.name, u.username 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    // Get active articles
    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, c.name, u.username 
                    FROM articles a
                    JOIN school_publication_users u ON a.author_id = u.user_id
                    LEFT JOIN categories c ON a.category_id = c.category_id
                    WHERE a.article_id = ? AND a.is_active = 1";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, c.name, u.username 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.is_active = 1
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql);
    }

    // Get articles by user
    public function getArticlesByUserID($user_id) {
        $sql = "SELECT a.*, c.name, u.username 
                FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE a.author_id = ?
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    // Update article with category
    public function updateArticle($id, $title = null, $content = null, $category_id = null, $image_url = null) {
        $fields = [];
        $params = [];

        if ($title !== null) { $fields[] = "title = ?"; $params[] = $title; }
        if ($content !== null) { $fields[] = "content = ?"; $params[] = $content; }
        if ($image_url !== null) { $fields[] = "image_url = ?"; $params[] = $image_url; }
        if ($category_id !== null) { $fields[] = "category_id = ?"; $params[] = $category_id; }

        if (empty($fields)) return false;

        $sql = "UPDATE articles SET " . implode(", ", $fields) . " WHERE article_id = ?";
        $params[] = $id;

        return $this->executeNonQuery($sql, $params);
    }

    // Update article visibility
    public function updateArticleVisibility($id, $is_active) {
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [(int)$is_active, $id]);
    }

    // Delete article
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    // Notifications
    public function notifyUser($user_id, $message) {
        $sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $message]);
    }

    // Shared articles
    public function getSharedArticlesForUser($user_id) {
        $sql = "SELECT a.*, u.username AS author_name, c.name
                FROM shared_articles s
                JOIN articles a ON a.article_id = s.article_id
                JOIN school_publication_users u ON u.user_id = a.author_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE s.shared_with_user_id = ?
                ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    // Check edit permission
    public function userCanEdit($user_id, $article_id) {
        $own = $this->executeQuerySingle(
            "SELECT article_id FROM articles WHERE article_id = ? AND author_id = ?",
            [$article_id, $user_id]
        );
        if ($own) return true;

        $shared = $this->executeQuerySingle(
            "SELECT id FROM shared_articles WHERE article_id = ? AND shared_with_user_id = ?",
            [$article_id, $user_id]
        );
        return (bool)$shared;
    }

    // Notifications for a user
    public function getNotificationsByUser($user_id) {
        $sql = "SELECT notification_id, message, is_read, created_at
                FROM notifications
                WHERE user_id = ?
                ORDER BY created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    // All categories
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }

    // ✅ New: Update only the category of an article
    public function updateArticleCategory($article_id, $category_id) {
        $sql = "UPDATE articles SET category_id = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$category_id, $article_id]);
    }
}
