<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /Food-express/pages/login.php');
    exit();
}

// Xử lý các hành động
$notification = ['type' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $order_id = (int)$_POST['order_id'];
        $action = $_POST['action'];
        
        try {
            switch ($action) {
                case 'confirm':
                    $stmt = $pdo->prepare("UPDATE orders SET status = 'confirmed', updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$order_id]);
                    $notification = ['type' => 'success', 'message' => 'Đã xác nhận đơn hàng thành công!'];
                    break;
                    
                case 'processing':
                    $stmt = $pdo->prepare("UPDATE orders SET status = 'processing', updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$order_id]);
                    $notification = ['type' => 'success', 'message' => 'Đã chuyển đơn hàng sang trạng thái đang giao!'];
                    break;
                    
                case 'completed':
                    $stmt = $pdo->prepare("UPDATE orders SET status = 'completed', updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$order_id]);
                    $notification = ['type' => 'success', 'message' => 'Đơn hàng đã được giao thành công!'];
                    break;
                    
                case 'cancelled':
                    $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled', updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$order_id]);
                    $notification = ['type' => 'success', 'message' => 'Đã hủy đơn hàng!'];
                    break;
            }
        } catch (PDOException $e) {
            $notification = ['type' => 'error', 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()];
        }
    }
}

// Lấy danh sách đơn hàng
$filter_status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

$where_conditions = [];
$params = [];

if ($filter_status !== 'all') {
    $where_conditions[] = "o.status = ?";
    $params[] = $filter_status;
}

if (!empty($search)) {
    $where_conditions[] = "(o.order_number LIKE ? OR u.username LIKE ? OR o.address LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$sql = "SELECT o.*, u.username, u.email,
               COUNT(oi.id) as item_count,
               SUM(oi.quantity * oi.price) as total_amount
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id
        LEFT JOIN order_items oi ON o.id = oi.order_id
        $where_clause
        GROUP BY o.id
        ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Thống kê đơn hàng
$stats_sql = "SELECT 
    COUNT(*) as total_orders,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_orders,
    SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders
    FROM orders";
$stats = $pdo->query($stats_sql)->fetch();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng - Food Express</title>
    <link rel="icon" type="image/png" href="../asset/images/Logo-Btec.png">
    <link rel="stylesheet" href="../asset/css/style.css">
    <style>
        body {
            background: #f6f8fa;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .admin-container {
            max-width: 1100px;
            margin: 50px auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            padding: 36px 40px 32px 40px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        .admin-header h1 {
            color: #e74c3c;
            font-size: 2.2rem;
            font-weight: 700;
        }
        .admin-nav {
            margin-bottom: 32px;
            display: flex;
            gap: 18px;
        }
        .admin-nav a {
            padding: 10px 22px;
            background: #e74c3c;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }
        .admin-nav a:hover {
            background: #c0392b;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card.pending { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); }
        .stat-card.confirmed { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); }
        .stat-card.processing { background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); }
        .stat-card.completed { background: linear-gradient(135deg, #27ae60 0%, #229954 100%); }
        .stat-card.cancelled { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }
        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .filter-select, .search-input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .search-input {
            width: 250px;
        }
        .btn-filter {
            background: #e74c3c;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .orders-table th,
        .orders-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .orders-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        .orders-table tr:hover {
            background: #f8f9fa;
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
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .btn-action {
            padding: 4px 8px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 500;
        }
        .btn-confirm { background: #28a745; color: white; }
        .btn-process { background: #6f42c1; color: white; }
        .btn-complete { background: #20c997; color: white; }
        .btn-cancel { background: #dc3545; color: white; }
        .btn-view { background: #17a2b8; color: white; }
        .notification {
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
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
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: black;
        }
        .order-details {
            margin-top: 20px;
        }
        .order-items {
            margin-top: 15px;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .logout-btn {
            background: #888;
            color: #fff;
            padding: 8px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            margin-left: 18px;
        }
        .logout-btn:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div style="display: flex; align-items: center; gap: 15px;">
                <img src="../asset/images/Logo-Btec.png" alt="Food Express Logo" style="height: 50px; width: auto;">
                <h1>Quản lý đơn hàng</h1>
            </div>
            <div>
                <span style="color:#333;font-weight:500;">Xin chào, Admin</span>
                <a href="../actions/logout.php" class="logout-btn">Đăng xuất</a>
            </div>
        </div>
        <nav class="admin-nav">
            <a href="admin.php">Trang chủ</a>
            <a href="sales-statistics.php">Tổng quan</a>
            <a href="add-food.php">Quản lý món ăn</a>
            <a href="manage-users.php">Quản lý người dùng</a>
        </nav>
        
        <?php if (!empty($notification['message'])): ?>
            <div class="notification <?php echo $notification['type']; ?>">
                <?php echo $notification['message']; ?>
            </div>
        <?php endif; ?>
        
        <!-- Thống kê -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_orders']; ?></div>
                <div class="stat-label">Tổng đơn hàng</div>
            </div>
            <div class="stat-card pending">
                <div class="stat-number"><?php echo $stats['pending_orders']; ?></div>
                <div class="stat-label">Chờ xác nhận</div>
            </div>
            <div class="stat-card confirmed">
                <div class="stat-number"><?php echo $stats['confirmed_orders']; ?></div>
                <div class="stat-label">Đã xác nhận</div>
            </div>
            <div class="stat-card processing">
                <div class="stat-number"><?php echo $stats['processing_orders']; ?></div>
                <div class="stat-label">Đang xử lý</div>
            </div>
            <div class="stat-card completed">
                <div class="stat-number"><?php echo $stats['completed_orders']; ?></div>
                <div class="stat-label">Hoàn thành</div>
            </div>
            <div class="stat-card cancelled">
                <div class="stat-number"><?php echo $stats['cancelled_orders']; ?></div>
                <div class="stat-label">Đã hủy</div>
            </div>
        </div>
        
        <!-- Bộ lọc -->
        <form method="GET" class="filters">
            <div class="filter-group">
                <label>Trạng thái:</label>
                <select name="status" class="filter-select">
                    <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>Tất cả</option>
                    <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                    <option value="confirmed" <?php echo $filter_status === 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                    <option value="processing" <?php echo $filter_status === 'processing' ? 'selected' : ''; ?>>Đang xử lý</option>
                    <option value="completed" <?php echo $filter_status === 'completed' ? 'selected' : ''; ?>>Hoàn thành</option>
                    <option value="cancelled" <?php echo $filter_status === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Tìm kiếm:</label>
                <input type="text" name="search" class="search-input" 
                       placeholder="Mã đơn hàng, tên khách hàng, địa chỉ..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button type="submit" class="btn-filter">Lọc</button>
        </form>
        
        <!-- Bảng đơn hàng -->
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Khách hàng</th>
                    <th>Địa chỉ</th>
                    <th>Số món</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #666;">
                            Không có đơn hàng nào
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($order['username'] ?? 'Khách vãng lai'); ?><br>
                                <small style="color: #666;"><?php echo htmlspecialchars($order['email'] ?? ''); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($order['address']); ?></td>
                            <td><?php echo $order['item_count']; ?> món</td>
                            <td><strong><?php echo number_format($order['total_amount'] ?? 0, 0, ',', '.'); ?> VNĐ</strong></td>
                            <td>
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php 
                                    $status_labels = [
                                        'pending' => 'Chờ xác nhận',
                                        'confirmed' => 'Đã xác nhận', 
                                        'processing' => 'Đang giao',
                                        'completed' => 'Đã nhận',
                                        'cancelled' => 'Đã hủy'
                                    ];
                                    echo $status_labels[$order['status']] ?? $order['status'];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" onclick="viewOrder(<?php echo $order['id']; ?>)">Xem</button>
                                    
                                    <?php if ($order['status'] === 'pending'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="confirm">
                                            <button type="submit" class="btn-action btn-confirm" 
                                                    onclick="return confirm('Xác nhận đơn hàng này?')">Xác nhận</button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($order['status'] === 'confirmed'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="processing">
                                            <button type="submit" class="btn-action btn-process">Bắt đầu giao</button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($order['status'] === 'processing'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="completed">
                                            <button type="submit" class="btn-action btn-complete">Đã giao xong</button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <?php if (in_array($order['status'], ['pending', 'confirmed'])): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="cancelled">
                                            <button type="submit" class="btn-action btn-cancel" 
                                                    onclick="return confirm('Hủy đơn hàng này?')">Hủy</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Modal xem chi tiết đơn hàng -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Chi tiết đơn hàng</h2>
            <div id="orderDetails" class="order-details">
                <!-- Nội dung sẽ được load bằng JavaScript -->
            </div>
        </div>
    </div>
    
    <script>
        // Modal functionality
        const modal = document.getElementById('orderModal');
        const span = document.getElementsByClassName('close')[0];
        
        span.onclick = function() {
            modal.style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        // Xem chi tiết đơn hàng
        function viewOrder(orderId) {
            fetch('get-order-details.php?id=' + orderId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('orderDetails').innerHTML = data;
                    modal.style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Có lỗi xảy ra khi tải thông tin đơn hàng');
                });
        }
    </script>
</body>
</html>
