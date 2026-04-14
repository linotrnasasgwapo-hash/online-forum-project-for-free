<?php
// ===== THREADS API =====
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $category = $_GET['category'] ?? '';
    $search = $_GET['search'] ?? '';
    $sort = $_GET['sort'] ?? 'newest';
    $limit = min((int)($_GET['limit'] ?? 50), 100);
    $threadId = $_GET['id'] ?? '';

    // Single thread
    if ($threadId) {
        $thread = getThreadById($threadId);
        if (!$thread) {
            jsonResponse(['error' => 'Thread not found'], 404);
        }
        // Check if current user voted
        $voted = false;
        if (isLoggedIn()) {
            $voted = hasVoted($_SESSION['user_id'], $thread['id']);
        }
        $thread['user_voted'] = $voted;
        jsonResponse(['thread' => $thread]);
    }

    // List threads
    $where = '';
    $params = [];

    if ($category) {
        $where = 't.category_id = ?';
        $params[] = $category;
    }

    if ($search) {
        $searchWhere = "(t.title LIKE ? OR t.body LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $where = $where ? "$where AND $searchWhere" : $searchWhere;
    }

    switch ($sort) {
        case 'top': $order = 't.votes DESC'; break;
        case 'active': $order = 'reply_count DESC'; break;
        case 'oldest': $order = 't.created_at ASC'; break;
        default: $order = 't.created_at DESC';
    }

    $threads = getThreadsWithAuthor($where, $params, $order, $limit);

    // Check votes for logged-in user
    if (isLoggedIn()) {
        $db = getDB();
        foreach ($threads as &$t) {
            $t['user_voted'] = hasVoted($_SESSION['user_id'], $t['id']);
        }
    }

    jsonResponse(['threads' => $threads]);

} elseif ($method === 'POST') {
    requireAuth();
    $data = json_decode(file_get_contents('php://input'), true);

    $categoryId = trim($data['category_id'] ?? '');
    $title = trim($data['title'] ?? '');
    $body = trim($data['body'] ?? '');

    if (!$categoryId || strlen($title) < 10 || strlen($body) < 20) {
        jsonResponse(['error' => 'Category, title (min 10), and body (min 20) are required'], 400);
    }

    // Verify category exists
    if (!getCategoryById($categoryId)) {
        jsonResponse(['error' => 'Invalid category'], 400);
    }

    $db = getDB();
    $stmt = $db->prepare('INSERT INTO threads (category_id, title, body, author_id) VALUES (?, ?, ?, ?)');
    $stmt->execute([$categoryId, $title, $body, $_SESSION['user_id']]);
    $threadId = $db->lastInsertId();

    $thread = getThreadById($threadId);
    jsonResponse(['success' => true, 'thread' => $thread], 201);

} elseif ($method === 'DELETE') {
    requireAuth();
    $threadId = $_GET['id'] ?? '';
    if (!$threadId) {
        jsonResponse(['error' => 'Thread ID required'], 400);
    }

    $thread = getThreadById($threadId);
    if (!$thread) {
        jsonResponse(['error' => 'Thread not found'], 404);
    }

    if ($thread['author_id'] != $_SESSION['user_id']) {
        jsonResponse(['error' => 'Not authorized'], 403);
    }

    $db = getDB();
    $stmt = $db->prepare('DELETE FROM threads WHERE id = ?');
    $stmt->execute([$threadId]);

    jsonResponse(['success' => true, 'message' => 'Thread deleted']);

} else {
    jsonResponse(['error' => 'Method not allowed'], 405);
}
?>
