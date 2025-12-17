<?php
session_start();
require 'config/db.php';

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    // Kiểm tra sản phẩm có tồn tại không
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if ($product) {
        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Thêm vào giỏ hoặc tăng số lượng
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        
        // Redirect về trang trước hoặc giỏ hàng
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'shop.php';
        header("Location: " . $referer);
        exit;
    }
}

// Nếu không có id, redirect về shop
header("Location: shop.php");
exit;
?>
