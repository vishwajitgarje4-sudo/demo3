<?php
// login_handler.php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'errors' => ['Invalid request method']]);
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'farmer';

$errors = [];

if (empty($email)) {
    $errors[] = "Email is required";
}

if (empty($password)) {
    $errors[] = "Password is required";
}

if (empty($errors)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
        $stmt->execute([$email, $role]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            echo json_encode(['success' => true, 'role' => $user['role']]);
            exit();
        } else {
            $errors[] = "Invalid email or password";
        }
    } catch (PDOException $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
}

echo json_encode(['success' => false, 'errors' => $errors]);
exit();
?>