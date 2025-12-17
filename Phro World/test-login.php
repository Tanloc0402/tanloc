<?php
require 'config/db.php';

echo "<h2>TEST ĐĂNG NHẬP</h2>";

$email = 'admin@gmail.com';
$password = '123456';

// Lấy thông tin admin từ DB
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
$stmt->execute([$email]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<h3>Thông tin tài khoản:</h3>";
if ($admin) {
    echo "<p><strong>Email:</strong> " . $admin['email'] . "</p>";
    echo "<p><strong>Role:</strong> " . $admin['role'] . "</p>";
    echo "<p><strong>Hash từ DB:</strong> " . $admin['password'] . "</p>";
} else {
    echo "<p style='color:red;'>❌ Không tìm thấy tài khoản admin!</p>";
    exit;
}

echo "<h3>Test kiểm tra mật khẩu:</h3>";
echo "<p><strong>Mật khẩu nhập:</strong> " . $password . "</p>";

// Test password_verify
$verified = password_verify($password, $admin['password']);
echo "<p><strong>password_verify kết quả:</strong> " . ($verified ? "<span style='color:green;'>✓ TRUE (Đúng)</span>" : "<span style='color:red;'>✗ FALSE (Sai)</span>") . "</p>";

if ($verified) {
    echo "<p style='color:green;'><strong>✓ Mật khẩu chính xác! Bạn có thể đăng nhập.</strong></p>";
} else {
    echo "<p style='color:red;'><strong>✗ Mật khẩu không khớp!</strong></p>";
    echo "<p>Cập nhật mật khẩu mới...</p>";
    
    $new_hash = password_hash($password, PASSWORD_DEFAULT);
    $update_stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@gmail.com'");
    $update_stmt->execute([$new_hash]);
    
    echo "<p style='color:green;'>✓ Cập nhật mật khẩu thành công!</p>";
    echo "<p><strong>Hash mới:</strong> " . $new_hash . "</p>";
    
    // Test lại
    $verified_again = password_verify($password, $new_hash);
    echo "<p><strong>Test lại:</strong> " . ($verified_again ? "<span style='color:green;'>✓ OK</span>" : "<span style='color:red;'>✗ Lỗi</span>") . "</p>";
}
?>
