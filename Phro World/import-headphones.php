<?php
require 'config/db.php';

echo "<h2>Import headphone images -> products</h2>";

$dir = __DIR__ . '/assets/images';
$files = array_diff(scandir($dir), array('.', '..'));

// keywords to consider headphone images
$keywords = ['tai', 'tai-nghe', 'headphone', 'earbud', 'earbuds', 'earpod', 'apple', 'jbl', 'sony', 'samsung', 'xiaomi', 'kz', 'tune', 'mdr', 'eo', 'wh', 'bluetooth'];

// nice name mappings for known filenames
$mappings = [
    'AppleEarPods' => 'Apple EarPods',
    'AppleEarPods.jpg' => 'Apple EarPods',
    'JBLTune310C' => 'JBL Tune 310C',
    'KZEDXPro' => 'KZ EDX Pro',
    'SamsungEO_IC100' => 'Samsung EO-IC100',
    'SonyMDR-EX155AP' => 'Sony MDR-EX155AP',
    'tai-nghe-chup-tai-sony-wh-ch520-_2_' => 'Sony WH-CH520',
    'ap2pro' => 'Airdots Pro (AP2 Pro)'
];

// find or create category 'Tai nghe'
$stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ? LIMIT 1");
$stmt->execute(['Tai nghe']);
$cat = $stmt->fetch();
if (!$cat) {
    $pdo->prepare("INSERT INTO categories (name, created_at) VALUES (?, NOW())")->execute(['Tai nghe']);
    $cat_id = $pdo->lastInsertId();
    echo "<p>✓ Đã tạo danh mục 'Tai nghe' (id={$cat_id})</p>";
} else {
    $cat_id = $cat['id'];
    echo "<p>✓ Danh mục 'Tai nghe' tồn tại (id={$cat_id})</p>";
}

$added = 0;
$skipped = 0;
$details = [];

foreach ($files as $f) {
    $path = $dir . DIRECTORY_SEPARATOR . $f;
    if (!is_file($path)) continue;

    $lower = strtolower($f);
    $isHeadphone = false;
    foreach ($keywords as $kw) {
        if (strpos($lower, $kw) !== false) { $isHeadphone = true; break; }
    }
    if (!$isHeadphone) continue;

    // derive product name
    $basename = pathinfo($f, PATHINFO_FILENAME);
    $displayName = $mappings[$basename] ?? $mappings[$f] ?? str_replace(['-', '_'], ' ', $basename);
    $displayName = trim(preg_replace('/\s+/', ' ', $displayName));

    // Check if product with same image or same name exists
    $stmt = $pdo->prepare("SELECT id FROM products WHERE image = ? OR name = ? LIMIT 1");
    $stmt->execute([$f, $displayName]);
    $exists = $stmt->fetch();
    if ($exists) {
        $skipped++;
        $details[] = "SKIP: $f (exists product id={$exists['id']})";
        continue;
    }

    // create slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $displayName), '-'));

    // default price & stock heuristics
    $price = 0;
    if (preg_match('/jbl|sony|samsung|kz|xiaomi|ap2pro|airpods/i', $displayName)) {
        $price = 699000; // mid-range
    } else if (preg_match('/earpod|apple/i', $displayName)) {
        $price = 399000;
    } else {
        $price = 499000;
    }
    $stock = 50;
    $description = "Tai nghe {$displayName} - Sản phẩm chất lượng, âm thanh tốt.";

    // Insert product
    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, slug, price, image, description, stock, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
    $stmt->execute([$cat_id, $displayName, $slug, $price, $f, $description, $stock]);
    $newId = $pdo->lastInsertId();
    $added++;
    $details[] = "ADD: $f -> product id={$newId}, name={$displayName}, price={$price}";
}

echo "<p>Thêm mới: <strong>{$added}</strong> sản phẩm. Bỏ qua: <strong>{$skipped}</strong>.</p>";

echo "<pre>" . implode("\n", $details) . "</pre>";

echo "<p>Hoàn tất. Mở <a href='shop.php'>Shop</a> để kiểm tra các sản phẩm mới.</p>";

?>
