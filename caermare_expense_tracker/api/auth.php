<?php
// api/auth.php

session_start();
header('Content-Type: application/json');

require_once '../includes/db.php';

$action = $_GET['action'] ?? '';
$pdo    = getConnection();
$data   = json_decode(file_get_contents('php://input'), true);

switch ($action) {

    // ── Register ─────────────────────────────────────────────────────────────
    case 'register':
        $name     = trim($data['full_name'] ?? '');
        $email    = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (!$name || !$email || !$password) {
            http_response_code(400);
            echo json_encode(['error' => 'All fields are required']);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid email address']);
            exit;
        }

        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode(['error' => 'Password must be at least 6 characters']);
            exit;
        }

        // Check if email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Email already registered']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("
            INSERT INTO users (full_name, email, password)
            VALUES (?, ?, ?)
            RETURNING id, full_name, email
        ");
        $stmt->execute([$name, $email, $hash]);
        $user = $stmt->fetch();

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email']     = $user['email'];

        echo json_encode(['message' => 'Registered successfully', 'user' => $user]);
        break;

    // ── Login ─────────────────────────────────────────────────────────────────
    case 'login':
        $email    = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (!$email || !$password) {
            http_response_code(400);
            echo json_encode(['error' => 'Email and password are required']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid email or password']);
            exit;
        }

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email']     = $user['email'];

        echo json_encode(['message' => 'Login successful', 'user' => [
            'id'        => $user['id'],
            'full_name' => $user['full_name'],
            'email'     => $user['email'],
        ]]);
        break;

    // ── Logout ────────────────────────────────────────────────────────────────
    case 'logout':
        session_destroy();
        echo json_encode(['message' => 'Logged out']);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
}
?>
