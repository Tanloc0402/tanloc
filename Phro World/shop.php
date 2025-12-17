<?php session_start(); require 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phro World - Sản Phẩm</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>


    <div class="header">
        <div style="display:flex; align-items:center; justify-content:space-between; max-width:1200px; margin:0 auto; padding:0 20px;">
            <div style="display:flex; align-items:center; gap:18px;">
                <a href="shop.php"><h1>PHRO WORLD</h1></a>
                <p style="margin:0; font-weight:300; color: #d6caa3;">Điện thoại & Phụ kiện chính hãng</p>
            </div>


            <form action="shop.php" method="get" style="display:flex; align-items:center; gap:8px;">
                <?php if(isset($_GET['cat'])): ?>
                    <input type="hidden" name="cat" value="<?=intval($_GET['cat'])?>">
                <?php endif; ?>
                <input type="text" name="q" placeholder="Tìm sản phẩm, ví dụ: iPhone, tai nghe..." value="<?=htmlspecialchars($_GET['q'] ?? '')?>" class="header-search">
                <button type="submit" class="header-search-btn"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>


    <a href="cart.php" class="cart-link">
        <i class="fas fa-shopping-cart"></i> Giỏ hàng 
        <span><?php echo (isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0); ?></span>
    </a>


    <div class="banner">
        <img src="assets/images/banner-sale.jpg" alt="Khuyến mãi">
    </div>


    <section class="container">
        <div style="text-align:center; margin-bottom:40px;">
            <h2 style="font-size:28px; color:#1a1a2e; margin-bottom:25px; font-weight:700; letter-spacing:1px;">DANH MỤC SẢN PHẨM</h2>
            <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                <a href="shop.php" style="padding:12px 28px; background:linear-gradient(135deg, #1a1a2e, #16213e); color:white; border-radius:30px; text-decoration:none; font-weight:bold; transition:0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border:2px solid #e8c77a;">
                    TẤT CẢ
                </a>
                <?php foreach($pdo->query("SELECT * FROM categories ORDER BY name") as $cat): ?>
                    <a href="shop.php?cat=<?=$cat['id']?>" style="padding:12px 28px; background:white; color:#1a1a2e; border-radius:30px; text-decoration:none; font-weight:bold; transition:0.3s; border:2px solid #ddd; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                        <?=$cat['name']?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <section class="container">
        <h2 class="section-title">⭐ SẢN PHẨM NỔI BẬT</h2>
        <div class="featured-carousel">
            <?php
            // Featured: pick 3 random phones first, then fill remaining slots with headphones
            $limitTotal = 6;
            $phonesLimit = 3;
            $featured = [];
            $selectedIds = [];

            // If filtered by category, keep simple latest-from-category behavior
            if (isset($_GET['cat'])) {
                $params = [intval($_GET['cat'])];
                $query = "SELECT p.* FROM products p JOIN categories c ON p.category_id = c.id WHERE p.stock > 0 AND p.category_id = ?";
                if (!empty($_GET['q'])) {
                    $q = '%' . trim($_GET['q']) . '%';
                    $query .= " AND (p.name LIKE ? OR p.description LIKE ?)";
                    $params[] = $q; $params[] = $q;
                }
                $query .= " ORDER BY p.id DESC LIMIT " . $limitTotal;
                $stmt = $pdo->prepare($query);
                $stmt->execute($params);
                $featured = $stmt->fetchAll();
            } else {
                // If there's a search query, respect it instead of default phone/headphone logic
                if (!empty($_GET['q'])) {
                    $q = '%' . trim($_GET['q']) . '%';
                    $query = "SELECT p.* FROM products p JOIN categories c ON p.category_id = c.id WHERE p.stock > 0 AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)";
                    $stmt = $pdo->prepare($query . " ORDER BY p.id DESC LIMIT " . $limitTotal);
                    $stmt->execute([$q, $q, $q]);
                    $featured = $stmt->fetchAll();
                } else {
                    // No search: do phone-first, then headphones logic
                    // Phone name keywords
                    $phoneKeys = ['iphone','samsung','xiaomi','oppo','vivo','realme','nokia','pixel','oneplus','motorola','asus','sony'];
                    $phoneWhere = [];
                    $phoneParams = [];
                    foreach ($phoneKeys as $k) { $phoneWhere[] = "LOWER(p.name) LIKE ?"; $phoneParams[] = '%' . $k . '%'; }
                    $sqlPhone = "SELECT p.* FROM products p WHERE p.stock > 0 AND (" . implode(' OR ', $phoneWhere) . ") ORDER BY RAND() LIMIT " . $phonesLimit;
                    $stmt = $pdo->prepare($sqlPhone);
                    $stmt->execute($phoneParams);
                    while ($r = $stmt->fetch()) { $featured[] = $r; $selectedIds[] = $r['id']; }

                    // How many more we need
                    $need = $limitTotal - count($featured);

                    // Try to get headphones next
                    if ($need > 0) {
                        // Try to find a category named like 'tai nghe'
                        $catStmt = $pdo->prepare("SELECT id FROM categories WHERE LOWER(name) LIKE ? LIMIT 1");
                        $catStmt->execute(['%tai nghe%']);
                        $catRow = $catStmt->fetch();

                        if ($catRow) {
                            $sqlHead = "SELECT p.* FROM products p WHERE p.stock > 0 AND p.category_id = ?";
                            $params = [$catRow['id']];
                            if (!empty($selectedIds)) {
                                $sqlHead .= " AND p.id NOT IN (" . rtrim(str_repeat('?,', count($selectedIds)), ',') . ")";
                                $params = array_merge($params, $selectedIds);
                            }
                            $sqlHead .= " ORDER BY RAND() LIMIT " . $need;
                            $stmt = $pdo->prepare($sqlHead);
                            $stmt->execute($params);
                            while ($r = $stmt->fetch()) { $featured[] = $r; $selectedIds[] = $r['id']; }
                        } else {
                            // Fallback: look for headphone/ear keywords in product name
                            $headKeys = ['tai nghe','earbud','earphone','earpod','headphone','jbl','sennheiser','bose','beats','in-ear'];
                            $headWhere = [];
                            $headParams = [];
                            foreach ($headKeys as $k) { $headWhere[] = "LOWER(p.name) LIKE ?"; $headParams[] = '%' . $k . '%'; }
                            $sqlHead = "SELECT p.* FROM products p WHERE p.stock > 0 AND (" . implode(' OR ', $headWhere) . ")";
                            if (!empty($selectedIds)) {
                                $sqlHead .= " AND p.id NOT IN (" . rtrim(str_repeat('?,', count($selectedIds)), ',') . ")";
                                $headParams = array_merge($headParams, $selectedIds);
                            }
                            $sqlHead .= " ORDER BY RAND() LIMIT " . $need;
                            $stmt = $pdo->prepare($sqlHead);
                            $stmt->execute($headParams);
                            while ($r = $stmt->fetch()) { $featured[] = $r; $selectedIds[] = $r['id']; }
                        }

                        // If still not enough, fill with random remaining products
                        $stillNeed = $limitTotal - count($featured);
                        if ($stillNeed > 0) {
                            $sqlMore = "SELECT p.* FROM products p WHERE p.stock > 0";
                            if (!empty($selectedIds)) {
                                $sqlMore .= " AND p.id NOT IN (" . rtrim(str_repeat('?,', count($selectedIds)), ',') . ")";
                            }
                            $sqlMore .= " ORDER BY RAND() LIMIT " . $stillNeed;
                            $stmt = $pdo->prepare($sqlMore);
                            $stmt->execute($selectedIds);
                            while ($r = $stmt->fetch()) { $featured[] = $r; }
                        }
                    }
                }
            }

            // Render featured items (phones first as selected)
            if (!empty($featured)) {
                foreach ($featured as $p) {
                    ?>
                    <div class="product-card">
                        <a href="detail.php?id=<?=$p['id']?>" style="text-decoration:none; color:inherit;">
                            <img src="assets/images/<?=$p['image'] ?: 'placeholder.jpg'?>" alt="<?=$p['name']?>">
                            <div class="product-info">
                                <h3><?=$p['name']?></h3>
                                <div class="price"><?=number_format($p['price'])?> ₫</div>
                            </div>
                        </a>
                        <a href="add-to-cart.php?id=<?=$p['id']?>" class="add-cart">🛒 Thêm vào giỏ</a>
                    </div>
                    <?php
                }
            } else {
                for ($i = 0; $i < $limitTotal; $i++) {
                    ?>
                    <div class="product-card">
                        <a href="#" style="text-decoration:none; color:inherit;">
                            <img src="assets/images/placeholder.jpg" alt="Coming soon">
                            <div class="product-info">
                                <h3>Sản phẩm sắp có</h3>
                                <div class="price">Liên hệ</div>
                            </div>
                        </a>
                        <a href="shop.php" class="add-cart">✦ Xem thêm</a>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </section>


    <section class="container">
        <h2 class="section-title">📱 TẤT CẢ SẢN PHẨM</h2>
        <div class="products-grid">
            <?php

            $params = [];
            $query = "SELECT p.* FROM products p JOIN categories c ON p.category_id = c.id WHERE p.stock > 0";
            if (isset($_GET['cat'])) {
                $query .= " AND p.category_id = ?";
                $params[] = intval($_GET['cat']);
            }
            if (!empty($_GET['q'])) {
                $q = '%' . trim($_GET['q']) . '%';
                $query .= " AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)";
                $params[] = $q;
                $params[] = $q;
                $params[] = $q;
            }
            $query .= " ORDER BY p.id DESC";
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $count = 0;
            while($p = $stmt->fetch()):
                $count++;
            ?>
            <div class="product-card">
                <a href="detail.php?id=<?=$p['id']?>" style="text-decoration:none; color:inherit;">
                    <img src="assets/images/<?=$p['image'] ?: 'placeholder.jpg'?>" alt="<?=$p['name']?>">
                    <div class="product-info">
                        <h3><?=$p['name']?></h3>
                        <div class="price"><?=number_format($p['price'])?> ₫</div>
                    </div>
                </a>
                <a href="add-to-cart.php?id=<?=$p['id']?>" class="add-cart">🛒 Thêm vào giỏ</a>
            </div>
            <?php endwhile;
            if($count == 0) echo "<p style='grid-column:1/-1; text-align:center; color:#999; padding:40px; font-size:18px;'>Không có sản phẩm nào trong danh mục này</p>";
            ?>
        </div>
    </section>


    <?php  include 'footer.php'; ?>

</body>
</html>