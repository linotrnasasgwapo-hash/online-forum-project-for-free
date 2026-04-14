<?php
// ===== CONTACTS API =====
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$subject = trim($data['subject'] ?? '');
$message = trim($data['message'] ?? '');

if (!$name) jsonResponse(['error' => 'Name is required'], 400);
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(['error' => 'Valid email is required'], 400);
if (!$subject) jsonResponse(['error' => 'Subject is required'], 400);
if (strlen($message) < 10) jsonResponse(['error' => 'Message must be at least 10 characters'], 400);

$db = getDB();
$stmt = $db->prepare('INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $email, $subject, $message]);

jsonResponse(['success' => true, 'message' => 'Message sent successfully'], 201);
?>
