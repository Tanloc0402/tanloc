<?php
require 'config/db.php';

echo "<h2>Danh sách tất cả Category</h2>";
$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY id");
$cats = $stmt->fetchAll();

echo "<table style='border-collapse:collapse; width:100%;'>";
echo "<tr style='background:#0066cc; color:white;'><th style='padding:10px; border:1px solid #ddd;'>ID</th><th style='padding:10px; border:1px solid #ddd;'>Tên</th><th style='padding:10px; border:1px solid #ddd;'>URL Filter</th></tr>";
foreach ($cats as $cat) {
    echo "<tr>";
    echo "<td style='padding:10px; border:1px solid #ddd;'>" . $cat['id'] . "</td>";
    echo "<td style='padding:10px; border:1px solid #ddd;'>" . $cat['name'] . "</td>";
    echo "<td style='padding:10px; border:1px solid #ddd;'><a href='admin/products.php?cat=" . $cat['id'] . "'>?cat=" . $cat['id'] . "</a></td>";
    echo "</tr>";
}
echo "</table>";
?>
