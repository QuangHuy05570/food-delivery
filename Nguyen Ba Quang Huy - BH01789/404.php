<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Không tìm thấy trang - Food Express</title>
    <link rel="stylesheet" href="/Food-express/asset/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f6f8fa;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            text-align: center;
            background: #fff;
            padding: 3rem 2rem;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            max-width: 500px;
            width: 90%;
        }
        .logo {
            margin-bottom: 2rem;
        }
        .logo img {
            height: 80px;
            width: auto;
        }
        .error-code {
            font-size: 6rem;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 1rem;
        }
        .error-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 1rem;
        }
        .error-message {
            color: #666;
            margin-bottom: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="logo">
            <img src="/Food-express/asset/images/Logo-Btec.png" alt="Food Express Logo">
        </div>
        <div class="error-code">404</div>
        <h1 class="error-title">Không tìm thấy trang</h1>
        <p class="error-message">
            Trang bạn đang tìm kiếm không tồn tại hoặc đã được di chuyển.
        </p>
        <a href="/Food-express/index.php" class="btn">
            <i class="fas fa-home"></i> Về trang chủ
        </a>
    </div>
</body>
</html>
