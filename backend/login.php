<?php
// login.php - Simple endpoint to fetch user info (hardcoded for POC)
require_once __DIR__.'/db.php';
header('Content-Type: application/json');

// Expect GET parameter id
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing user id']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if ($user) {
    echo json_encode($user);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'User not found']);
}
?>
