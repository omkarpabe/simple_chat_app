<?php
// sendMessage.php - Save a new message to the database
require_once __DIR__.'/db.php';
header('Content-Type: application/json');

// Expect POST parameters
$sender_id   = isset($_POST['sender_id']) ? intval($_POST['sender_id']) : 0;
$receiver_id = isset($_POST['receiver_id']) ? intval($_POST['receiver_id']) : 0;
$message     = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($sender_id === 0 || $receiver_id === 0 || $message === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$stmt = $pdo->prepare('INSERT INTO messages (sender_id, receiver_id, message) VALUES (?,?,?)');
try {
    $stmt->execute([$sender_id, $receiver_id, $message]);
    echo json_encode(['success' => true, 'message' => 'Message saved']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error', 'details' => $e->getMessage()]);
}
?>
