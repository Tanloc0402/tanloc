<?php session_start(); require 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng - Phro World</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .cart-container {max-width: 1200px; margin: 40px auto; padding: 0 20px;}
        .cart-header {text-align: center; margin-bottom: 40px;}
        .cart-header h1 {color: #1a1a2e; font-size: 36px; margin-bottom: 10px;}
        .cart-table {width: 100%; border-collapse: collapse; background: white; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;}
        .cart-table th {background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 18px; text-align: left; font-weight: 600;}
        .cart-table td {padding: 18px; border-bottom: 1px solid #eee;}
        .cart-table tr:hover {background: #f9f9f9;}
        .product-img {width: 80px; height: 80px; object-fit: contain; border-radius: 8px;}
        .qty-input {width: 70px; padding: 8px; border: 1px solid #ddd; border-radius: 8px; text-align: center; font-weight: bold;}
        .btn-update {background: #1a1a2e; color: white; padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s;}
        .btn-update:hover {background: #e8c77a; color: #1a1a2e;}
        .btn-remove {background: #e74c3c; color: white; padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s;}
        .btn-remove:hover {background: #c0392b;}
        .cart-summary {max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08);}
        .summary-row {display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee;}
        .summary-total {font-size: 24px; font-weight: bold; color: #1a1a2e; padding: 15px 0; border-top: 2px solid #e8c77a;}
        .summary-total span {color: #e8c77a;}
        .btn-checkout {width: 100%; background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 16px; border: none; border-radius: 10px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 20px; border: 2px solid #e8c77a;}
        .btn-checkout:hover {background: linear-gradient(135deg, #e8c77a, #d4af37); color: #1a1a2e; transform: translateY(-3px); box-shadow: 0 8px 25px rgba(232,199,122,0.3);}
        .btn-continue {width: 100%; background: white; color: #1a1a2e; padding: 14px; border: 2px solid #1a1a2e; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s;}
        .btn-continue:hover {background: #1a1a2e; color: white;}
        .empty-cart {text-align: center; padding: 60px 20px;}
        .empty-cart i {font-size: 80px; color: #ddd; margin-bottom: 20px;}
        .empty-cart p {font-size: 20px; color: #999; margin-bottom: 30px;}
    </style>
</head>
<body>

<div class="header">
    <a href="shop.php"><h1>PHRO WORLD</h1></a>
    <p>Điện thoại & Phụ kiện chính hãng - Giá tốt nhất!</p>
</div>

<a href="cart.php" class="cart-link" style="opacity: 0.7;">
    <i class="fas fa-shopping-cart"></i> Giỏ hàng 
    <span><?php echo (isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0); ?></span>
</a>

<div class="cart-container">
    <div class="cart-header">
        <h1>🛒 GIỎ HÀNG CỦA BẠN</h1>
        <p style="color: #666; font-size: 16px;">Quản lý sản phẩm của bạn trước khi thanh toán</p>
    </div>

    <?php
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo '
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <p>Giỏ hàng của bạn đang trống</p>
            <a href="shop.php" class="btn-continue" style="display: inline-block; padding: 12px 40px; text-decoration: none;">Quay lại mua sắm</a>
        </div>
        ';
    } else {
        // Xử lý cập nhật số lượng
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
            foreach ($_POST['qty'] as $product_id => $qty) {
                $qty = intval($qty);
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$product_id]);
                } else {
                    $_SESSION['cart'][$product_id] = $qty;
                }
            }
            header("Location: cart.php");
            exit;
        }

        // Xử lý xóa sản phẩm
        if (isset($_GET['remove'])) {
            $product_id = intval($_GET['remove']);
            unset($_SESSION['cart'][$product_id]);
            header("Location: cart.php");
            exit;
        }

        $total = 0;
        echo '<form method="post">';
        echo '<table class="cart-table">';
        echo '<tr>';
        echo '<th>Sản phẩm</th>';
        echo '<th>Giá</th>';
        echo '<th>Số lượng</th>';
        echo '<th>Tổng cộng</th>';
        echo '<th>Thao tác</th>';
        echo '</tr>';

        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();

            if ($product) {
                $subtotal = $product['price'] * $qty;
                $total += $subtotal;

                echo '<tr>';
                echo '<td style="display: flex; align-items: center; gap: 15px;">';
                echo '<img src="assets/images/' . ($product['image'] ?: 'placeholder.jpg') . '" class="product-img">';
                echo '<strong>' . $product['name'] . '</strong>';
                echo '</td>';
                echo '<td>' . number_format($product['price']) . ' ₫</td>';
                echo '<td>';
                echo '<input type="number" name="qty[' . $product_id . ']" value="' . $qty . '" min="1" max="99" class="qty-input">';
                echo '</td>';
                echo '<td><strong>' . number_format($subtotal) . ' ₫</strong></td>';
                echo '<td>';
                echo '<a href="cart.php?remove=' . $product_id . '" class="btn-remove" onclick="return confirm(\'Xóa sản phẩm này?\')">🗑 Xóa</a>';
                echo '</td>';
                echo '</tr>';
            }
        }

        echo '</table>';
        echo '<div style="text-align: center; margin: 25px 0;">';
        echo '<button type="submit" name="update_cart" class="btn-update">Cập nhật giỏ hàng</button>';
        echo '</div>';
        echo '</form>';

        echo '<div class="cart-summary">';
        echo '<div class="summary-row">';
        echo '<strong>Tạm tính:</strong>';
        echo '<strong>' . number_format($total) . ' ₫</strong>';
        echo '</div>';
        echo '<div class="summary-row">';
        echo '<strong>Phí vận chuyển:</strong>';
        echo '<strong>Miễn phí</strong>';
        echo '</div>';
        echo '<div class="summary-total">';
        echo '<strong>Tổng tiền: <span>' . number_format($total) . ' ₫</span></strong>';
        echo '</div>';
        echo '<form action="checkout.php" method="post">';
        echo '<input type="hidden" name="total" value="' . $total . '">';
        echo '<button type="submit" class="btn-checkout">💳 THANH TOÁN NGAY</button>';
        echo '</form>';
        echo '<a href="shop.php" class="btn-continue" style="display: block; margin-top: 15px; padding: 14px; text-decoration: none; text-align: center;">← Tiếp tục mua sắm</a>';
        echo '</div>';
    }
    ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
