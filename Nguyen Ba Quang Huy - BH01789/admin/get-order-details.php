<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo 'Không có quyền truy cập';
    exit();
}

$order_id = (int)($_GET['id'] ?? 0);

if ($order_id <= 0) {
    echo 'ID đơn hàng không hợp lệ';
    exit();
}

try {
    // Lấy thông tin đơn hàng
    $order_sql = "SELECT o.*, u.username, u.email, u.phone as user_phone
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  WHERE o.id = ?";
    $stmt = $pdo->prepare($order_sql);
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo 'Không tìm thấy đơn hàng';
        exit();
    }

    // Lấy chi tiết các món trong đơn hàng
    $items_sql = "SELECT oi.*, f.name as food_name, f.image as food_image, c.name as category_name
                  FROM order_items oi
                  LEFT JOIN foods f ON oi.food_id = f.id
                  LEFT JOIN categories c ON f.category_id = c.id
                  WHERE oi.order_id = ?
                  ORDER BY oi.id";
    $stmt = $pdo->prepare($items_sql);
    $stmt->execute([$order_id]);
    $items = $stmt->fetchAll();

    // Tính tổng tiền
    $total_amount = 0;
    foreach ($items as $item) {
        $total_amount += $item['quantity'] * $item['price'];
    }

    $status_labels = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận', 
        'processing' => 'Đang giao',
        'completed' => 'Đã nhận',
        'cancelled' => 'Đã hủy'
    ];

} catch (PDOException $e) {
    echo 'Có lỗi xảy ra: ' . $e->getMessage();
    exit();
}
?>

<style>
    .order-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    .info-group {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
    }
    .info-group h4 {
        margin: 0 0 10px 0;
        color: #333;
        font-size: 1.1rem;
    }
    .info-item {
        margin-bottom: 8px;
    }
    .info-label {
        font-weight: bold;
        color: #666;
    }
    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }
    .status-pending { background: #fff3cd; color: #856404; }
    .status-confirmed { background: #d1ecf1; color: #0c5460; }
    .status-processing { background: #e2e3f1; color: #383d41; }
    .status-completed { background: #d4edda; color: #155724; }
    .status-cancelled { background: #f8d7da; color: #721c24; }
    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .items-table th,
    .items-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    .items-table th {
        background: #f8f9fa;
        font-weight: 600;
    }
    .food-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 5px;
    }
    .total-row {
        font-weight: bold;
        background: #f8f9fa;
    }
    .timeline {
        margin-top: 20px;
    }
    .timeline-item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 5px;
    }
    .timeline-time {
        font-weight: bold;
        margin-right: 15px;
        color: #666;
    }
</style>

<div class="order-info">
    <div class="info-group">
        <h4>Thông tin đơn hàng</h4>
        <div class="info-item">
            <span class="info-label">Mã đơn hàng:</span> 
            <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
        </div>
        <div class="info-item">
            <span class="info-label">Trạng thái:</span> 
            <span class="status-badge status-<?php echo $order['status']; ?>">
                <?php echo $status_labels[$order['status']] ?? $order['status']; ?>
            </span>
        </div>
        <div class="info-item">
            <span class="info-label">Ngày đặt:</span> 
            <?php echo date('d/m/Y H:i:s', strtotime($order['created_at'])); ?>
        </div>
        <?php if ($order['updated_at'] && $order['updated_at'] !== $order['created_at']): ?>
        <div class="info-item">
            <span class="info-label">Cập nhật lần cuối:</span> 
            <?php echo date('d/m/Y H:i:s', strtotime($order['updated_at'])); ?>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="info-group">
        <h4>Thông tin khách hàng</h4>
        <div class="info-item">
            <span class="info-label">Tên:</span> 
            <?php echo htmlspecialchars($order['username'] ?? 'Khách vãng lai'); ?>
        </div>
        <?php if ($order['email']): ?>
        <div class="info-item">
            <span class="info-label">Email:</span> 
            <?php echo htmlspecialchars($order['email']); ?>
        </div>
        <?php endif; ?>
        <div class="info-item">
            <span class="info-label">Số điện thoại:</span> 
            <?php echo htmlspecialchars($order['phone'] ?? $order['user_phone'] ?? 'Chưa có'); ?>
        </div>
        <div class="info-item">
            <span class="info-label">Địa chỉ giao hàng:</span> 
            <?php echo htmlspecialchars($order['address']); ?>
        </div>
    </div>
</div>

<h4>Chi tiết món ăn</h4>
<table class="items-table">
    <thead>
        <tr>
            <th>Hình ảnh</th>
            <th>Tên món</th>
            <th>Danh mục</th>
            <th>Đơn giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <?php if (!empty($item['food_image'])): ?>
                        <img src="<?php echo htmlspecialchars($item['food_image']); ?>" 
                             alt="<?php echo htmlspecialchars($item['food_name']); ?>" 
                             class="food-image">
                    <?php else: ?>
                        <div style="width: 50px; height: 50px; background: #eee; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #666;">
                            No Image
                        </div>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($item['food_name'] ?? 'Món ăn đã xóa'); ?></td>
                <td><?php echo htmlspecialchars($item['category_name'] ?? 'N/A'); ?></td>
                <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ</td>
                <td><?php echo $item['quantity']; ?></td>
                <td><strong><?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?> VNĐ</strong></td>
            </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="5" style="text-align: right;">Tổng cộng:</td>
            <td><strong><?php echo number_format($total_amount, 0, ',', '.'); ?> VNĐ</strong></td>
        </tr>
    </tbody>
</table>

<?php if (!empty($order['notes'])): ?>
<div style="margin-top: 20px;">
    <h4>Ghi chú</h4>
    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
        <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
    </div>
</div>
<?php endif; ?>
