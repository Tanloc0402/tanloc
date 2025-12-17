<?php
require 'config/db.php';

echo "<h2>Debug: Danh mục và sản phẩm</h2>";

// Lấy tất cả danh mục
echo "<h3>Danh mục:</h3>";
$stmt = $pdo->query("SELECT * FROM categories ORDER BY id");
$cats = $stmt->fetchAll();
foreach ($cats as $cat) {
    // Đếm sản phẩm trong danh mục này
    $countStmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM products WHERE category_id = ? AND stock > 0");
    $countStmt->execute([$cat['id']]);
    $count = $countStmt->fetch()['cnt'];
    echo "<p><strong>ID " . $cat['id'] . ": " . $cat['name'] . "</strong> - " . $count . " sản phẩm</p>";
}

// Nếu có cat query param, hiện chi tiết
if (!empty($_GET['cat'])) {
    $catId = intval($_GET['cat']);
    echo "<hr><h3>Sản phẩm trong category ID $catId:</h3>";
    $stmt = $pdo->prepare("SELECT p.id, p.name, p.stock FROM products WHERE category_id = ? AND stock > 0 ORDER BY p.id DESC");
    $stmt->execute([$catId]);
    $products = $stmt->fetchAll();
    if (empty($products)) {
        echo "<p style='color:red;'>Không có sản phẩm nào!</p>";
    } else {
        foreach ($products as $p) {
            echo "<p>- ID " . $p['id'] . ": " . $p['name'] . " (kho: " . $p['stock'] . ")</p>";
        }
    }
}
?>
