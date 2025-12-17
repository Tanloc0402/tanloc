<?php require 'include/auth.php'; require '../config/db.php'; 

// THÊM SẢN PHẨM
if (isset($_POST['add'])) {
    $cat = $_POST['category_id'];
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];

    $image = '';
    if ($_FILES['image']['name']) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image);
    }

    $slug = strtolower(preg_replace('/[^a-z0-9-]+/', '-', $name));
    $pdo->prepare("INSERT INTO products (category_id, name, slug, price, image, description, stock) VALUES (?,?,?,?,?,?,?)")
        ->execute([$cat, $name, $slug, $price, $image, $desc, $stock]);
    $success = "✓ Thêm sản phẩm thành công!";
}

// SỬA SẢN PHẨM
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $cat = $_POST['category_id'];
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];

    // Lấy ảnh cũ
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    $image = $product['image'];

    // Nếu có ảnh mới
    if ($_FILES['image']['name']) {
        if ($image && file_exists('../assets/images/' . $image)) {
            unlink('../assets/images/' . $image);
        }
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $image);
    }

    $slug = strtolower(preg_replace('/[^a-z0-9-]+/', '-', $name));
    $pdo->prepare("UPDATE products SET category_id=?, name=?, slug=?, price=?, image=?, description=?, stock=? WHERE id=?")
        ->execute([$cat, $name, $slug, $price, $image, $desc, $stock, $id]);
    $success = "✓ Cập nhật sản phẩm thành công!";
}

// XÓA SẢN PHẨM
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if ($product['image'] && file_exists('../assets/images/' . $product['image'])) {
        unlink('../assets/images/' . $product['image']);
    }
    
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    $success = "✓ Xóa sản phẩm thành công!";
}

// LẤY SẢN PHẨM CẦN SỬA
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container {max-width: 1000px; margin: 40px auto; padding: 0 20px;}
        .form-group {margin: 15px 0;}
        label {display: block; margin-bottom: 8px; font-weight: bold;}
        input, select, textarea {width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;}
        button {background: #ff4500; color: white; padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer;}
        button:hover {background: #e03e00;}
        table img {width: 60px; height: 60px; object-fit: cover; border-radius: 8px;}
        .back-link {margin-top: 30px; display: block; color: #ff4500;}
    </style>
</head>
<body>

<div class="header">
    <h1>QUẢN LÝ SẢN PHẨM</h1>
</div>

<div class="admin-container">
    <?php if(isset($success)): ?>
        <p style="color:green; font-weight:bold; margin:20px 0; background:#f0f8f0; padding:15px; border-radius:8px;"><?=$success?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <h2 style="color:#ff4500; margin-bottom:20px;"><?=$edit_product ? 'SỬA SẢN PHẨM' : 'THÊM SẢN PHẨM MỚI'?></h2>
        
        <?php if($edit_product): ?>
            <input type="hidden" name="id" value="<?=$edit_product['id']?>">
        <?php endif; ?>
        <div class="form-group">
            <label>Danh mục</label>
            <select name="category_id" required>
                <?php foreach($pdo->query("SELECT * FROM categories") as $c): ?>
                    <option value="<?=$c['id']?>" <?=$edit_product && $edit_product['category_id'] == $c['id'] ? 'selected' : ''?>><?=$c['name']?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tên sản phẩm</label>
            <input type="text" name="name" value="<?=$edit_product ? $edit_product['name'] : ''?>" required>
        </div>
        <div class="form-group">
            <label>Giá (VNĐ)</label>
            <input type="text" name="price" placeholder="Ví dụ: 500000, 5000000" value="<?=$edit_product ? number_format($edit_product['price'], 0, '.', '') : ''?>" required pattern="[0-9]+" title="Chỉ nhập số, không có dấu phẩy hoặc ký tự khác">
        </div>
        <div class="form-group">
            <label>Số lượng kho</label>
            <input type="text" name="stock" placeholder="Ví dụ: 10, 50, 100" value="<?=$edit_product ? $edit_product['stock'] : '0'?>" pattern="[0-9]+" title="Chỉ nhập số">
        </div>
        <div class="form-group">
            <label>Mô tả</label>
            <textarea name="description" rows="3"><?=$edit_product ? $edit_product['description'] : ''?></textarea>
        </div>
        <div class="form-group">
            <label>Ảnh sản phẩm</label>
            <?php if($edit_product && $edit_product['image']): ?>
                <p style="margin-bottom:10px;">Ảnh hiện tại: <img src="../assets/images/<?=$edit_product['image']?>" style="width:100px; height:100px; object-fit:cover; border-radius:8px;"></p>
                <p style="color:#666; font-size:14px; margin-bottom:10px;">Chọn ảnh mới để thay đổi (bỏ qua nếu không đổi)</p>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit" name="<?=$edit_product ? 'edit' : 'add'?>"><?=$edit_product ? 'CẬP NHẬT SẢN PHẨM' : 'THÊM SẢN PHẨM'?></button>
        <?php if($edit_product): ?>
            <a href="products.php" style="display:inline-block; margin-left:10px; padding:12px 20px; background:#999; color:white; border-radius:8px; text-decoration:none;">HỦY</a>
        <?php endif; ?>
    </form>

    <h2 style="margin-top:50px; color:#ff4500;">Danh sách sản phẩm</h2>

    <form method="get" action="products.php" style="margin:15px 0; display:flex; gap:8px; align-items:center;">
        <input type="text" name="q" placeholder="Tìm theo tên hoặc mô tả..." value="<?=htmlspecialchars($_GET['q'] ?? '')?>" style="padding:8px; border-radius:6px; border:1px solid #ddd; flex:1;">
        <select name="cat" style="padding:8px; border-radius:6px; border:1px solid #ddd;">
            <option value="">-- Tất cả danh mục --</option>
            <?php foreach($pdo->query("SELECT * FROM categories ORDER BY id") as $c): 
                $isSelected = isset($_GET['cat']) && intval($_GET['cat']) === $c['id'];
            ?>
                <option value="<?=$c['id']?>" <?=$isSelected ? 'selected' : ''?>><?=$c['name']?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" style="padding:9px 14px; border-radius:6px; background:#ff4500; color:#fff; border:none;">Tìm</button>
        <a href="products.php" style="display:inline-block; padding:9px 12px; background:#999; color:#fff; border-radius:6px; text-decoration:none;">Xóa</a>
    </form>

    <table style="width:100%; border-collapse:collapse; margin-top:10px;">
        <tr style="background:#ff4500;color:white;">
            <th style="padding:15px;">Ảnh</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Kho</th>
            <th>Danh mục</th>
            <th style="width:150px;">Thao tác</th>
        </tr>
        <?php
        // Build query with optional search and category filters
        $params = [];
        $sql = "SELECT p.*, c.name as cat FROM products p JOIN categories c ON p.category_id=c.id";
        $where = [];
        if (!empty($_GET['q'])) {
            $where[] = "(p.name LIKE ? OR p.description LIKE ? )";
            $q = '%' . trim($_GET['q']) . '%';
            $params[] = $q; $params[] = $q;
        }
        if (!empty($_GET['cat'])) {
            $where[] = "p.category_id = ?";
            $params[] = intval($_GET['cat']);
        }
        if (!empty($where)) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY p.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        foreach($stmt->fetchAll() as $p):
        ?>
        <tr style="border-bottom:1px solid #eee;">
            <td style="padding:15px;"><img src="../assets/images/<?=$p['image']?>" alt="" style="width:60px; height:60px; object-fit:cover; border-radius:8px;"></td>
            <td><?=$p['name']?></td>
            <td><?=number_format($p['price'])?> ₫</td>
            <td><?=$p['stock']?></td>
            <td><?=$p['cat']?></td>
            <td style="padding:15px; text-align:center;">
                <a href="products.php?edit=<?=$p['id']?>" style="display:inline-block; padding:8px 12px; background:#0066cc; color:white; border-radius:5px; text-decoration:none; margin-right:5px; font-size:14px;">✎ Sửa</a>
                <a href="products.php?delete=<?=$p['id']?>" onclick="return confirm('Bạn chắc chắn muốn xóa?')" style="display:inline-block; padding:8px 12px; background:#cc0000; color:white; border-radius:5px; text-decoration:none; font-size:14px;">🗑 Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="index.php" class="back-link">← Quay lại</a>
</div>

<?php include '../footer.php'; ?>
</body>
</html>