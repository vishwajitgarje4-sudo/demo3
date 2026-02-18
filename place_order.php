<?php
// place_order.php
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Please login first']);
    exit();
}

if ($_SESSION['user_role'] !== 'merchant') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Only merchants can place orders']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buyer_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity = trim($_POST['quantity'] ?? '');
    $total_price = floatval($_POST['total_price'] ?? 0);
    
    if (!$product_id || empty($quantity) || $total_price <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid order details']);
        exit();
    }
    
    try {
        // Check if product exists and is available
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'available'");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if (!$product) {
            echo json_encode(['success' => false, 'error' => 'Product not available']);
            exit();
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO orders (buyer_id, product_id, quantity, total_price, status) 
            VALUES (?, ?, ?, ?, 'pending')
        ");
        
        $stmt->execute([$buyer_id, $product_id, $quantity, $total_price]);
        
        // Send automatic message to farmer
        $message = "New order placed for " . $product['product_name'] . " - Quantity: " . $quantity;
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$buyer_id, $product['user_id'], $message]);
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        error_log("Order error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Database error occurred']);
    }
}
?>