<?php
// update_order.php
require_once 'config.php';

if (!isLoggedIn() || $_SESSION['user_role'] !== 'farmer') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? 0;
    $status = $_POST['status'] ?? '';
    
    $allowed_status = ['confirmed', 'cancelled', 'completed'];
    if (!in_array($status, $allowed_status)) {
        echo json_encode(['success' => false, 'error' => 'Invalid status']);
        exit();
    }
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    
    try {
        $stmt->execute([$status, $order_id]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>