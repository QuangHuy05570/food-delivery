<?php
session_start();
require_once '../includes/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Lấy giỏ hàng từ session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$foods = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $stmt = $pdo->query("SELECT * FROM foods WHERE id IN ($ids)");
    while ($row = $stmt->fetch()) {
        $row['quantity'] = $cart[$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $foods[] = $row;
        $total += $row['subtotal'];
    }
}

// Lấy thông tin user
$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT address, phone FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<div class="container" style="margin-top:140px;max-width:700px;">
    <div style="background:#fff;padding:2rem 1.5rem 1.5rem 1.5rem;border-radius:18px;box-shadow:0 8px 32px rgba(0,0,0,0.10);">
        <h2 style="color:#e74c3c;font-weight:700;margin-bottom:1.5rem;">Xác nhận đặt hàng</h2>
        <?php if (empty($foods)): ?>
            <div style="color:#888;text-align:center;">Giỏ hàng trống. <a href="menu.php" style="color:#e74c3c;">Quay lại menu</a></div>
        <?php else: ?>
            <form action="../actions/place_order.php" method="POST">
                <div style="margin-bottom:1.5rem;">
                    <b>Địa chỉ nhận hàng:</b>
                    <input type="text" name="address" class="form-control" required value="<?php echo htmlspecialchars($user['address']); ?>" style="margin-top:8px;">
                </div>
                <div style="margin-bottom:1.5rem;">
                    <b>Số điện thoại:</b>
                    <input type="text" name="phone" class="form-control" required value="<?php echo htmlspecialchars($user['phone']); ?>" style="margin-top:8px;">
                </div>
                <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f8f9fa;">
                            <th style="padding:8px 6px;text-align:left;">Món ăn</th>
                            <th style="padding:8px 6px;text-align:center;">Số lượng</th>
                            <th style="padding:8px 6px;text-align:right;">Đơn giá</th>
                            <th style="padding:8px 6px;text-align:right;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($foods as $food): ?>
                        <tr>
                            <td style="padding:8px 6px;">
                                <b><?php echo htmlspecialchars($food['name']); ?></b>
                            </td>
                            <td style="padding:8px 6px;text-align:center;">
                                <?php echo $food['quantity']; ?>
                            </td>
                            <td style="padding:8px 6px;text-align:right;">
                                <?php echo number_format($food['price'],0,',','.'); ?> đ
                            </td>
                            <td style="padding:8px 6px;text-align:right;">
                                <?php echo number_format($food['subtotal'],0,',','.'); ?> đ
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <div style="text-align:right;font-size:1.1rem;margin-top:1.2rem;">
                    <b>Tổng cộng: <span style="color:#e74c3c;"><?php echo number_format($total,0,',','.'); ?> đ</span></b>
                </div>
                <div style="text-align:right;margin-top:1.5rem;">
                    <button type="submit" class="btn btn-primary" style="font-size:1.1rem;">Xác nhận đặt hàng</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
