<?php
require_once __DIR__ . '/config.php';

// ---- AUTH HELPERS ----
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? 'Guest',
        'username' => $_SESSION['user_username'] ?? 'guest',
        'bio' => $_SESSION['user_bio'] ?? '',
        'avatar_color' => $_SESSION['user_avatar_color'] ?? '#6C3BFF,#8B5FFF',
        'created_at' => $_SESSION['user_created_at'] ?? '',
    ];
}

function requireAuth() {
    if (!isLoggedIn()) {
        jsonResponse(['error' => 'Authentication required'], 401);
    }
}

// ---- SANITIZER ----
function sanitize($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

// ---- TIME AGO (PHP) ----
function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    if ($diff->y > 0) return $diff->y . 'y ago';
    if ($diff->m > 0) return $diff->m . 'mo ago';
    if ($diff->d > 0) return $diff->d . 'd ago';
    if ($diff->h > 0) return $diff->h . 'h ago';
    if ($diff->i > 0) return $diff->i . 'm ago';
    return 'just now';
}

// ---- AVATAR INITIALS ----
function getInitials($name) {
    $parts = explode(' ', $name);
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    return $initials;
}

// ---- CATEGORY HELPERS ----
function getAllCategories() {
    $db = getDB();
    return $db->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();
}

function getCategoryById($id) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// ---- THREAD HELPERS ----
function getThreadsWithAuthor($where = '', $params = [], $order = 'created_at DESC', $limit = 50) {
    $db = getDB();
    $sql = "SELECT t.*, u.name AS author_name, u.username AS author_username, u.avatar_color,
            (SELECT COUNT(*) FROM replies WHERE thread_id = t.id) AS reply_count
            FROM threads t
            JOIN users u ON t.author_id = u.id
            " . ($where ? "WHERE $where" : "") . "
            ORDER BY $order
            LIMIT $limit";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getThreadById($id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT t.*, u.name AS author_name, u.username AS author_username, u.avatar_color,
        (SELECT COUNT(*) FROM replies WHERE thread_id = t.id) AS reply_count
        FROM threads t JOIN users u ON t.author_id = u.id WHERE t.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getCategoryThreadCount($catId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) FROM threads WHERE category_id = ?');
    $stmt->execute([$catId]);
    return $stmt->fetchColumn();
}

function getCategoryReplyCount($catId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) FROM replies r JOIN threads t ON r.thread_id = t.id WHERE t.category_id = ?');
    $stmt->execute([$catId]);
    return $stmt->fetchColumn();
}

// ---- REPLY HELPERS ----
function getRepliesByThread($threadId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT r.*, u.name AS author_name, u.username AS author_username, u.avatar_color
        FROM replies r JOIN users u ON r.author_id = u.id WHERE r.thread_id = ? ORDER BY r.created_at ASC");
    $stmt->execute([$threadId]);
    return $stmt->fetchAll();
}

// ---- STATS ----
function getForumStats() {
    $db = getDB();
    return [
        'threads' => (int) $db->query('SELECT COUNT(*) FROM threads')->fetchColumn(),
        'replies' => (int) $db->query('SELECT COUNT(*) FROM replies')->fetchColumn(),
        'users' => (int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    ];
}

// ---- VOTE CHECK ----
function hasVoted($userId, $threadId = null, $replyId = null) {
    $db = getDB();
    if ($threadId) {
        $stmt = $db->prepare('SELECT id FROM votes WHERE user_id = ? AND thread_id = ?');
        $stmt->execute([$userId, $threadId]);
    } else {
        $stmt = $db->prepare('SELECT id FROM votes WHERE user_id = ? AND reply_id = ?');
        $stmt->execute([$userId, $replyId]);
    }
    return $stmt->fetch() !== false;
}
?>
