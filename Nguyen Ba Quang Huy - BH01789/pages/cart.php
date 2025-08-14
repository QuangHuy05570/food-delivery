<?php
session_start();
require_once '../includes/db.php';
include '../includes/header.php';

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
?>
<div class="container" style="margin-top:140px;max-width:800px;">
    <div style="background:#fff;padding:2rem 1.5rem 1.5rem 1.5rem;border-radius:18px;box-shadow:0 8px 32px rgba(0,0,0,0.10);">
        <h2 style="color:#e74c3c;font-weight:700;margin-bottom:1.5rem;">Giỏ hàng của bạn</h2>
        <?php if (empty($foods)): ?>
            <div style="color:#888;text-align:center;">Giỏ hàng trống.</div>
        <?php else: ?>
            <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:8px 6px;text-align:left;">Món ăn</th>
                        <th style="padding:8px 6px;text-align:center;">Số lượng</th>
                        <th style="padding:8px 6px;text-align:right;">Đơn giá</th>
                        <th style="padding:8px 6px;text-align:right;">Thành tiền</th>
                        <th style="padding:8px 6px;text-align:center;">Xóa</th>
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
                        <td style="padding:8px 6px;text-align:center;">
                            <form action="../actions/delete_cart_item.php" method="POST" style="display:inline;">
                                <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                                <button type="submit" style="background:none;border:none;color:#e74c3c;font-size:1.2rem;cursor:pointer;" title="Xóa"><i class="fas fa-trash"></i></button>
                            </form>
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
                <a href="checkout.php" class="btn btn-primary" style="font-size:1.1rem;">Đặt hàng</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
