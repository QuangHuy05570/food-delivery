<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /Food-express/pages/login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng - Food Express</title>
    <link rel="icon" type="image/png" href="../asset/images/Logo-Btec.png">
    <link rel="stylesheet" href="../asset/css/style.css">
    <style>
        body {
            background: #f6f8fa;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .admin-container {
            max-width: 1100px;
            margin: 50px auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            padding: 36px 40px 32px 40px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        .admin-header h1 {
            color: #e74c3c;
            font-size: 2.2rem;
            font-weight: 700;
        }
        .admin-nav {
            margin-bottom: 32px;
            display: flex;
            gap: 18px;
        }
        .admin-nav a {
            padding: 10px 22px;
            background: #e74c3c;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }
        .admin-nav a:hover {
            background: #c0392b;
        }
        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .users-table th,
        .users-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .users-table th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .role-admin { color: #e74c3c; font-weight: bold; }
        .role-user { color: #27ae60; }
        .logout-btn {
            background: #888;
            color: #fff;
            padding: 8px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            margin-left: 18px;
        }
        .logout-btn:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div style="display: flex; align-items: center; gap: 15px;">
                <img src="../asset/images/Logo-Btec.png" alt="Food Express Logo" style="height: 50px; width: auto;">
                <h1>Quản lý người dùng</h1>
            </div>
            <div>
                <span style="color:#333;font-weight:500;">Xin chào, Admin</span>
                <a href="../actions/logout.php" class="logout-btn">Đăng xuất</a>
            </div>
        </div>
        <nav class="admin-nav">
            <a href="admin.php">Trang chủ</a>
            <a href="sales-statistics.php">Tổng quan</a>
            <a href="add-food.php">Quản lý món ăn</a>
            <a href="manage-orders.php">Quản lý đơn hàng</a>
        </nav>
        
        <div style="text-align: center; color: #666; padding: 50px;">
            <h3>Chức năng quản lý người dùng</h3>
            <p>Chức năng này sẽ được phát triển trong tương lai.</p>
            <p>Bạn có thể xem danh sách người dùng, quản lý quyền truy cập, và thống kê người dùng.</p>
        </div>
    </div>
</body>
</html>
