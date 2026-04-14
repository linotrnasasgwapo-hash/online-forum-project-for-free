<?php
// ===== REPLIES API =====
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $threadId = $_GET['thread_id'] ?? '';
    if (!$threadId) {
        jsonResponse(['error' => 'thread_id required'], 400);
    }

    $replies = getRepliesByThread($threadId);

    // Check votes for logged-in user
    if (isLoggedIn()) {
        foreach ($replies as &$r) {
            $r['user_voted'] = hasVoted($_SESSION['user_id'], null, $r['id']);
        }
    }

    jsonResponse(['replies' => $replies]);

} elseif ($method === 'POST') {
    requireAuth();
    $data = json_decode(file_get_contents('php://input'), true);

    $threadId = (int)($data['thread_id'] ?? 0);
    $body = trim($data['body'] ?? '');

    if (!$threadId || !$body) {
        jsonResponse(['error' => 'thread_id and body are required'], 400);
    }

    // Verify thread exists
    $thread = getThreadById($threadId);
    if (!$thread) {
        jsonResponse(['error' => 'Thread not found'], 404);
    }

    $db = getDB();
    $stmt = $db->prepare('INSERT INTO replies (thread_id, body, author_id) VALUES (?, ?, ?)');
    $stmt->execute([$threadId, $body, $_SESSION['user_id']]);
    $replyId = $db->lastInsertId();

    // Fetch the reply with author
    $stmt = $db->prepare("SELECT r.*, u.name AS author_name, u.username AS author_username, u.avatar_color
        FROM replies r JOIN users u ON r.author_id = u.id WHERE r.id = ?");
    $stmt->execute([$replyId]);
    $reply = $stmt->fetch();

    jsonResponse(['success' => true, 'reply' => $reply], 201);

} elseif ($method === 'DELETE') {
    requireAuth();
    $replyId = $_GET['id'] ?? '';
    if (!$replyId) {
        jsonResponse(['error' => 'Reply ID required'], 400);
    }

    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM replies WHERE id = ?');
    $stmt->execute([$replyId]);
    $reply = $stmt->fetch();

    if (!$reply) {
        jsonResponse(['error' => 'Reply not found'], 404);
    }
    if ($reply['author_id'] != $_SESSION['user_id']) {
        jsonResponse(['error' => 'Not authorized'], 403);
    }

    $stmt = $db->prepare('DELETE FROM replies WHERE id = ?');
    $stmt->execute([$replyId]);

    jsonResponse(['success' => true, 'message' => 'Reply deleted']);

} else {
    jsonResponse(['error' => 'Method not allowed'], 405);
}
?>
