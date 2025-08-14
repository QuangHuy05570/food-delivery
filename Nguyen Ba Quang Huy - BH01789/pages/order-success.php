<?php include '../includes/header.php'; ?>
<div class="container" style="margin-top:140px;max-width:500px;">
    <div style="background:#fff;padding:3rem 2rem 2rem 2rem;border-radius:18px;box-shadow:0 8px 32px rgba(0,0,0,0.12);text-align:center;">
        <div style="margin-bottom:2rem;">
            <img src="../asset/images/Logo-Btec.png" alt="Food Express Logo" style="height: 80px; width: auto; margin-bottom: 1rem;">
        </div>
        <div style="color:#27ae60;font-size:4rem;margin-bottom:1rem;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2 style="color:#e74c3c;font-weight:700;margin-bottom:1rem;">Đặt hàng thành công!</h2>
        <p style="color:#666;font-size:1.1rem;margin-bottom:2rem;">
            Cảm ơn bạn đã đặt hàng. Chúng tôi sẽ xử lý đơn hàng của bạn trong thời gian sớm nhất.
        </p>
        <div style="background:#f8f9fa;padding:1.5rem;border-radius:10px;margin-bottom:2rem;">
            <h4 style="color:#333;margin-bottom:0.5rem;">Thông tin đơn hàng</h4>
            <p style="color:#666;margin:0;">
                Mã đơn hàng: <strong><?php echo isset($_SESSION['order_number']) ? $_SESSION['order_number'] : 'N/A'; ?></strong>
            </p>
        </div>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="menu.php" class="btn btn-primary" style="padding:0.8rem 1.5rem;">Tiếp tục mua sắm</a>
            <a href="orders.php" class="btn btn-secondary" style="padding:0.8rem 1.5rem;background:#6c757d;color:white;text-decoration:none;border-radius:5px;">Xem đơn hàng</a>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
