<?php
session_start();
require_once 'includes/db.php';
include 'includes/header.php';

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order'])) {
    $user_id = $_SESSION['user']['id'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    
    // Generate a unique order number
    $order_number = uniqid('OD');
    
    // Insert the order into the database
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, address, phone, order_number, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $address, $phone, $order_number]);
    
    // Set a success message
    $_SESSION['order_success'] = "Đặt hàng thành công! Mã đơn hàng của bạn là: " . $order_number;
    
    // Redirect to the homepage
    header("Location: index.php");
    exit();
}
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Giao đồ ăn nhanh chóng</h1>
                <p class="hero-subtitle">Thưởng thức những món ăn ngon nhất được giao tận nơi trong 30 phút</p>
                <div class="hero-buttons">
                    <a href="pages/menu.php" class="btn btn-primary">Xem thực đơn</a>
                    <a href="#about" class="btn btn-secondary">Tìm hiểu thêm</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://cdn.pixabay.com/photo/2017/12/09/08/18/pizza-3007395_1280.jpg" alt="Món ăn ngon">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Tại sao chọn Food Express?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Giao hàng nhanh</h3>
                    <p>Giao hàng trong 30 phút hoặc miễn phí</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Món ăn tươi ngon</h3>
                    <p>Nguyên liệu tươi mới, chế biến theo đơn hàng</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>An toàn vệ sinh</h3>
                    <p>Tuân thủ nghiêm ngặt các tiêu chuẩn vệ sinh</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Đặt hàng dễ dàng</h3>
                    <p>Đặt hàng online nhanh chóng, thanh toán tiện lợi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Categories -->
    <section class="categories">
        <div class="container">
            <h2 class="section-title">Danh mục phổ biến</h2>
            <div class="categories-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM categories LIMIT 6");
                while($category = $stmt->fetch()) {
                ?>
                <div class="category-card">
                    <div class="category-image">
                        <img src="<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">
                    </div>
                    <div class="category-content">
                        <h3><?php echo $category['name']; ?></h3>
                        <p><?php echo $category['description']; ?></p>
                        <a href="pages/menu.php?category=<?php echo $category['id']; ?>" class="btn btn-outline">Xem món</a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Popular Foods -->
    <section class="popular-foods">
        <div class="container">
            <h2 class="section-title">Món ăn phổ biến</h2>
            <div class="foods-grid">
                <?php
                $stmt = $pdo->query("SELECT f.*, c.name as category_name FROM foods f 
                                JOIN categories c ON f.category_id = c.id 
                                WHERE f.is_available = 1
                                ORDER BY f.id DESC LIMIT 8");
                while($food = $stmt->fetch()) {
                ?>
                <div class="food-card">
                    <div class="food-image">
                        <img src="<?php echo $food['image']; ?>" alt="<?php echo $food['name']; ?>">
                        <div class="food-overlay">
                            <button class="add-to-cart-btn" data-food-id="<?php echo $food['id']; ?>">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="food-content">
                        <h3><?php echo $food['name']; ?></h3>
                        <p class="food-category"><?php echo $food['category_name']; ?></p>
                        <p class="food-description"><?php echo $food['description']; ?></p>
                        <div class="food-price"><?php echo number_format($food['price'], 0, ',', '.'); ?> VNĐ</div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="text-center">
                <a href="pages/menu.php" class="btn btn-primary">Xem tất cả món ăn</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Về Food Express</h2>
                    <p>Food Express là dịch vụ giao đồ ăn hàng đầu với hơn 5 năm kinh nghiệm trong lĩnh vực ẩm thực. Chúng tôi cam kết mang đến những món ăn ngon nhất, tươi mới nhất và dịch vụ giao hàng nhanh chóng nhất.</p>
                    <p>Với đội ngũ đầu bếp chuyên nghiệp và hệ thống giao hàng hiện đại, chúng tôi tự tin mang đến trải nghiệm ẩm thực tuyệt vời cho mọi khách hàng.</p>
                    <div class="stats">
                        <div class="stat-item">
                            <h3>10,000+</h3>
                            <p>Khách hàng hài lòng</p>
                        </div>
                        <div class="stat-item">
                            <h3>500+</h3>
                            <p>Món ăn đa dạng</p>
                        </div>
                        <div class="stat-item">
                            <h3>30 phút</h3>
                            <p>Thời gian giao hàng</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="asset\images\ChatGPT Image 16_43_12 7 thg 8, 2025.png" alt="Về chúng tôi">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Liên hệ với chúng tôi</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>Địa chỉ</h3>
                            <p>123 Xuân Thủy, Quận Cầu Giấy, TP.Hà Nội</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h3>Điện thoại</h3>
                            <p>0123 456 789</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h3>Email</h3>
                            <p>info@foodexpress.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h3>Giờ làm việc</h3>
                            <p>7:00 - 22:00 (Thứ 2 - Chủ nhật)</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form>
                        <div class="form-group">
                            <input type="text" placeholder="Họ và tên" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Số điện thoại" required>
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Nội dung tin nhắn" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Gửi tin nhắn</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php
    if (isset($_SESSION['order_success'])) {
        echo '<div style="background:#43a047;color:#fff;padding:14px 24px;border-radius:8px;margin:20px auto;max-width:500px;text-align:center;font-size:1.1em;">'
            . $_SESSION['order_success'] .
            '</div>';
        unset($_SESSION['order_success']);
    }
    
    if (isset($_SESSION['admin_error'])) {
        echo '<div style="background:#e74c3c;color:#fff;padding:14px 24px;border-radius:8px;margin:20px auto;max-width:500px;text-align:center;font-size:1.1em;">'
            . $_SESSION['admin_error'] .
            '</div>';
        unset($_SESSION['admin_error']);
    }
    ?>
</main>

<?php include 'includes/footer.php'; ?>
