<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user']) || empty($_SESSION['cart'])) {
    header('Location: ../pages/checkout.php');
    exit;
}

$user_id = $_SESSION['user']['id'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$cart = $_SESSION['cart'];

// 1. Tính tổng số tiền
$total_amount = 0;
foreach ($cart as $food_id => $quantity) {
    $stmt = $pdo->prepare("SELECT price FROM foods WHERE id = ?");
    $stmt->execute([$food_id]);
    $food = $stmt->fetch();
    if ($food) {
        $price = $food['price'];
        $total_amount += $price * $quantity;
    }
}

// 2. Tạo số đơn hàng duy nhất
$order_number = uniqid('OD') . time() . rand(100,999);

// 3. Lưu đơn hàng vào bảng orders
$stmt = $pdo->prepare("INSERT INTO orders (user_id, address, phone, order_number, total_amount, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
$stmt->execute([$user_id, $address, $phone, $order_number, $total_amount]);
$order_id = $pdo->lastInsertId();

// 4. Lưu chi tiết đơn hàng vào bảng order_items
foreach ($cart as $food_id => $quantity) {
    $stmt = $pdo->prepare("SELECT name, price FROM foods WHERE id = ?");
    $stmt->execute([$food_id]);
    $food = $stmt->fetch();
    if ($food) {
        $price = $food['price'];
        $food_name = $food['name'];
        $stmt2 = $pdo->prepare("INSERT INTO order_items (order_id, food_id, food_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
        $stmt2->execute([$order_id, $food_id, $food_name, $quantity, $price]);
    }
}

// 5. Xóa giỏ hàng
unset($_SESSION['cart']);

// 6. Lưu thông báo thành công vào session
$_SESSION['order_success'] = "Đặt hàng thành công! Cảm ơn bạn đã mua hàng.";

// 7. Chuyển về trang index
header('Location: ../index.php');
exit;
