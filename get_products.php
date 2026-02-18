<?php
// get_products.php
require_once 'config.php';

// Set headers
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Check if user is logged in (optional - remove if you want public access)
    // if (!isLoggedIn()) {
    //     http_response_code(401);
    //     echo json_encode(['error' => 'Please login first']);
    //     exit();
    // }

    // Test database connection
    if (!isset($pdo) || !$pdo) {
        throw new Exception('Database connection failed');
    }

    // First, check if there are any products at all
    $checkStmt = $pdo->query("SELECT COUNT(*) as total FROM products");
    $totalProducts = $checkStmt->fetch(PDO::FETCH_ASSOC);
    error_log("Total products in database: " . $totalProducts['total']);

    // Get all available products with farmer details
    $query = "
        SELECT 
            p.id,
            p.user_id,
            p.product_name,
            p.category,
            p.price,
            p.unit,
            p.quantity,
            p.description,
            p.image_path,
            p.status,
            p.created_at,
            u.full_name as farmer_name,
            u.contact_number as farmer_contact,
            u.location as farmer_location
        FROM products p
        LEFT JOIN users u ON p.user_id = u.id
        WHERE p.status = 'available' OR p.status IS NULL
        ORDER BY p.created_at DESC
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    error_log("Available products found: " . count($products));
    
    // Process each product
    foreach ($products as &$product) {
        // Ensure all fields exist
        $product['product_name'] = $product['product_name'] ?? 'Unnamed Product';
        $product['category'] = $product['category'] ?? 'Other';
        $product['price'] = isset($product['price']) ? number_format((float)$product['price'], 2) : '0.00';
        $product['unit'] = $product['unit'] ?? 'kg';
        $product['quantity'] = $product['quantity'] ?? '0';
        $product['farmer_name'] = $product['farmer_name'] ?? 'Unknown Farmer';
        
        // Handle image path
        if (!empty($product['image_path']) && file_exists($product['image_path'])) {
            // Image exists
        } else {
            $product['image_path'] = ''; // No image
        }
        
        // Add a default image URL if you have one
        // $product['default_image'] = 'assets/default-product.png';
    }
    
    // Return products (even if empty array)
    echo json_encode([
        'success' => true,
        'count' => count($products),
        'data' => $products
    ]);
    
} catch (PDOException $e) {
    error_log("Database error in get_products.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error occurred',
        'message' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("General error in get_products.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>