<?php
// ===== AUTH API =====
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if ($action === 'login') {
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';

        if (!$username || !$password) {
            jsonResponse(['error' => 'Username and password are required'], 400);
        }

        $db = getDB();
        $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            jsonResponse(['error' => 'Invalid username or password'], 401);
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_bio'] = $user['bio'];
        $_SESSION['user_avatar_color'] = $user['avatar_color'];
        $_SESSION['user_created_at'] = $user['created_at'];

        jsonResponse([
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'username' => $user['username'],
                'bio' => $user['bio'],
                'avatar_color' => $user['avatar_color'],
            ]
        ]);

    } elseif ($action === 'register') {
        $name = trim($data['name'] ?? '');
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';

        if (!$name || !$username || strlen($password) < 6) {
            jsonResponse(['error' => 'All fields required. Password min 6 chars.'], 400);
        }

        $db = getDB();
        // Check if username exists
        $stmt = $db->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            jsonResponse(['error' => 'Username already taken'], 409);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $colors = ['#6C3BFF,#8B5FFF', '#FF6B35,#FF9A6C', '#00D9A5,#00B88A', '#FF6BFF,#CC44CC', '#FFB800,#FF9900'];
        $color = $colors[array_rand($colors)];

        $stmt = $db->prepare('INSERT INTO users (name, username, password, avatar_color) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $username, $hash, $color]);
        $userId = $db->lastInsertId();

        // Set session
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_username'] = $username;
        $_SESSION['user_bio'] = 'New member 👋';
        $_SESSION['user_avatar_color'] = $color;
        $_SESSION['user_created_at'] = date('Y-m-d H:i:s');

        jsonResponse([
            'success' => true,
            'user' => [
                'id' => $userId,
                'name' => $name,
                'username' => $username,
                'bio' => 'New member 👋',
                'avatar_color' => $color,
            ]
        ], 201);

    } else {
        jsonResponse(['error' => 'Invalid action'], 400);
    }

} elseif ($method === 'GET') {
    if ($action === 'logout') {
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Logged out']);
    } elseif ($action === 'me') {
        $user = getCurrentUser();
        if ($user) {
            jsonResponse(['loggedIn' => true, 'user' => $user]);
        } else {
            jsonResponse(['loggedIn' => false]);
        }
    } else {
        jsonResponse(['error' => 'Invalid action'], 400);
    }
} else {
    jsonResponse(['error' => 'Method not allowed'], 405);
}
?>
