<?php require 'include/auth.php'; require '../config/db.php'; 

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    if ($name) {
        $slug = strtolower(preg_replace('/[^a-z0-9-]+/', '-', $name));
        $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)")->execute([$name, $slug]);
    }
}
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Danh mục</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container {max-width: 800px; margin: 40px auto; padding: 0 20px;}
        .form-group {margin-bottom: 20px;}
        input, button {padding: 12px; font-size: 16px; border-radius: 8px; border: 1px solid #ddd;}
        input {width: 70%;}
        button {background: #ff4500; color: white; border: none; cursor: pointer; width: 28%;}
        button:hover {background: #e03e00;}
        table {width: 100%; border-collapse: collapse; margin-top: 20px; background: white;}
        th, td {padding: 15px; text-align: left; border-bottom: 1px solid #eee;}
        th {background: #ff4500; color: white;}
        .delete-btn {color: #e74c3c; text-decoration: none;}
        .delete-btn:hover {text-decoration: underline;}
    </style>
</head>
<body>

<div class="header">
    <h1>QUẢN LÝ DANH MỤC</h1>
</div>

<div class="admin-container">
    <form method="post" class="form-group">
        <input type="text" name="name" placeholder="Tên danh mục mới" required>
        <button type="submit" name="add">Thêm</button>
    </form>

    <table>
        <tr><th>ID</th><th>Tên</th><th>Slug</th><th>Hành động</th></tr>
        <?php foreach($pdo->query("SELECT * FROM categories ORDER BY id") as $c): ?>
        <tr>
            <td><?=$c['id']?></td>
            <td><?=$c['name']?></td>
            <td><code><?=$c['slug']?></code></td>
            <td><a href="?del=<?=$c['id']?>" class="delete-btn" onclick="return confirm('Xóa thật?')">Xóa</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="index.php" style="display:block; margin-top:30px; color:#ff4500;">← Quay lại</a>
</div>

<?php include '../footer.php'; ?>
</body>
</html>