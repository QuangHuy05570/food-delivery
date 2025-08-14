<?php
session_start();
require_once '../includes/db.php';
include '../includes/header.php';

$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
?>
<main class="menu-page" style="margin-top: 140px;">
    <div class="menu-hero" style="padding: 40px 0 20px 0;">
        <div class="container">
            <h1>Thực đơn của chúng tôi</h1>
            <p>Khám phá những món ăn ngon nhất được chế biến bởi đội ngũ đầu bếp chuyên nghiệp</p>
        </div>
    </div>
    <div class="menu-content">
        <div class="container">
            <!-- Search and Filter -->
            <div class="menu-filters" style="display:flex;flex-wrap:wrap;align-items:center;gap:1.5rem;margin-bottom:2rem;">
                <form class="search-form" style="flex:1;max-width:320px;display:flex;align-items:center;">
                    <input type="text" name="search" placeholder="Tìm kiếm món ăn..." value="<?php echo htmlspecialchars($search); ?>" style="flex:1;padding:0.7rem 1rem;border-radius:25px 0 0 25px;border:2px solid #e1e5e9;font-size:1rem;outline:none;">
                    <button type="submit" style="background:#e74c3c;border:none;color:white;padding:0.7rem 1.2rem;border-radius:0 25px 25px 0;cursor:pointer;font-size:1.1rem;">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                <div class="category-filters" style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    <a href="menu.php" class="filter-btn <?php echo !$category_filter ? 'active' : ''; ?>" style="padding:0.5rem 1.2rem;border-radius:20px;border:none;background:<?php echo !$category_filter ? '#e74c3c' : '#f8f9fa'; ?>;color:<?php echo !$category_filter ? 'white' : '#333'; ?>;font-weight:500;text-decoration:none;transition:0.2s;">Tất cả</a>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM categories");
                    while($category = $stmt->fetch()) {
                        $active = $category_filter == $category['id'] ? 'active' : '';
                        $isActive = $category_filter == $category['id'];
                    ?>
                    <a href="menu.php?category=<?php echo $category['id']; ?>" class="filter-btn <?php echo $active; ?>" style="padding:0.5rem 1.2rem;border-radius:20px;border:none;background:<?php echo $isActive ? '#e74c3c' : '#f8f9fa'; ?>;color:<?php echo $isActive ? 'white' : '#333'; ?>;font-weight:500;text-decoration:none;transition:0.2s;">
                        <?php echo $category['name']; ?>
                    </a>
                    <?php } ?>
                </div>
            </div>
            <!-- Menu Grid -->
            <div class="menu-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:2rem;">
                <?php
                $where_conditions = ["f.is_available = 1"];
                $params = [];
                if ($category_filter) {
                    $where_conditions[] = "f.category_id = ?";
                    $params[] = $category_filter;
                }
                if ($search) {
                    $where_conditions[] = "(f.name LIKE ? OR f.description LIKE ?)";
                    $params[] = "%$search%";
                    $params[] = "%$search%";
                }
                $where_clause = implode(" AND ", $where_conditions);
                $sql = "SELECT f.*, c.name as category_name FROM foods f 
                    JOIN categories c ON f.category_id = c.id 
                    WHERE $where_clause
                    ORDER BY f.name";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                while($food = $stmt->fetch()) {
                ?>
                <div class="menu-item" style="background:#fff;border-radius:18px;box-shadow:0 4px 18px rgba(0,0,0,0.08);padding:1.2rem;display:flex;flex-direction:column;align-items:center;transition:box-shadow 0.2s;">
                    <div class="menu-item-image" style="width:100%;height:180px;overflow:hidden;border-radius:12px;margin-bottom:1rem;display:flex;align-items:center;justify-content:center;background:#f8f9fa;">
                        <img src="<?php echo $food['image']; ?>" alt="<?php echo htmlspecialchars($food['name']); ?>" style="max-width:100%;max-height:100%;object-fit:cover;">
                    </div>
                    <div class="menu-item-content" style="width:100%;">
                        <h4 style="margin-bottom:0.3rem;font-size:1.2rem;font-weight:700;line-height:1.2;"> <?php echo htmlspecialchars($food['name']); ?> </h4>
                        <div class="menu-item-category" style="color:#888;font-size:0.95rem;margin-bottom:0.2rem;"> <?php echo htmlspecialchars($food['category_name']); ?> </div>
                        <div class="menu-item-desc" style="color:#555;font-size:0.97rem;margin-bottom:0.7rem;min-height:36px;"> <?php echo htmlspecialchars($food['description']); ?> </div>
                        <div class="menu-item-bottom" style="display:flex;align-items:center;justify-content:space-between;">
                            <span class="menu-item-price" style="color:#e74c3c;font-weight:700;font-size:1.1rem;">
                                <?php echo number_format($food['price'],0,',','.'); ?> đ
                            </span>
                            <form action="../actions/add_to_cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                                <button type="submit" class="btn btn-primary add-to-cart-btn" data-food-id="<?php echo $food['id']; ?>" style="background:#e74c3c;color:white;border:none;padding:0.5rem 1.2rem;border-radius:25px;font-weight:600;font-size:1rem;display:flex;align-items:center;gap:0.5rem;cursor:pointer;transition:background 0.2s;">
                                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
