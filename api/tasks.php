<?php
require __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
  if ($userId <= 0) {
    respond(['error' => 'user_id is required'], 400);
  }

  $status = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : null;
  $allowed = ['open','done'];
  if ($status !== null && $status !== '' && !in_array($status, $allowed, true)) {
    respond(['error' => 'invalid status'], 400);
  }

  $sql = "SELECT id, user_id, title, status, created_at FROM tasks WHERE user_id = ?";
  $params = [$userId];

  if ($status) {
    $sql .= " AND status = ?";
    $params[] = $status;
  }

  $sql .= " ORDER BY id DESC";

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  respond($stmt->fetchAll());
}

if ($method === 'POST') {
  $in = json_input();
  if (!is_array($in) || $in === []) {
    $in = $_POST;
  }

  $userId = isset($in['user_id']) ? (int)$in['user_id'] : 0;
  $title  = isset($in['title']) ? trim($in['title']) : '';
  $status = isset($in['status']) ? strtolower(trim($in['status'])) : 'open';

  $allowed = ['open', 'done'];
  if (!in_array($status, $allowed, true)) {
    $status = 'open';
  }

  if ($userId <= 0 || $title === '') {
    respond(['error' => 'user_id and title are required'], 400);
  }

  try {
    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, status) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $title, $status]);

    respond([
      'id'      => (int)$pdo->lastInsertId(),
      'user_id' => $userId,
      'title'   => $title,
      'status'  => $status,
    ], 201);
  } catch (Throwable $e) {
    respond(['error' => 'insert failed', 'detail' => $e->getMessage()], 500);
  }
}

if ($method === 'PUT') {
  $in = json_input();
  if (!is_array($in) || $in === []) {
    parse_str(file_get_contents('php://input'), $in);
  }

  $id     = isset($in['id']) ? (int)$in['id'] : 0;
  $status = isset($in['status']) ? strtolower(trim($in['status'])) : null;

  $allowed = ['open','done'];
  if ($id <= 0 || $status === null || !in_array($status, $allowed, true)) {
    respond(['error' => 'id and valid status (open|done) are required'], 400);
  }

  $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
  $stmt->execute([$status, $id]);

  $stmt = $pdo->prepare("SELECT id, user_id, title, status, created_at FROM tasks WHERE id = ?");
  $stmt->execute([$id]);
  $row = $stmt->fetch();
  if (!$row) respond(['error' => 'task not found'], 404);
  respond($row);
}

if ($method === 'DELETE') {
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id <= 0) {
    $in = [];
    parse_str(file_get_contents('php://input'), $in);
    if (!$in || !isset($in['id'])) {
      $in = json_input();
    }
    if (is_array($in) && isset($in['id'])) {
      $id = (int)$in['id'];
    }
  }

  if ($id <= 0) {
    respond(['error' => 'id is required'], 400);
  }

  $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
  $stmt->execute([$id]);

  respond(['deleted' => $stmt->rowCount() > 0, 'id' => $id]);
}

respond(['error' => 'Method Not Allowed'], 405);
