<?php
header('Content-Type: application/json; charset=utf-8');

$dir = __DIR__;
$dbFile = $dir . '/todos.db';
try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE TABLE IF NOT EXISTS todos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        completed INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL
    )");
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB error', 'message' => $e->getMessage()]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

if ($method === 'GET') {
    // Return all todos
    $stmt = $pdo->query('SELECT id, title, completed, created_at FROM todos ORDER BY created_at DESC');
    $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    respond($todos);
}

if ($method === 'POST') {
    // Create a new todo
    $title = isset($input['title']) ? trim($input['title']) : '';
    if ($title === '') {
        respond(['error' => 'Title is required'], 400);
    }
    $stmt = $pdo->prepare('INSERT INTO todos (title, completed, created_at) VALUES (:title, 0, :created_at)');
    $created_at = date('c');
    $stmt->execute([':title' => $title, ':created_at' => $created_at]);
    $id = $pdo->lastInsertId();
    respond(['id' => (int)$id, 'title' => $title, 'completed' => 0, 'created_at' => $created_at], 201);
}

if ($method === 'PUT') {
    // Update a todo: expects id and fields in JSON body
    if (!isset($input['id'])) respond(['error' => 'id is required'], 400);
    $id = (int)$input['id'];
    $fields = [];
    $params = [':id' => $id];
    if (isset($input['title'])) { $fields[] = 'title = :title'; $params[':title'] = trim($input['title']); }
    if (isset($input['completed'])) { $fields[] = 'completed = :completed'; $params[':completed'] = $input['completed'] ? 1 : 0; }
    if (!$fields) respond(['error' => 'no fields to update'], 400);
    $sql = 'UPDATE todos SET ' . implode(', ', $fields) . ' WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    respond(['success' => true]);
}

if ($method === 'DELETE') {
    // Delete expects id in JSON body
    if (!isset($input['id'])) respond(['error' => 'id is required'], 400);
    $id = (int)$input['id'];
    $stmt = $pdo->prepare('DELETE FROM todos WHERE id = :id');
    $stmt->execute([':id' => $id]);
    respond(['success' => true]);
}

// If we reach here, method not allowed
respond(['error' => 'Method not allowed'], 405);
