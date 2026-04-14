<?php
// ===== VIEW INCREMENT API =====
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$threadId = (int)($data['thread_id'] ?? 0);

if (!$threadId) {
    jsonResponse(['error' => 'thread_id required'], 400);
}

$db = getDB();
$stmt = $db->prepare('UPDATE threads SET views = views + 1 WHERE id = ?');
$stmt->execute([$threadId]);

jsonResponse(['success' => true]);
?>
