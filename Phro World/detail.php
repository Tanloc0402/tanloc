<?php 
session_start(); 
require 'config/db.php'; 


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: shop.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: shop.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$product['name']?> - Phro World</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>


    <div class="header">
        <a href="shop.php"><h1>PHRO WORLD</h1></a>
        <p>Điện thoại & Phụ kiện chính hãng</p>
    </div>


    <a href="cart.php" class="cart-link">
        <i class="fas fa-shopping-cart"></i> Giỏ hàng 
        <span><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></span>
    </a>


    <div class="detail-container">
        <div class="product-image">
            <img src="assets/images/<?=$product['image'] ?: 'placeholder.jpg'?>" alt="<?=$product['name']?>">
        </div>
        <div class="product-info">
            <h1><?=$product['name']?></h1>
            <div class="price"><?=number_format($product['price'])?> ₫</div>
            <div class="stock <?= $product['stock'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                <?= $product['stock'] > 0 ? "Còn hàng ($product[stock] sản phẩm)" : "Hết hàng" ?>
            </div>
            <p class="description">
                <?= $product['description'] ? nl2br(htmlspecialchars($product['description'])) : 'Chưa có mô tả chi tiết.' ?>
            </p>

            <?php if ($product['stock'] > 0): ?>
                <a href="add-to-cart.php?id=<?=$product['id']?>" class="add-to-cart-btn">
                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                </a>
            <?php else: ?>
                <button class="add-to-cart-btn disabled" disabled>
                    <i class="fas fa-ban"></i> Hết hàng
                </button>
            <?php endif; ?>

            <a href="shop.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>
    </div>


    <?php  include 'footer.php'; ?>

</body>
</html>