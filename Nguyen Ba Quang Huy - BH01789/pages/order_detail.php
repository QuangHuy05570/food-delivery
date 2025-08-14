
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    echo "Không tìm thấy đơn hàng.";
    exit;
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['user']['id'];

// Xử lý xác nhận nhận đơn hàng
$notification = ['type' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_received'])) {
    try {
        // Cập nhật trạng thái đơn hàng thành 'completed'
        $stmt = $pdo->prepare("UPDATE orders SET status = 'completed', updated_at = NOW() WHERE id = ? AND user_id = ? AND status = 'processing'");
        $result = $stmt->execute([$order_id, $user_id]);
        
        if ($stmt->rowCount() > 0) {
            $notification = [
                'type' => 'success', 
                'message' => 'Cảm ơn bạn! Đơn hàng đã được xác nhận nhận thành công. Doanh thu đã được cập nhật vào hệ thống.'
            ];
            // Refresh để lấy trạng thái mới
            header("Location: order_detail.php?id=$order_id&confirmed=1");
            exit;
        } else {
            $notification = [
                'type' => 'error', 
                'message' => 'Không thể xác nhận đơn hàng. Đơn hàng có thể đã được xác nhận hoặc chưa ở trạng thái giao hàng.'
            ];
        }
    } catch (PDOException $e) {
        $notification = [
            'type' => 'error', 
            'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
        ];
    }
}

// Hiển thị thông báo nếu vừa xác nhận
if (isset($_GET['confirmed']) && $_GET['confirmed'] == '1') {
    $notification = [
        'type' => 'success', 
        'message' => 'Cảm ơn bạn! Đơn hàng đã được xác nhận nhận thành công. Doanh thu đã được cập nhật vào hệ thống.'
    ];
}

// Lấy thông tin đơn hàng
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "Đơn hàng không tồn tại.";
    exit;
}

// Lấy chi tiết món ăn trong đơn hàng với thông tin món ăn
$stmt = $pdo->prepare("
    SELECT oi.*, f.name as food_name, f.image as food_image 
    FROM order_items oi 
    LEFT JOIN foods f ON oi.food_id = f.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

// Tính tổng tiền
$total_amount = 0;
foreach ($items as $item) {
    $total_amount += $item['quantity'] * $item['price'];
}

// Định nghĩa nhãn trạng thái thân thiện
$status_labels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận', 
    'processing' => 'Đang giao hàng',
    'completed' => 'Đã giao thành công',
    'cancelled' => 'Đã hủy'
];

$status_colors = [
    'pending' => '#f39c12',
    'confirmed' => '#3498db',
    'processing' => '#9b59b6',
    'completed' => '#27ae60',
    'cancelled' => '#e74c3c'
];

$status_icons = [
    'pending' => '🕰️',
    'confirmed' => '✅',
    'processing' => '🚚',
    'completed' => '✨',
    'cancelled' => '❌'
];
?>
<style>
.order-status {
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    text-align: center;
    font-weight: 600;
    font-size: 1.1rem;
    color: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.order-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}
.info-card {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    border-left: 4px solid #e74c3c;
}
.info-label {
    font-weight: 600;
    color: #666;
    margin-bottom: 5px;
}
.info-value {
    font-size: 1.1rem;
    color: #333;
}
.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.items-table th {
    background: #e74c3c;
    color: white;
    padding: 12px;
    font-weight: 600;
}
.items-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}
.items-table tr:hover {
    background: #f8f9fa;
}
.food-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}
.total-row {
    background: #f8f9fa;
    font-weight: bold;
}
.status-timeline {
    margin: 25px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
}
.timeline-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.timeline-item.active {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.timeline-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 1.2rem;
    color: white;
}
.timeline-content {
    flex: 1;
}
.timeline-title {
    font-weight: 600;
    margin-bottom: 3px;
}
.timeline-time {
    font-size: 0.9rem;
    color: #666;
}
.notification {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: 500;
    text-align: center;
}
.notification.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.notification.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
.confirm-received-btn {
    background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 25px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px auto;
}
.confirm-received-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
}
.confirm-received-btn:active {
    transform: translateY(0);
}
.order-actions {
    text-align: center;
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 15px;
}
</style>

<div class="container" style="margin-top:140px;max-width:800px;">
    <div style="background:#fff;padding:2.5rem 2rem 2rem 2rem;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,0.15);">
        <h2 style="color:#e74c3c;font-weight:700;margin-bottom:1.5rem;text-align:center;">
            <i class="fas fa-receipt"></i> Chi tiết đơn hàng
        </h2>
        
        <!-- Thông báo -->
        <?php if (!empty($notification['message'])): ?>
            <div class="notification <?php echo $notification['type']; ?>">
                <?php echo $notification['message']; ?>
            </div>
        <?php endif; ?>
        
        <!-- Trạng thái đơn hàng -->
        <!-- <div class="order-status" style="background: <?php echo $status_colors[$order['status']] ?? '#666'; ?>;">
            <span style="font-size: 1.5rem; margin-right: 10px;"><?php echo $status_icons[$order['status']] ?? '📎'; ?></span>
            <?php echo $status_labels[$order['status']] ?? 'Không xác định'; ?>
        </div>
         -->
        <!-- Thông tin đơn hàng -->
        <div class="order-info-grid">
            <div class="info-card">
                <div class="info-label">Mã đơn hàng</div>
                <div class="info-value"><?php echo htmlspecialchars($order['order_number']); ?></div>
            </div>
            <div class="info-card">
                <div class="info-label">Ngày đặt hàng</div>
                <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></div>
            </div>
            <div class="info-card">
                <div class="info-label">Địa chỉ giao hàng</div>
                <div class="info-value"><?php echo htmlspecialchars($order['address']); ?></div>
            </div>
            <div class="info-card">
                <div class="info-label">Số điện thoại</div>
                <div class="info-value"><?php echo htmlspecialchars($order['phone']); ?></div>
            </div>
        </div>
        
        <!-- Timeline trạng thái -->
        <div class="status-timeline">
            <h4 style="margin-bottom: 20px; color: #333;"><i class="fas fa-clock"></i> Tiến trình đơn hàng</h4>
            
            <div class="timeline-item <?php echo $order['status'] == 'pending' || $order['status'] == 'confirmed' || $order['status'] == 'processing' || $order['status'] == 'completed' ? 'active' : ''; ?>">
                <div class="timeline-icon" style="background: #f39c12;">🕰️</div>
                <div class="timeline-content">
                    <div class="timeline-title">Đơn hàng đã được đặt</div>
                    <div class="timeline-time"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></div>
                </div>
            </div>
            
            <?php if (in_array($order['status'], ['confirmed', 'processing', 'completed'])): ?>
            <div class="timeline-item active">
                <div class="timeline-icon" style="background: #3498db;">✅</div>
                <div class="timeline-content">
                    <div class="timeline-title">Đơn hàng đã được xác nhận</div>
                    <div class="timeline-time"><?php echo $order['updated_at'] ? date('d/m/Y H:i', strtotime($order['updated_at'])) : 'Chưa cập nhật'; ?></div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if (in_array($order['status'], ['processing', 'completed'])): ?>
            <div class="timeline-item active">
                <div class="timeline-icon" style="background: #9b59b6;">🚚</div>
                <div class="timeline-content">
                    <div class="timeline-title">Đang giao hàng</div>
                    <div class="timeline-time">Shipper đang trên đường giao hàng</div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($order['status'] == 'completed'): ?>
            <div class="timeline-item active">
                <div class="timeline-icon" style="background: #27ae60;">✨</div>
                <div class="timeline-content">
                    <div class="timeline-title">Đã giao thành công</div>
                    <div class="timeline-time">Cảm ơn bạn đã sử dụng dịch vụ!</div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($order['status'] == 'cancelled'): ?>
            <div class="timeline-item active">
                <div class="timeline-icon" style="background: #e74c3c;">❌</div>
                <div class="timeline-content">
                    <div class="timeline-title">Đơn hàng đã bị hủy</div>
                    <div class="timeline-time">Nếu có thắc mắc, vui lòng liên hệ hỗ trợ</div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Danh sách món ăn -->
        <h4 style="color:#333;margin-bottom:15px;"><i class="fas fa-utensils"></i> Danh sách món ăn</h4>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên món</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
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
                            <div style="width: 50px; height: 50px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #666;">
                                No Image
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo htmlspecialchars($item['food_name'] ?? 'Món ăn'); ?></strong></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($item['price'],0,',','.'); ?> VNĐ</td>
                    <td><strong><?php echo number_format($item['price'] * $item['quantity'],0,',','.'); ?> VNĐ</strong></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">Tổng cộng:</td>
                <td><strong style="color: #e74c3c; font-size: 1.2rem;"><?php echo number_format($total_amount,0,',','.'); ?> VNĐ</strong></td>
            </tr>
            </tbody>
        </table>
        
        <!-- Nút xác nhận nhận đơn hàng -->
        <?php if ($order['status'] === 'processing'): ?>
        <div class="order-actions">
            <h4 style="color: #333; margin-bottom: 15px;">
                <i class="fas fa-check-circle"></i> Xác nhận nhận đơn hàng
            </h4>
            <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
                Bạn đã nhận được đơn hàng này chưa? Hãy xác nhận để hoàn tất quá trình giao hàng.<br>
                <small><em>Việc xác nhận sẽ cập nhật doanh thu vào hệ thống của chúng tôi.</em></small>
            </p>
            <form method="POST" style="display: inline;">
                <button type="submit" name="confirm_received" class="confirm-received-btn" 
                        onclick="return confirm('Đã nhận được đơn hàng này chưa? Xác nhận sẽ hoàn tất đơn hàng.')">
                    <i class="fas fa-check-double"></i>
                    Đã nhận đơn hàng
                </button>
            </form>
        </div>
        <?php endif; ?>
        
        <div style="margin-top:30px; text-align: center;">
            <a href="orders.php" class="btn btn-primary" style="padding: 12px 30px; font-size: 1.1rem;">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách đơn hàng
            </a>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>