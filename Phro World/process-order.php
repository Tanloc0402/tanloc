<?php require 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn Hàng Thành Công - Phro World</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .success-container {max-width: 700px; margin: 80px auto; padding: 0 20px; text-align: center;}
        .success-card {background: white; padding: 50px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);}
        .success-icon {font-size: 80px; color: #27ae60; margin-bottom: 20px;}
        .success-card h1 {color: #1a1a2e; font-size: 32px; margin-bottom: 15px;}
        .success-card p {color: #666; font-size: 16px; margin-bottom: 10px;}
        .order-info {background: linear-gradient(135deg, #f9f9f9, #f0f0f0); padding: 25px; border-radius: 12px; margin: 30px 0; text-align: left; border-left: 4px solid #e8c77a;}
        .info-row {display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #ddd;}
        .info-row:last-child {border-bottom: none;}
        .info-label {color: #666; font-weight: bold;}
        .info-value {color: #1a1a2e; font-weight: bold;}
        .btn-home {display: inline-block; margin-top: 30px; padding: 14px 40px; background: linear-gradient(135deg, #1a1a2e, #16213e); color: white; text-decoration: none; border-radius: 10px; font-weight: bold; transition: 0.3s; border: 2px solid #e8c77a;}
        .btn-home:hover {background: linear-gradient(135deg, #e8c77a, #d4af37); color: #1a1a2e; transform: translateY(-3px); box-shadow: 0 8px 25px rgba(232,199,122,0.3);}
    </style>
</head>
<body>

<div class="header">
    <a href="shop.php"><h1>PHRO WORLD</h1></a>
    <p>Điện thoại & Phụ kiện chính hãng - Giá tốt nhất!</p>
</div>

<div class="success-container">
    <?php
    if (isset($_GET['order_id'])) {
        $order_id = intval($_GET['order_id']);
        
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch();
        
        if ($order) {
            echo '<div class="success-card">';
            echo '<div class="success-icon">✓</div>';
            echo '<h1>Đơn Hàng Thành Công!</h1>';
            echo '<p>Cảm ơn bạn đã mua hàng tại Phro World.</p>';
            echo '<p style="color: #e8c77a; font-weight: bold; font-size: 18px;">Mã đơn hàng: #' . $order_id . '</p>';
            
            echo '<div class="order-info">';
            echo '<div class="info-row">';
            echo '<span class="info-label">Khách hàng:</span>';
            echo '<span class="info-value">' . $order['customer_name'] . '</span>';
            echo '</div>';
            echo '<div class="info-row">';
            echo '<span class="info-label">Email:</span>';
            echo '<span class="info-value">' . $order['customer_email'] . '</span>';
            echo '</div>';
            echo '<div class="info-row">';
            echo '<span class="info-label">Điện thoại:</span>';
            echo '<span class="info-value">' . $order['customer_phone'] . '</span>';
            echo '</div>';
            echo '<div class="info-row">';
            echo '<span class="info-label">Địa chỉ:</span>';
            echo '<span class="info-value">' . $order['customer_address'] . ', ' . $order['customer_city'] . '</span>';
            echo '</div>';
            echo '<div class="info-row">';
            echo '<span class="info-label">Tổng tiền:</span>';
            echo '<span class="info-value" style="color: #e8c77a; font-size: 18px;">' . number_format($order['total']) . ' ₫</span>';
            echo '</div>';
            echo '<div class="info-row">';
            echo '<span class="info-label">Trạng thái:</span>';
            echo '<span class="info-value" style="color: #ff9800;">Đang xử lý</span>';
            echo '</div>';
            echo '</div>';
            
            echo '<p style="color: #666; font-size: 14px;">Chúng tôi sẽ liên hệ với bạn sớm nhất để xác nhận và giao hàng.</p>';
            echo '<a href="shop.php" class="btn-home">← Tiếp tục mua sắm</a>';
            echo '</div>';
        } else {
            echo '<div class="success-card">';
            echo '<h1 style="color: #e74c3c;">Không tìm thấy đơn hàng</h1>';
            echo '<a href="shop.php" class="btn-home">← Về trang chủ</a>';
            echo '</div>';
        }
    } else {
        echo '<div class="success-card">';
        echo '<h1 style="color: #e74c3c;">Lỗi</h1>';
        echo '<p>Không có thông tin đơn hàng.</p>';
        echo '<a href="shop.php" class="btn-home">← Về trang chủ</a>';
        echo '</div>';
    }
    ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
