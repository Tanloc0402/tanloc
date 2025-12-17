<?php 
session_start(); 
require '../config/db.php';

if ($_POST) {
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['password'] ?? '';

    // First try to find by name (username), then fallback to email for compatibility
    $stmt = $pdo->prepare("SELECT * FROM users WHERE name = ? AND role = 'admin' LIMIT 1");
    $stmt->execute([$user]);
    $admin = $stmt->fetch();
    if (!$admin) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$user]);
        $admin = $stmt->fetch();
    }

    if ($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin</title>
    <style>
        * {margin:0;padding:0;box-sizing:border-box;}
        body {font-family:Arial;background:#f0f2f5;display:flex;align-items:center;justify-content:center;height:100vh;}
        .login-box {background:white;padding:40px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.1);width:380px;}
        .login-box h2 {text-align:center;color:#ff4500;margin-bottom:20px;font-size:28px;}
        input, button {width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ddd;font-size:16px;}
        button {background:#ff4500;color:white;border:none;cursor:pointer;font-weight:bold;}
        button:hover {background:#e03e00;}
        .error {color:red;text-align:center;margin:10px 0;}
        .note {font-size:14px;color:#666;text-align:center;margin-top:15px;}
    </style>
</head>
<body>
<div class="login-box">
    <h2>ADMIN LOGIN</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="user" placeholder="Tên đăng nhập (ví dụ: admin)" value="<?=htmlspecialchars($_POST['user'] ?? '')?>" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit">Đăng nhập</button>
    </form>
</div>
</body>
</html>