<?php session_start(); require 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - Phro World</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .checkout-container {max-width: 900px; margin: 40px auto; padding: 0 20px;}
        .checkout-header {text-align: center; margin-bottom: 40px;}
        .checkout-header h1 {color: #1a1a2e; font-size: 36px; margin-bottom: 10px;}
        .checkout-form {background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08);}
        .form-row {display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;}
        .form-row.full {grid-template-columns: 1fr;}
        .form-group {display: flex; flex-direction: column;}
        .form-group label {font-weight: bold; margin-bottom: 8px; color: #1a1a2e;}
        .form-group input, .form-group textarea {padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial;}
        .form-group input:focus, .form-group textarea:focus {outline: none; border-color: #e8c77a; box-shadow: 0 0 8px rgba(232,199,122,0.3);}
        .form-section {margin-bottom: 30px; padding-bottom: 30px; border-bottom: 2px solid #eee;}
        .form-section h2 {color: #1a1a2e; font-size: 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;}
        .form-section h2 i {color: #e8c77a; font-size: 24px;}
        .order-summary {background: linear-gradient(135deg, #f9f9f9, #f0f0f0); padding: 25px; border-radius: 12px; margin-bottom: 30px; border-left: 4px solid #e8c77a;}
        .summary-item {display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #ddd;}
        .summary-item:last-child {border-bottom: none;}
        .summary-total {font-size: 20px; font-weight: bold; color: #1a1a2e; padding: 15px 0; display: flex; justify-content: space-between;}
        .summary-total span {color: #e8c77a;}
        .btn-submit {width: 100%; background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; padding: 16px; border: none; border-radius: 10px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; border: 2px solid #e8c77a;}
        .btn-submit:hover {background: linear-gradient(135deg, #e8c77a, #d4af37); color: #1a1a2e; transform: translateY(-3px); box-shadow: 0 8px 25px rgba(232,199,122,0.3);}
        .btn-cancel {background: white; color: #1a1a2e; padding: 12px 30px; border: 2px solid #ddd; border-radius: 8px; text-decoration: none; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 15px;}
        .btn-cancel:hover {background: #f9f9f9; border-color: #1a1a2e;}
    </style>
</head>
<body>

<div class="header">
    <a href="shop.php"><h1>PHRO WORLD</h1></a>
    <p>Điện thoại & Phụ kiện chính hãng - Giá tốt nhất!</p>
</div>

<div class="checkout-container">
    <div class="checkout-header">
        <h1>💳 THANH TOÁN ĐƠN HÀNG</h1>
        <p style="color: #666; font-size: 16px;">Vui lòng điền đầy đủ thông tin để hoàn tất đơn hàng</p>
    </div>

    <?php
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo '<p style="text-align: center; color: #e74c3c; font-size: 18px;">Giỏ hàng trống! <a href="shop.php" style="color: #1a1a2e;">Quay lại mua sắm</a></p>';
    } else {
        // Tính tổng tiền
        $total = 0;
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            if ($product) {
                $total += $product['price'] * $qty;
            }
        }

        // Xử lý submit form
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $customer_name = trim($_POST['customer_name'] ?? '');
            $customer_email = trim($_POST['customer_email'] ?? '');
            $customer_phone = trim($_POST['customer_phone'] ?? '');
            $customer_address = trim($_POST['customer_address'] ?? '');
            $customer_city = trim($_POST['customer_city'] ?? '');
            $notes = trim($_POST['notes'] ?? '');

            if ($customer_name && $customer_email && $customer_phone && $customer_address && $customer_city) {
                // Tạo đơn hàng
                $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, customer_city, notes, total, status, created_at) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$customer_name, $customer_email, $customer_phone, $customer_address, $customer_city, $notes, $total, 'pending']);
                
                $order_id = $pdo->lastInsertId();

                // Thêm chi tiết đơn hàng
                foreach ($_SESSION['cart'] as $product_id => $qty) {
                    $stmt = $pdo->prepare("SELECT price, name FROM products WHERE id = ?");
                    $stmt->execute([$product_id]);
                    $product = $stmt->fetch();

                    if ($product) {
                        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) 
                                             VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$order_id, $product_id, $product['name'], $qty, $product['price']]);
                    }
                }

                // Xóa giỏ hàng
                unset($_SESSION['cart']);

                // Redirect tới trang thành công
                header("Location: process-order.php?order_id=" . $order_id);
                exit;
            } else {
                echo '<p style="color: #e74c3c; font-weight: bold; padding: 15px; background: #ffe8e8; border-radius: 8px; margin-bottom: 20px;">⚠️ Vui lòng điền đầy đủ tất cả các thông tin bắt buộc!</p>';
            }
        }
    ?>

    <form method="post" class="checkout-form">
        <!-- THÔNG TIN GIAO HÀNG -->
        <div class="form-section">
            <h2><i class="fas fa-user"></i> Thông Tin Giao Hàng</h2>
            <div class="form-row">
                <div class="form-group">
                    <label>Họ và tên *</label>
                    <input type="text" name="customer_name" required placeholder="Ví dụ: Nguyễn Văn A">
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="customer_email" required placeholder="example@gmail.com">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Số điện thoại *</label>
                    <input type="tel" name="customer_phone" required placeholder="0901234567">
                </div>
                <div class="form-group">
                    <label>Thành phố *</label>
                    <input type="text" name="customer_city" required placeholder="Ví dụ: TP.HCM">
                </div>
            </div>
            <div class="form-row full">
                <div class="form-group">
                    <label>Địa chỉ giao hàng *</label>
                    <textarea name="customer_address" rows="3" required placeholder="Số nhà, tên đường, quận..."></textarea>
                </div>
            </div>
        </div>

        <!-- GHI CHÚ THÊM -->
        <div class="form-section">
            <h2><i class="fas fa-sticky-note"></i> Ghi Chú Thêm</h2>
            <div class="form-row full">
                <div class="form-group">
                    <label>Ghi chú đơn hàng (tùy chọn)</label>
                    <textarea name="notes" rows="3" placeholder="Ví dụ: Giao vào buổi sáng, để tại cửa hàng..."></textarea>
                </div>
            </div>
        </div>

        <!-- TÓM TẮT ĐƠN HÀNG -->
        <div class="order-summary">
            <h3 style="color: #1a1a2e; margin-top: 0;">📦 Tóm Tắt Đơn Hàng</h3>
            <?php
            foreach ($_SESSION['cart'] as $product_id => $qty) {
                $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch();
                if ($product) {
                    echo '<div class="summary-item">';
                    echo '<span>' . $product['name'] . ' x' . $qty . '</span>';
                    echo '<strong>' . number_format($product['price'] * $qty) . ' ₫</strong>';
                    echo '</div>';
                }
            }
            ?>
            <div class="summary-total">
                <strong>Tổng tiền:</strong>
                <span><?=number_format($total)?> ₫</span>
            </div>
        </div>

        <!-- NÚT TH THANH TOÁN -->
        <button type="submit" class="btn-submit">✓ HOÀN TẤT ĐƠN HÀNG</button>
        <a href="cart.php" class="btn-cancel">← Quay lại giỏ hàng</a>
    </form>

    <?php } ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
