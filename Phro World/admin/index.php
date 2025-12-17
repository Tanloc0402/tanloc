<?php require __DIR__ . '/include/auth.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .admin-container {max-width: 1000px; margin: 40px auto; padding: 0 20px;}
        .admin-grid {display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;}
        .admin-card {background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); text-align: center;}
        .admin-card i {font-size: 50px; color: #ff4500; margin-bottom: 15px;}
        .admin-card h3 {font-size: 22px; margin-bottom: 10px;}
        .admin-card a {color: #ff4500; text-decoration: none; font-weight: bold;}
        .admin-card a:hover {text-decoration: underline;}
        .logout-btn {color: #e74c3c;}
    </style>
</head>
<body>

<div class="header">
    <h1>ADMIN PANEL</h1>
    <p>Xin chào, <?=$_SESSION['admin_name']?>!</p>
</div>

<div class="admin-container">
    <div class="admin-grid">
        <div class="admin-card">
            <i class="fas fa-list"></i>
            <h3>Danh mục</h3>
            <a href="categories.php">Vào ngay →</a>
        </div>
        <div class="admin-card">
            <i class="fas fa-mobile-alt"></i>
            <h3>Sản phẩm</h3>
            <a href="products.php">Vào ngay →</a>
        </div>
        <div class="admin-card">
            <i class="fas fa-shopping-cart"></i>
            <h3>Đơn hàng</h3>
            <a href="orders.php">Vào ngay →</a>
        </div>
        <div class="admin-card">
            <i class="fas fa-sign-out-alt"></i>
            <h3>Đăng xuất</h3>
            <a href="logout.php" class="logout-btn">Thoát →</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html>