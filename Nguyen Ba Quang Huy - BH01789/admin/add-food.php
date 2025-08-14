<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: /Food-express/pages/login.php');
    exit();
}

// Khởi tạo biến thông báo
$notification = ['type' => '', 'message' => ''];

// Xử lý khi form được submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $category_id = $_POST['category_id'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    
    // Xử lý upload ảnh
    $image = null;
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
        $target_dir = "uploads/foods/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $imageFileType;
        $final_target = $target_dir . $new_filename;
        
        // Kiểm tra kích thước file (tối đa 5MB)
        if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
            $notification['type'] = 'error';
            $notification['message'] = 'File ảnh không được vượt quá 5MB';
        } 
        // Kiểm tra định dạng file
        elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            $notification['type'] = 'error';
            $notification['message'] = 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF)';
        } 
        // Di chuyển file ảnh vào thư mục đích
        elseif (move_uploaded_file($_FILES["image"]["tmp_name"], $final_target)) {
            $image = $new_filename;
        } else {
            $notification['type'] = 'error';
            $notification['message'] = 'Có lỗi khi upload ảnh';
        }
    }
    
    // Validate dữ liệu
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Tên món ăn không được để trống";
    }
    
    if (empty($category_id)) {
        $errors[] = "Vui lòng chọn danh mục";
    }
    
    if ($price <= 0) {
        $errors[] = "Giá tiền phải lớn hơn 0";
    }
    
    if (!$image) {
        $errors[] = "Vui lòng chọn ảnh món ăn";
    }
    
    // Nếu không có lỗi, tiến hành lưu vào database
    if (empty($errors) && empty($notification['message'])) {
        try {
            // Chuẩn bị câu lệnh SQL
            $stmt = $pdo->prepare("INSERT INTO foods 
                (category_id, name, description, price, image, is_available, is_featured, sort_order, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
            
            // Thực thi câu lệnh
            $stmt->execute([
                $category_id,
                $name,
                $description,
                $price,
                $image,
                $is_available,
                $is_featured,
                $sort_order
            ]);
            
            // Thông báo thành công
            $notification['type'] = 'success';
            $notification['message'] = 'Món ăn đã được thêm thành công!';
            
            // Reset form sau khi thêm thành công
            $_POST = [];
            $_FILES = [];
        } catch (PDOException $e) {
            $notification['type'] = 'error';
            $notification['message'] = 'Lỗi database: ' . $e->getMessage();
            
            // Xóa ảnh đã upload nếu có lỗi
            if ($image && file_exists($target_dir . $image)) {
                unlink($target_dir . $image);
            }
        }
    } elseif (empty($notification['message'])) {
        $notification['type'] = 'error';
        $notification['message'] = implode('<br>', $errors);
    }
}

// Lấy danh sách danh mục từ database
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $notification['type'] = 'error';
    $notification['message'] = 'Không thể tải danh sách danh mục: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm món ăn mới - Food Express</title>
    <link rel="icon" type="image/png" href="../asset/images/Logo-Btec.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e74c3c;
            --secondary-color: #c0392b;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --text-color: #333;
            --border-radius: 8px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #f9f9f9;
            color: var(--text-color);
            line-height: 1.6;
        }

        /* Header Style */
        .main-header {
            background-color: white;
            box-shadow: var(--box-shadow);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .logo span {
            color: var(--dark-color);
            margin-left: 5px;
        }

        .main-nav {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .main-nav li {
            margin-left: 25px;
            position: relative;
        }

        .main-nav a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 600;
            font-size: 16px;
            transition: var(--transition);
            padding: 5px 0;
            position: relative;
            display: block;
        }

        .main-nav a:hover {
            color: var(--primary-color);
        }

        .main-nav a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            bottom: 0;
            left: 0;
            transition: var(--transition);
        }

        .main-nav a:hover:after {
            width: 100%;
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .form-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 24px;
            color: var(--dark-color);
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .page-title i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        /* Form Elements */
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }

        .form-group {
            flex: 0 0 100%;
            padding: 0 15px;
            margin-bottom: 20px;
        }

        @media (min-width: 768px) {
            .form-group.half {
                flex: 0 0 50%;
            }
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }

        label.required:after {
            content: " *";
            color: var(--primary-color);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 15px;
            transition: var(--transition);
            background-color: #f8f9fa;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2);
            outline: none;
            background-color: white;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* File Upload */
        .file-upload {
            position: relative;
            overflow: hidden;
        }

        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-label {
            display: block;
            padding: 30px;
            background-color: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: var(--border-radius);
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .file-upload-label:hover {
            border-color: var(--primary-color);
            background-color: #f0f0f0;
        }

        .file-upload-label i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            display: block;
        }

        .file-upload-preview {
            margin-top: 20px;
            text-align: center;
        }

        .file-upload-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: var(--border-radius);
            border: 1px solid #eee;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        /* Checkbox */
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .checkbox-group input[type="checkbox"] {
            margin-right: 10px;
            width: 18px;
            height: 18px;
        }

        .checkbox-group label {
            margin-bottom: 0;
            font-weight: normal;
            cursor: pointer;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 25px;
            font-size: 15px;
            font-weight: 500;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 2px 5px rgba(231, 76, 60, 0.3);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.4);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            margin-right: 10px;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        /* Notification */
        .notification {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: var(--border-radius);
            display: none;
            animation: fadeIn 0.5s;
        }

        .notification.show {
            display: block;
        }

        .notification.success {
            background-color: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.2);
        }

        .notification.error {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(231, 76, 60, 0.2);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                padding: 15px;
            }

            .logo {
                margin-bottom: 15px;
            }

            .main-nav {
                width: 100%;
                justify-content: space-between;
            }

            .main-nav li {
                margin-left: 0;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                margin-bottom: 10px;
            }

            .btn-secondary {
                margin-right: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <a href="index.php" class="logo">
                <img src="../asset/images/Logo-Btec.png" alt="Food Express Logo" style="height: 40px; width: auto; margin-right: 10px;">
                <span>Food Express</span>
            </a>
            <ul class="main-nav">
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="menu.php">Thực đơn</a></li>
                <li><a href="manage-foods.php">Quản lý món ăn</a></li>
                <li><a href="logout.php">Đăng xuất</a></li>
            </ul>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-content">
        <div class="form-container">
            <h1 class="page-title">
                <i class="fas fa-utensils"></i> Thêm món ăn mới
            </h1>
            
            <!-- Hiển thị thông báo từ PHP -->
            <?php if (!empty($notification['message'])): ?>
                <div class="notification <?= $notification['type'] ?> show">
                    <?= $notification['message'] ?>
                </div>
            <?php endif; ?>
            
            <form id="add-food-form" action="add-food.php" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group half">
                        <label for="name" class="required">Tên món ăn</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               placeholder="Ví dụ: Phở bò đặc biệt" required
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                    </div>

                    <div class="form-group half">
                        <label for="category_id" class="required">Danh mục</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" 
                                    <?= ($_POST['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group half">
                        <label for="price" class="required">Giá tiền (VND)</label>
                        <input type="number" id="price" name="price" class="form-control" 
                               placeholder="Ví dụ: 45000" min="0" step="0.01" required
                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                    </div>

                    <div class="form-group half">
                        <label for="sort_order">Thứ tự sắp xếp</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-control" 
                               placeholder="Số càng nhỏ càng hiển thị trước" 
                               value="<?= htmlspecialchars($_POST['sort_order'] ?? 0) ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Mô tả món ăn</label>
                        <textarea id="description" name="description" class="form-control" 
                                  placeholder="Mô tả chi tiết về thành phần, cách chế biến..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="required">Ảnh món ăn</label>
                        <div class="file-upload">
                            <label for="image" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Kéo thả ảnh vào đây hoặc click để chọn</span>
                                <small>(Định dạng: JPG, PNG, tối đa 5MB)</small>
                            </label>
                            <input type="file" id="image" name="image" class="file-upload-input" accept="image/*" required>
                        </div>
                        <div class="file-upload-preview">
                            <img id="image-preview" src="#" alt="Preview" style="display: none;">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="is_available" name="is_available" value="1" 
                                   <?= ($_POST['is_available'] ?? 1) ? 'checked' : '' ?>>
                            <label for="is_available">Hiển thị trên menu</label>
                        </div>

                        <div class="checkbox-group">
                            <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                                   <?= ($_POST['is_featured'] ?? 0) ? 'checked' : '' ?>>
                            <label for="is_featured">Món đặc biệt</label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Nhập lại
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu món ăn
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Hiển thị preview ảnh khi chọn file
        document.getElementById('image').addEventListener('change', function(e) {
            const preview = document.getElementById('image-preview');
            const file = e.target.files[0];
            
            if (file) {
                // Kiểm tra kích thước file
                if (file.size > 5 * 1024 * 1024) {
                    alert('File ảnh không được vượt quá 5MB');
                    this.value = '';
                    return;
                }
                
                // Kiểm tra định dạng file
                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Chỉ chấp nhận file ảnh (JPG, PNG, GIF)');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
                preview.src = '#';
            }
        });
    </script>
</body>
</html>