<?php
require 'config/db.php';

echo "<h2>Debug: Category ID 1</h2>";

// Kiểm tra category ID 1 là gì
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = 1");
$stmt->execute();
$cat = $stmt->fetch();

if ($cat) {
    echo "<p><strong>Category ID 1:</strong> " . $cat['name'] . "</p>";
} else {
    echo "<p style='color:red;'>Không tìm thấy category ID 1!</p>";
}

// Lấy tất cả sản phẩm trong category 1 (dù stock > 0 hay không)
echo "<h3>Tất cả sản phẩm trong Category ID 1:</h3>";
$stmt = $pdo->prepare("SELECT id, name, stock, category_id FROM products WHERE category_id = 1 ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll();

if (empty($products)) {
    echo "<p>Không có sản phẩm nào (cả stock = 0).</p>";
} else {
    echo "<table style='border-collapse:collapse; width:100%;'>";
    echo "<tr style='background:#ff4500; color:white;'><th style='padding:10px; border:1px solid #ddd;'>ID</th><th style='padding:10px; border:1px solid #ddd;'>Tên</th><th style='padding:10px; border:1px solid #ddd;'>Stock</th></tr>";
    foreach ($products as $p) {
        $rowColor = $p['stock'] > 0 ? '' : 'background:#fee;';
        echo "<tr style='$rowColor'>";
        echo "<td style='padding:10px; border:1px solid #ddd;'>" . $p['id'] . "</td>";
        echo "<td style='padding:10px; border:1px solid #ddd;'>" . $p['name'] . "</td>";
        echo "<td style='padding:10px; border:1px solid #ddd;'>" . $p['stock'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Hiển thị tất cả category
echo "<hr><h3>Tất cả danh mục:</h3>";
$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY id");
echo "<table style='border-collapse:collapse; width:100%;'>";
echo "<tr style='background:#0066cc; color:white;'><th style='padding:10px; border:1px solid #ddd;'>ID</th><th style='padding:10px; border:1px solid #ddd;'>Tên</th></tr>";
while ($row = $stmt->fetch()) {
    echo "<tr><td style='padding:10px; border:1px solid #ddd;'>" . $row['id'] . "</td><td style='padding:10px; border:1px solid #ddd;'>" . $row['name'] . "</td></tr>";
}
echo "</table>";
?>
