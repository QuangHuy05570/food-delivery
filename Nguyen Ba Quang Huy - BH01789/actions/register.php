<?php
session_start();
require_once '../includes/db.php';

// Nhận dữ liệu từ form
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Kiểm tra dữ liệu hợp lệ
$errors = [];
if ($username === '' || $email === '' || $phone === '' || $address === '' || $password === '' || $confirm_password === '') {
    $errors[] = 'Vui lòng điền đầy đủ thông tin.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email không hợp lệ.';
}
if (!preg_match('/^0[0-9]{9,10}$/', $phone)) {
    $errors[] = 'Số điện thoại không hợp lệ.';
}
if ($password !== $confirm_password) {
    $errors[] = 'Mật khẩu nhập lại không khớp.';
}
if (strlen($password) < 6) {
    $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
}

// Kiểm tra username/email đã tồn tại
if (empty($errors)) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        $errors[] = 'Tên đăng nhập hoặc email đã tồn tại.';
    }
}

// Nếu có lỗi, lưu vào session và chuyển về trang đăng ký
if (!empty($errors)) {
    $_SESSION['register_error'] = implode('<br>', $errors);
    header('Location: ../pages/register.php');
    exit;
}

// Lưu user mới vào DB
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
try {
    $stmt = $pdo->prepare('INSERT INTO users (username, email, phone, address, password) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$username, $email, $phone, $address, $hashed_password]);
} catch (PDOException $e) {
    $_SESSION['register_error'] = 'Lỗi khi lưu dữ liệu. Có thể thiếu cột phone hoặc address trong bảng users.';
    header('Location: ../pages/register.php');
    exit;
}

$_SESSION['register_success'] = 'Đăng ký thành công! Bạn có thể đăng nhập.';
header('Location: ../pages/login.php');
exit;
