
<?php
session_start();
require_once '../includes/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>
<div class="container" style="margin-top:140px;max-width:900px;">
    <div style="background:#fff;padding:2rem 1.5rem 1.5rem 1.5rem;border-radius:18px;box-shadow:0 8px 32px rgba(0,0,0,0.10);">
        <h2 style="color:#e74c3c;font-weight:700;margin-bottom:1.5rem;">Đơn hàng của bạn</h2>
        <?php if (empty($orders)): ?>
            <div style="color:#888;text-align:center;">Bạn chưa có đơn hàng nào.</div>
        <?php else: ?>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:10px 8px;">Mã đơn</th>
                        <th style="padding:10px 8px;">Ngày đặt</th>
                        <th style="padding:10px 8px;">Tổng tiền</th>
                        <th style="padding:10px 8px;">Trạng thái</th>
                        <th style="padding:10px 8px;">Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td style="padding:8px 6px;"><?php echo htmlspecialchars($order['order_number']); ?></td>
                        <td style="padding:8px 6px;"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td style="padding:8px 6px;"><?php echo number_format($order['total_amount'],0,',','.'); ?> đ</td>
                        <td style="padding:8px 6px;"><?php echo htmlspecialchars($order['status'] ?? 'pending'); ?></td>
                        <td style="padding:8px 6px;">
                            <a href="order_detail.php?id=<?php echo $order['id']; ?>" style="color:#e74c3c;text-decoration:underline;">Xem</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <div style="margin-top:24px;">
            <a href="menu.php" class="btn btn-primary">Tiếp tục đặt món</a>
        </div>
    </div>
</div>
<?php include '../includes/footer.php';