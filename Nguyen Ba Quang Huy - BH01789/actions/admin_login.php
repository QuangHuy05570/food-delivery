<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Mật khẩu admin (có thể thay đổi)
$admin_password = 'admin123';

// Nhận mật khẩu từ form
$input_password = $_POST['admin_password'] ?? '';

// Kiểm tra mật khẩu
if ($input_password === $admin_password) {
    // Tạo session admin
    $_SESSION['user'] = [
        'id' => 'admin',
        'username' => 'Admin',
        'email' => 'admin@foodexpress.com',
        'role' => 'admin'
    ];
    
    // Chuyển hướng đến trang admin
    header('Location: /Food-express/admin/admin.php');
    exit();
} else {
    // Mật khẩu sai, quay lại trang chủ với thông báo lỗi
    $_SESSION['admin_error'] = 'Mật khẩu admin không đúng!';
    header('Location: /Food-express/index.php');
    exit();
}
?>
