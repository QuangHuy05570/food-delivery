<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT username, email, phone, address FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Lấy lịch sử đơn hàng
$order_stmt = $pdo->prepare('SELECT id, created_at, total_amount, status FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$order_stmt->execute([$user_id]);
$orders = $order_stmt->fetchAll();

include '../includes/header.php';
?>
<div class="container" style="margin-top:140px;max-width:600px;">
    <div style="background:#fff;padding:2.5rem 2rem 2rem 2rem;border-radius:18px;box-shadow:0 8px 32px rgba(0,0,0,0.12);margin-bottom:2rem;">
        <h2 class="text-center" style="margin-bottom:2rem;color:#e74c3c;font-weight:700;">Hồ sơ cá nhân</h2>
        <div class="form-group">
            <label><i class="fas fa-user"></i> Tên đăng nhập:</label>
            <div style="font-weight:600;font-size:1.1rem;"> <?php echo htmlspecialchars($user['username']); ?> </div>
        </div>
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email:</label>
            <div> <?php echo htmlspecialchars($user['email']); ?> </div>
        </div>
        <div class="form-group">
            <label><i class="fas fa-phone"></i> Số điện thoại:</label>
            <div> <?php echo htmlspecialchars($user['phone']); ?> </div>
        </div>
        <div class="form-group">
            <label><i class="fas fa-map-marker-alt"></i> Địa chỉ:</label>
            <div> <?php echo htmlspecialchars($user['address']); ?> </div>
        </div>
    </div>
    <div style="background:#fff;padding:2rem 1.5rem 1.5rem 1.5rem;border-radius:18px;box-shadow:0 8px 32px rgba(0,0,0,0.10);">
        <h3 style="color:#e74c3c;font-weight:600;margin-bottom:1.2rem;"><i class="fas fa-history"></i> Lịch sử mua hàng</h3>
        <?php if (empty($orders)): ?>
            <div style="color:#888;text-align:center;">Bạn chưa có đơn hàng nào.</div>
        <?php else: ?>
            <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:8px 6px;text-align:left;border-bottom:1px solid #eee;">Mã đơn</th>
                        <th style="padding:8px 6px;text-align:left;border-bottom:1px solid #eee;">Ngày đặt</th>
                        <th style="padding:8px 6px;text-align:right;border-bottom:1px solid #eee;">Tổng tiền</th>
                        <th style="padding:8px 6px;text-align:center;border-bottom:1px solid #eee;">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td style="padding:8px 6px;">#<?php echo $order['id']; ?></td>
                        <td style="padding:8px 6px;"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td style="padding:8px 6px;text-align:right;"><?php echo number_format($order['total_amount'],0,',','.'); ?> đ</td>
                        <td style="padding:8px 6px;text-align:center;">
                            <?php
                                switch($order['status']) {
                                    case 'pending': echo '<span style="color:#f39c12;">Chờ xác nhận</span>'; break;
                                    case 'processing': echo '<span style="color:#2980b9;">Đang xử lý</span>'; break;
                                    case 'completed': echo '<span style="color:#27ae60;">Hoàn thành</span>'; break;
                                    case 'cancelled': echo '<span style="color:#e74c3c;">Đã hủy</span>'; break;
                                    default: echo htmlspecialchars($order['status']);
                                }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
