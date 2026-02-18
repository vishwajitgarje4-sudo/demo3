<?php
// register_handler.php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'errors' => ['Invalid request method']]);
    exit();
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$contact_number = trim($_POST['contact_number'] ?? '');
$location = trim($_POST['location'] ?? '');
$role = $_POST['role'] ?? 'farmer';

$errors = [];

if (empty($full_name)) {
    $errors[] = "Full name is required";
}

if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if (empty($password)) {
    $errors[] = "Password is required";
} elseif (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters";
}

if (empty($contact_number)) {
    $errors[] = "Contact number is required";
}

if (empty($location)) {
    $errors[] = "Location is required";
}

if (empty($errors)) {
    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered";
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("
                INSERT INTO users (full_name, email, password, contact_number, location, role) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$full_name, $email, $hashed_password, $contact_number, $location, $role]);
            
            $user_id = $pdo->lastInsertId();
            
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $full_name;
            $_SESSION['user_role'] = $role;
            
            echo json_encode(['success' => true, 'role' => $role]);
            exit();
        }
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
}

echo json_encode(['success' => false, 'errors' => $errors]);
exit();
?>