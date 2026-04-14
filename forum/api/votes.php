<?php
// ===== VOTES API =====
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

requireAuth();

$data = json_decode(file_get_contents('php://input'), true);
$threadId = $data['thread_id'] ?? null;
$replyId = $data['reply_id'] ?? null;
$value = (int)($data['value'] ?? 1);
$userId = $_SESSION['user_id'];

// Clamp value to -1 or 1
$value = $value >= 0 ? 1 : -1;

$db = getDB();

if ($threadId) {
    // Check if thread exists
    $stmt = $db->prepare('SELECT id, votes FROM threads WHERE id = ?');
    $stmt->execute([$threadId]);
    $thread = $stmt->fetch();
    if (!$thread) {
        jsonResponse(['error' => 'Thread not found'], 404);
    }

    // Check if already voted
    if (hasVoted($userId, $threadId)) {
        jsonResponse(['error' => 'Already voted on this thread'], 409);
    }

    // Insert vote
    $stmt = $db->prepare('INSERT INTO votes (user_id, thread_id, value) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $threadId, $value]);

    // Update thread votes
    $stmt = $db->prepare('UPDATE threads SET votes = votes + ? WHERE id = ?');
    $stmt->execute([$value, $threadId]);

    $newVotes = $thread['votes'] + $value;
    jsonResponse(['success' => true, 'votes' => $newVotes]);

} elseif ($replyId) {
    // Check if reply exists
    $stmt = $db->prepare('SELECT id, votes FROM replies WHERE id = ?');
    $stmt->execute([$replyId]);
    $reply = $stmt->fetch();
    if (!$reply) {
        jsonResponse(['error' => 'Reply not found'], 404);
    }

    // Check if already voted
    if (hasVoted($userId, null, $replyId)) {
        jsonResponse(['error' => 'Already voted on this reply'], 409);
    }

    // Insert vote
    $stmt = $db->prepare('INSERT INTO votes (user_id, reply_id, value) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $replyId, $value]);

    // Update reply votes
    $stmt = $db->prepare('UPDATE replies SET votes = votes + ? WHERE id = ?');
    $stmt->execute([$value, $replyId]);

    $newVotes = $reply['votes'] + $value;
    jsonResponse(['success' => true, 'votes' => $newVotes]);

} else {
    jsonResponse(['error' => 'thread_id or reply_id is required'], 400);
}
?>
