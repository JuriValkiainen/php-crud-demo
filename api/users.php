<?php
require __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $stmt = $pdo->query("SELECT id, name, email, created_at FROM users ORDER BY id DESC");
  respond($stmt->fetchAll());
}

if ($method === 'POST') {
	$in = json_input();
	if (!is_array($in) || $in === []) {
		$in = $_POST;
	}
	
	$name = isset($in['name']) ? trim($in['name']) : '';
	$email = isset($in['email']) ? trim($in['email']) : '';
	
	if ($name === '' || $email === '') {
		respond(['error' => 'name and email are required'], 400);
	}
	
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(['error' => 'invalid email'], 400);
  }

  $email = strtolower($email);

  try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->execute([$name, $email]);
    respond(['id' => (int)$pdo->lastInsertId(), 'name' => $name, 'email' => $email], 201);

  } catch (Throwable $e) {
    if ($e instanceof PDOException && $e->getCode() === '23000') {
      respond(['error' => 'email must be unique'], 409);
    }
    respond(['error' => 'insert failed', 'detail' => $e->getMessage()], 500);
  }
}

respond(['error' => 'Method Not Allowed'], 405);
