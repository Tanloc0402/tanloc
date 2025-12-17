<?php
require 'config/db.php';

echo "<h2>SETUP DATABASE CHO ĐƠN HÀNG</h2>";

// 1. Xóa bảng cũ nếu có (để tạo lại)
try {
    $pdo->exec("DROP TABLE IF EXISTS order_items");
    $pdo->exec("DROP TABLE IF EXISTS orders");
    echo "<p style='color:orange;'>⚠ Xóa bảng cũ</p>";
} catch (Exception $e) {
    // Bỏ qua lỗi
}

// 2. Tạo bảng orders
try {
    $pdo->exec("
        CREATE TABLE orders (
            id INT PRIMARY KEY AUTO_INCREMENT,
            customer_name VARCHAR(100) NOT NULL,
            customer_email VARCHAR(100) NOT NULL,
            customer_phone VARCHAR(20) NOT NULL,
            customer_address TEXT NOT NULL,
            customer_city VARCHAR(50) NOT NULL,
            notes TEXT,
            total BIGINT NOT NULL,
            status VARCHAR(20) DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "<p style='color:green;'>✓ Tạo bảng 'orders' thành công</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'>✗ Lỗi: " . $e->getMessage() . "</p>";
}

// 3. Tạo bảng order_items
try {
    $pdo->exec("
        CREATE TABLE order_items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            order_id INT NOT NULL,
            product_id INT,
            product_name VARCHAR(255) NOT NULL,
            quantity INT NOT NULL,
            price BIGINT NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        )
    ");
    echo "<p style='color:green;'>✓ Tạo bảng 'order_items' thành công</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'>✗ Lỗi: " . $e->getMessage() . "</p>";
}

echo "<p style='color:blue; margin-top:20px;'><strong>✓ Hệ thống giỏ hàng và đơn hàng đã sẵn sàng!</strong></p>";
echo "<p style='margin-top:30px; padding:15px; background:#fff3cd; border-radius:8px;'>";
echo "<strong>Các bước tiếp theo:</strong><br>";
echo "1. Quay lại trang shop và thêm sản phẩm vào giỏ<br>";
echo "2. Vào giỏ hàng (cart.php) và thanh toán<br>";
echo "3. Kiểm tra admin/orders.php để xem đơn hàng";
echo "</p>";
?>

