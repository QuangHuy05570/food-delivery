<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Express - Giao đồ ăn nhanh chóng</title>
    <link rel="icon" type="image/png" href="/Food-express/asset/images/Logo-Btec.png">
    <link rel="stylesheet" href="/Food-express/asset/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="/Food-express/index.php">
                        <img src="/Food-express/asset/images/Logo-Btec.png" alt="Food Express Logo" style="height: 40px; width: auto;">
                        <span>Food Express</span>
                    </a>
                </div>
                
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="/Food-express/index.php" class="nav-link">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a href="/Food-express/pages/menu.php" class="nav-link">Thực đơn</a>
                    </li>
                    <li class="nav-item">
                        <a href="#about" class="nav-link">Về chúng tôi</a>
                    </li>
                    <li class="nav-item">
                        <a href="#contact" class="nav-link">Liên hệ</a>
                    </li>
                </ul>
                
                <div class="nav-actions">
                    <a href="/Food-express/pages/cart.php" class="cart-btn">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo $cart_count; ?></span>
                    </a>
                    <?php if(isset($_SESSION['user'])): ?>
                        <div class="user-menu">
                            <button class="user-btn">
                                <i class="fas fa-user"></i>
                                <span><?php echo $_SESSION['user']['username']; ?></span>
                            </button>
                            <div class="user-dropdown">
                                <a href="/Food-express/pages/profile.php">Hồ sơ</a>
                                <a href="/Food-express/pages/orders.php">Đơn hàng</a>
                                <?php if($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="/Food-express/admin/admin.php">Quản trị</a>
                                <?php endif; ?>
                                <a href="/Food-express/actions/logout.php">Đăng xuất</a>
                            </div>
                        </div>
                        <?php if($_SESSION['user']['role'] !== 'admin'): ?>
                            <button id="admin-login-btn" class="admin-btn" title="Đăng nhập Admin">
                                <i class="fas fa-cog"></i>
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="/Food-express/pages/login.php" class="login-btn">Đăng nhập</a>
                        <button id="admin-login-btn" class="admin-btn" title="Đăng nhập Admin">
                            <i class="fas fa-cog"></i>
                        </button>
                    <?php endif; ?>
                </div>
                
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Admin Login Modal -->
    <div id="admin-modal" class="admin-modal" style="display: none;">
        <div class="admin-modal-content">
            <div class="admin-modal-header">
                <h3>Đăng nhập Admin</h3>
                <span class="admin-modal-close">&times;</span>
            </div>
            <form id="admin-login-form" action="/Food-express/actions/admin_login.php" method="POST">
                <div class="form-group">
                    <label for="admin-password">Mật khẩu Admin:</label>
                    <input type="password" id="admin-password" name="admin_password" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Đăng nhập</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Admin Modal Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const adminBtn = document.getElementById('admin-login-btn');
            const adminModal = document.getElementById('admin-modal');
            const closeBtn = document.querySelector('.admin-modal-close');
            const adminForm = document.getElementById('admin-login-form');

            // Open modal
            if (adminBtn) {
                adminBtn.addEventListener('click', function() {
                    adminModal.style.display = 'flex';
                    document.getElementById('admin-password').focus();
                });
            }

            // Close modal
            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    adminModal.style.display = 'none';
                });
            }

            // Close modal when clicking outside
            if (adminModal) {
                adminModal.addEventListener('click', function(e) {
                    if (e.target === adminModal) {
                        adminModal.style.display = 'none';
                    }
                });
            }

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && adminModal.style.display === 'flex') {
                    adminModal.style.display = 'none';
                }
            });
        });
    </script>
