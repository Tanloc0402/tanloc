<?php
require 'config/db.php';

echo "<h2>KIỂM TRA DATABASE</h2>";

// 1. Kiểm tra bảng users có tồn tại không
try {
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'users'");
    $stmt->execute();
    $table = $stmt->fetch();
    if ($table) {
        echo "<p style='color:green;'>✓ Bảng 'users' tồn tại</p>";
    } else {
        echo "<p style='color:red;'>✗ Bảng 'users' KHÔNG tồn tại</p>";
        echo "<p>Tạo bảng bây giờ...</p>";
        $pdo->exec("
            CREATE TABLE users (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(100),
                email VARCHAR(100) UNIQUE,
                password VARCHAR(255),
                role VARCHAR(50),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        echo "<p style='color:green;'>✓ Tạo bảng thành công!</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>Lỗi: " . $e->getMessage() . "</p>";
}

// 2. Kiểm tra tài khoản admin
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = 'admin@gmail.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p style='color:green;'>✓ Tài khoản admin tồn  tại</p>";
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
    } else {
        echo "<p style='color:orange;'>⚠ Tài khoản admin KHÔNG tồn tại, tạo mới...</p>";
        
        $password = "123456";
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin', 'admin@gmail.com', $hash, 'admin']);
        
        echo "<p style='color:green;'>✓ Tạo tài khoản admin thành công!</p>";
        echo "<p><strong>Email:</strong> admin@gmail.com</p>";
        echo "<p><strong>Password:</strong> 123456</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>Lỗi: " . $e->getMessage() . "</p>";
}

// 3. Liệt kê tất cả users
echo "<h3>Tất cả tài khoản:</h3>";
try {
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users");
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    if (!empty($users)) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['name'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Không có tài khoản nào</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'>Lỗi: " . $e->getMessage() . "</p>";
}
?>
