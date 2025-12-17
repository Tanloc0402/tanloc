<?php
require 'config/db.php';

// Tạo hash cho mật khẩu "123456"
$password = "123456";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>MẬT KHẨU MỚI (123456)</h2>";
echo "<p>Hash: <code>$hash</code></p>";

// Cập nhật vào DB
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@gmail.com'");
$stmt->execute([$hash]);

echo "<p style='color:green;'>ĐÃ CẬP NHẬT MẬT KHẨU THÀNH CÔNG!</p>";
echo "<p>Đăng nhập bằng: <strong>admin@gmail.com / 123456</strong></p>";
?>