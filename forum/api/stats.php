<?php
// ===== STATS API =====
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$stats = getForumStats();
jsonResponse(['stats' => $stats]);
?>
