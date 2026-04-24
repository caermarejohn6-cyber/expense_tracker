<?php
// api/expenses.php

session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized. Please log in.']);
    exit;
}

$userId = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getConnection();

switch ($method) {
    case 'GET':
        isset($_GET['id']) ? getOne($pdo, (int)$_GET['id'], $userId) : getAll($pdo, $userId);
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        create($pdo, $data, $userId);
        break;
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        update($pdo, (int)$_GET['id'], $data, $userId);
        break;
    case 'DELETE':
        remove($pdo, (int)$_GET['id'], $userId);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

// ── Get all expenses + summary ─────────────────────────────────────────────
function getAll($pdo, $userId) {
    $expenses = $pdo->prepare("
        SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, id DESC
    ");
    $expenses->execute([$userId]);

    $summary = $pdo->prepare("
        SELECT
            COUNT(*)                  AS total_count,
            COALESCE(SUM(amount), 0)  AS total_amount,
            COALESCE(AVG(amount), 0)  AS avg_amount
        FROM expenses WHERE user_id = ?
    ");
    $summary->execute([$userId]);

    $cats = $pdo->prepare("
        SELECT category, SUM(amount) AS total
        FROM expenses WHERE user_id = ?
        GROUP BY category ORDER BY total DESC
    ");
    $cats->execute([$userId]);

    echo json_encode([
        'expenses'   => $expenses->fetchAll(),
        'summary'    => $summary->fetch(),
        'categories' => $cats->fetchAll(),
    ]);
}

// ── Get single expense ────────────────────────────────────────────────────
function getOne($pdo, $id, $userId) {
    $stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    $expense = $stmt->fetch();

    if (!$expense) {
        http_response_code(404);
        echo json_encode(['error' => 'Expense not found']);
        return;
    }
    echo json_encode($expense);
}

// ── Create expense ────────────────────────────────────────────────────────
function create($pdo, $data, $userId) {
    if (!validate($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing or invalid fields']);
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO expenses (user_id, title, category, amount, expense_date, notes)
        VALUES (?, ?, ?, ?, ?, ?)
        RETURNING *
    ");
    $stmt->execute([
        $userId,
        trim($data['title']),
        trim($data['category']),
        (float)$data['amount'],
        $data['expense_date'],
        isset($data['notes']) ? trim($data['notes']) : null,
    ]);

    http_response_code(201);
    echo json_encode($stmt->fetch());
}

// ── Update expense ────────────────────────────────────────────────────────
function update($pdo, $id, $data, $userId) {
    if (!validate($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing or invalid fields']);
        return;
    }

    $stmt = $pdo->prepare("
        UPDATE expenses
        SET title = ?, category = ?, amount = ?, expense_date = ?, notes = ?
        WHERE id = ? AND user_id = ?
        RETURNING *
    ");
    $stmt->execute([
        trim($data['title']),
        trim($data['category']),
        (float)$data['amount'],
        $data['expense_date'],
        isset($data['notes']) ? trim($data['notes']) : null,
        $id,
        $userId,
    ]);

    $updated = $stmt->fetch();
    if (!$updated) {
        http_response_code(404);
        echo json_encode(['error' => 'Expense not found']);
        return;
    }
    echo json_encode($updated);
}

// ── Delete expense ────────────────────────────────────────────────────────
function remove($pdo, $id, $userId) {
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ? RETURNING id");
    $stmt->execute([$id, $userId]);

    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['error' => 'Expense not found']);
        return;
    }
    echo json_encode(['message' => 'Deleted successfully']);
}

// ── Validation ────────────────────────────────────────────────────────────
function validate($data) {
    return isset($data['title'], $data['category'], $data['amount'], $data['expense_date'])
        && $data['title'] !== ''
        && $data['category'] !== ''
        && is_numeric($data['amount'])
        && $data['amount'] > 0;
}
?>
