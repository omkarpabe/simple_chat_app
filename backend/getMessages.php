<?php
// getMessages.php - Retrieve chat history between two users
require_once __DIR__.'/db.php';
header('Content-Type: application/json');

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$chat_with = isset($_GET['chat_with']) ? intval($_GET['chat_with']) : 0;
if ($user_id === 0 || $chat_with === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$sql = "SELECT m.id, m.sender_id, m.receiver_id, m.message, m.created_at,
        s.name AS sender_name, r.name AS receiver_name
        FROM messages m
        JOIN users s ON m.sender_id = s.id
        JOIN users r ON m.receiver_id = r.id
        WHERE (m.sender_id = :uid AND m.receiver_id = :cid)
           OR (m.sender_id = :cid AND m.receiver_id = :uid)
        ORDER BY m.created_at ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['uid'=>$user_id, 'cid'=>$chat_with]);
$messages = $stmt->fetchAll();

echo json_encode(['messages' => $messages]);
?>
