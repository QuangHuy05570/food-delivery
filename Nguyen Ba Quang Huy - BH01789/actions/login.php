<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Nhận dữ liệu từ form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Kiểm tra dữ liệu hợp lệ
$errors = [];
if (empty($username) || empty($password)) {
    $errors[] = 'Vui lòng điền đầy đủ thông tin.';
}

if (empty($errors)) {
    try {
        // Tìm user theo username hoặc email
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Thiết lập session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            // Chuyển hướng theo role
            if ($user['role'] === 'admin') {
                header('Location: /Food-express/admin/admin.php');
            } else {
                header('Location: /Food-express/index.php');
            }
            exit();
        } else {
            $errors[] = 'Thông tin đăng nhập không chính xác.';
        }
    } catch (PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        $errors[] = 'Lỗi hệ thống, vui lòng thử lại sau.';
    }
}

// Nếu có lỗi, quay lại trang đăng nhập
$_SESSION['login_errors'] = $errors;
header('Location: /Food-express/pages/login.php');
exit();
?>