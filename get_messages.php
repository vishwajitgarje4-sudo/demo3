<?php
// get_messages.php
require_once 'config.php';

if (!isLoggedIn()) {
    http_response_code(401);
    exit();
}

$user_id = $_SESSION['user_id'];
$receiver_id = $_GET['receiver_id'] ?? 0;

if (!$receiver_id) {
    echo json_encode([]);
    exit();
}

// Get messages between current user and selected user
$stmt = $pdo->prepare("
    SELECT m.*, 
           u1.full_name as sender_name, u1.role as sender_role,
           u2.full_name as receiver_name, u2.role as receiver_role,
           DATE_FORMAT(m.created_at, '%h:%i %p') as time
    FROM messages m
    JOIN users u1 ON m.sender_id = u1.id
    JOIN users u2 ON m.receiver_id = u2.id
    WHERE (m.sender_id = ? AND m.receiver_id = ?) 
       OR (m.sender_id = ? AND m.receiver_id = ?)
    ORDER BY m.created_at ASC
");

$stmt->execute([$user_id, $receiver_id, $receiver_id, $user_id]);
$messages = $stmt->fetchAll();

// Mark messages as read
$stmt = $pdo->prepare("
    UPDATE messages SET is_read = TRUE 
    WHERE sender_id = ? AND receiver_id = ? AND is_read = FALSE
");
$stmt->execute([$receiver_id, $user_id]);

echo json_encode($messages);
?>