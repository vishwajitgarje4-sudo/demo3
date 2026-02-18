<?php
// upload_product.php
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in and is farmer
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Please login first']);
    exit();
}

if ($_SESSION['user_role'] !== 'farmer') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Only farmers can upload products']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_name = trim($_POST['product_name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $unit = $_POST['unit'] ?? 'kg';
    $quantity = trim($_POST['quantity'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    // Validate inputs
    if (empty($product_name) || empty($category) || $price <= 0 || empty($quantity)) {
        echo json_encode(['success' => false, 'error' => 'Please fill all required fields']);
        exit();
    }
    
    // Handle image upload
    $image_path = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $file_type = $_FILES['product_image']['type'];
        $file_size = $_FILES['product_image']['size'];
        
        // Validate file type
        if (!in_array($file_type, $allowed_types)) {
            echo json_encode(['success' => false, 'error' => 'Only JPG, PNG and GIF images are allowed']);
            exit();
        }
        
        // Validate file size (max 5MB)
        if ($file_size > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'error' => 'Image size should be less than 5MB']);
            exit();
        }
        
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $file_extension;
        $target_path = $upload_dir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_path)) {
            $image_path = $target_path;
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to upload image']);
            exit();
        }
    }
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO products (user_id, product_name, category, price, unit, quantity, description, image_path) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([$user_id, $product_name, $category, $price, $unit, $quantity, $description, $image_path]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        error_log("Upload error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Failed to upload product']);
    }
}
?>