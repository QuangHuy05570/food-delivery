<?php
if (isset($_GET['id'])) {
    $item_id = $_GET['id'];
    // Kết nối CSDL và xóa sản phẩm ở đây (bạn cần bổ sung code xử lý)
    // ...
    $deleted = true;
} else {
    $deleted = false;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xóa sản phẩm khỏi giỏ hàng</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body {
            background: #f6f8fa;
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
        }
        .container {
            max-width: 420px;
            margin: 60px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            padding: 36px 32px 28px 32px;
            text-align: center;
        }
        h2 {
            color: #2d3748;
            margin-bottom: 18px;
        }
        p {
            color: #444;
            font-size: 1.1em;
            margin-bottom: 24px;
        }
        a {
            display: inline-block;
            padding: 10px 28px;
            background: #ff7043;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
            margin-top: 10px;
        }
        a:hover {
            background: #ff5722;
        }
        .icon {
            font-size: 48px;
            margin-bottom: 16px;
            display: block;
        }
        .success { color: #43a047; }
        .error { color: #e53935; }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($deleted): ?>
            <span class="icon success">&#10003;</span>
            <h2>Đã xóa sản phẩm!</h2>
            <p>Sản phẩm đã được xóa khỏi giỏ hàng của bạn.</p>
            <a href="../cart.php">Quay lại giỏ hàng</a>
        <?php else: ?>
            <span class="icon error">&#10060;</span>
            <h2>Lỗi xóa sản phẩm</h2>
            <p>Không tìm thấy sản phẩm để xóa.</p>
            <a href="../cart.php">Quay lại giỏ hàng</a>
        <?php endif; ?>
    </div>
</body>
</html>