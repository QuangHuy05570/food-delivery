<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy food_id từ POST (có thể từ form hoặc AJAX)
    $food_id = isset($_POST['food_id']) ? (int)$_POST['food_id'] : 0;
    if ($food_id > 0) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$food_id])) {
            $_SESSION['cart'][$food_id]++;
        } else {
            $_SESSION['cart'][$food_id] = 1;
        }
    }
    // Chuyển hướng về trang trước (menu)
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../pages/menu.php';
    header('Location: ' . $redirect);
    exit;
} else {
    header('Location: ../pages/menu.php');
    exit;
}
