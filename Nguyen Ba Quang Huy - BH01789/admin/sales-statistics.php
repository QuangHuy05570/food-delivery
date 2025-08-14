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

// Lấy thống kê tổng quát
try {
    // Tổng đơn hàng
    $total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    
    // Doanh thu (chỉ tính các đơn hàng hoàn thành)
    $revenue_sql = "SELECT SUM(oi.quantity * oi.price) as total_revenue 
                   FROM order_items oi 
                   JOIN orders o ON oi.order_id = o.id 
                   WHERE o.status = 'completed'";
    $total_revenue = $pdo->query($revenue_sql)->fetchColumn() ?: 0;
    
    // Tổng khách hàng
    $total_customers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
    
    // Tổng món ăn
    $total_foods = $pdo->query("SELECT COUNT(*) FROM foods")->fetchColumn();
    
    // Thống kê theo trạng thái đơn hàng
    $order_stats = $pdo->query("
        SELECT 
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
            SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
        FROM orders
    ")->fetch();
    
    // Doanh thu theo tháng (12 tháng gần nhất)
    $monthly_revenue = $pdo->query("
        SELECT 
            DATE_FORMAT(o.created_at, '%Y-%m') as month,
            SUM(oi.quantity * oi.price) as revenue,
            COUNT(DISTINCT o.id) as orders_count
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        WHERE o.status = 'completed' 
        AND o.created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(o.created_at, '%Y-%m')
        ORDER BY month DESC
        LIMIT 12
    ")->fetchAll();
    
    // Món ăn bán chạy nhất
    $top_foods = $pdo->query("
        SELECT 
            f.name,
            f.image,
            SUM(oi.quantity) as total_sold,
            SUM(oi.quantity * oi.price) as total_revenue
        FROM order_items oi
        JOIN foods f ON oi.food_id = f.id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.status = 'completed'
        GROUP BY f.id, f.name, f.image
        ORDER BY total_sold DESC
        LIMIT 10
    ")->fetchAll();
    
    // Khách hàng thân thiết
    $top_customers = $pdo->query("
        SELECT 
            u.username,
            u.email,
            COUNT(o.id) as total_orders,
            SUM(oi.quantity * oi.price) as total_spent
        FROM users u
        JOIN orders o ON u.id = o.user_id
        JOIN order_items oi ON o.id = oi.order_id
        WHERE o.status = 'completed'
        GROUP BY u.id, u.username, u.email
        ORDER BY total_spent DESC
        LIMIT 10
    ")->fetchAll();
    
    // Thống kê hôm nay
    $today_stats = $pdo->query("
        SELECT 
            COUNT(DISTINCT o.id) as orders_today,
            COALESCE(SUM(CASE WHEN o.status = 'completed' THEN oi.quantity * oi.price ELSE 0 END), 0) as revenue_today,
            COUNT(DISTINCT CASE WHEN o.status = 'pending' THEN o.id END) as pending_today
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE DATE(o.created_at) = CURDATE()
    ")->fetch();
    
} catch (PDOException $e) {
    // Nếu có lỗi, sử dụng giá trị mặc định
    $total_orders = 0;
    $total_revenue = 0;
    $total_customers = 0;
    $total_foods = 0;
    $order_stats = ['pending' => 0, 'confirmed' => 0, 'processing' => 0, 'completed' => 0, 'cancelled' => 0];
    $monthly_revenue = [];
    $top_foods = [];
    $top_customers = [];
    $today_stats = ['orders_today' => 0, 'revenue_today' => 0, 'pending_today' => 0];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê doanh số - Food Express</title>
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card.revenue { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .stat-card.customers { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.foods { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.orders { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-number {
            font-size: 2.8rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .today-stats {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            color: white;
        }
        .today-stats h3 {
            margin: 0 0 15px 0;
            font-size: 1.5rem;
        }
        .today-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        .today-item {
            text-align: center;
        }
        .today-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .today-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .section h3 {
            margin: 0 0 20px 0;
            color: #333;
            font-size: 1.4rem;
            border-bottom: 2px solid #e74c3c;
            padding-bottom: 10px;
        }
        .chart-container {
            height: 300px;
            margin: 20px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        .table tr:hover {
            background: #f8f9fa;
        }
        .food-image {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 5px;
        }
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .status-item {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            color: white;
        }
        .status-pending { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); }
        .status-confirmed { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); }
        .status-processing { background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); }
        .status-completed { background: linear-gradient(135deg, #27ae60 0%, #229954 100%); }
        .status-cancelled { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); }
        .status-number {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .status-label {
            font-size: 0.9rem;
            opacity: 0.9;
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
                <h1>Thống kê doanh số</h1>
            </div>
            <div>
                <span style="color:#333;font-weight:500;">Xin chào, Admin</span>
                <a href="../actions/logout.php" class="logout-btn">Đăng xuất</a>
            </div>
        </div>
        <nav class="admin-nav">
            <a href="admin.php">Trang chủ</a>
            <a href="add-food.php">Quản lý món ăn</a>
            <a href="manage-orders.php">Quản lý đơn hàng</a>
            <a href="manage-users.php">Quản lý người dùng</a>
        </nav>
        
        <!-- Thống kê hôm nay -->
        <div class="today-stats">
            <h3><i class="fas fa-calendar-day"></i> Thống kê hôm nay</h3>
            <div class="today-grid">
                <div class="today-item">
                    <div class="today-number"><?php echo $today_stats['orders_today']; ?></div>
                    <div class="today-label">Đơn hàng mới</div>
                </div>
                <div class="today-item">
                    <div class="today-number"><?php echo number_format($today_stats['revenue_today'], 0, ',', '.'); ?> VNĐ</div>
                    <div class="today-label">Doanh thu</div>
                </div>
                <div class="today-item">
                    <div class="today-number"><?php echo $today_stats['pending_today']; ?></div>
                    <div class="today-label">Chờ xác nhận</div>
                </div>
            </div>
        </div>
        
        <!-- Thống kê tổng quát -->
        <div class="stats-grid">
            <div class="stat-card orders">
                <div class="stat-number"><?php echo number_format($total_orders); ?></div>
                <div class="stat-label">Tổng đơn hàng</div>
            </div>
            <div class="stat-card revenue">
                <div class="stat-number"><?php echo number_format($total_revenue, 0, ',', '.'); ?> VNĐ</div>
                <div class="stat-label">Tổng doanh thu</div>
            </div>
            <div class="stat-card customers">
                <div class="stat-number"><?php echo number_format($total_customers); ?></div>
                <div class="stat-label">Khách hàng</div>
            </div>
            <div class="stat-card foods">
                <div class="stat-number"><?php echo number_format($total_foods); ?></div>
                <div class="stat-label">Món ăn</div>
            </div>
        </div>
        
        <!-- Thống kê trạng thái đơn hàng -->
        <div class="section">
            <h3>Trạng thái đơn hàng</h3>
            <div class="status-grid">
                <div class="status-item status-pending">
                    <div class="status-number"><?php echo $order_stats['pending']; ?></div>
                    <div class="status-label">Chờ xác nhận</div>
                </div>
                <div class="status-item status-confirmed">
                    <div class="status-number"><?php echo $order_stats['confirmed']; ?></div>
                    <div class="status-label">Đã xác nhận</div>
                </div>
                <div class="status-item status-processing">
                    <div class="status-number"><?php echo $order_stats['processing']; ?></div>
                    <div class="status-label">Đang giao</div>
                </div>
                <div class="status-item status-completed">
                    <div class="status-number"><?php echo $order_stats['completed']; ?></div>
                    <div class="status-label">Đã nhận</div>
                </div>
                <div class="status-item status-cancelled">
                    <div class="status-number"><?php echo $order_stats['cancelled']; ?></div>
                    <div class="status-label">Đã hủy</div>
                </div>
            </div>
        </div>
        
        <!-- Món ăn bán chạy -->
        <div class="section">
            <h3>Món ăn bán chạy nhất</h3>
            <?php if (empty($top_foods)): ?>
                <p style="text-align: center; color: #666; padding: 20px;">Chưa có dữ liệu bán hàng</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hình ảnh</th>
                            <th>Tên món</th>
                            <th>Số lượng bán</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_foods as $food): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($food['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($food['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($food['name']); ?>" 
                                             class="food-image">
                                    <?php else: ?>
                                        <div style="width: 40px; height: 40px; background: #eee; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #666;">
                                            No Image
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($food['name']); ?></strong></td>
                                <td><?php echo number_format($food['total_sold']); ?> phần</td>
                                <td><strong><?php echo number_format($food['total_revenue'], 0, ',', '.'); ?> VNĐ</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <!-- Khách hàng thân thiết -->
        <div class="section">
            <h3>Khách hàng thân thiết</h3>
            <?php if (empty($top_customers)): ?>
                <p style="text-align: center; color: #666; padding: 20px;">Chưa có dữ liệu khách hàng</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tên khách hàng</th>
                            <th>Email</th>
                            <th>Số đơn hàng</th>
                            <th>Tổng chi tiêu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_customers as $customer): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($customer['username']); ?></strong></td>
                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                <td><?php echo number_format($customer['total_orders']); ?> đơn</td>
                                <td><strong><?php echo number_format($customer['total_spent'], 0, ',', '.'); ?> VNĐ</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <!-- Doanh thu theo tháng -->
        <?php if (!empty($monthly_revenue)): ?>
        <div class="section">
            <h3>Doanh thu 12 tháng gần nhất</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Tháng</th>
                        <th>Số đơn hàng</th>
                        <th>Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($monthly_revenue as $month_data): ?>
                        <tr>
                            <td><strong><?php echo date('m/Y', strtotime($month_data['month'] . '-01')); ?></strong></td>
                            <td><?php echo number_format($month_data['orders_count']); ?> đơn</td>
                            <td><strong><?php echo number_format($month_data['revenue'], 0, ',', '.'); ?> VNĐ</strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
