<?php
session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Sản phẩm';
require_once __DIR__ . '/includes/header.php';

// Get filters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$brand = isset($_GET['brand']) ? $_GET['brand'] : '';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Build filters array
$filters = [];
if ($category_id) $filters['category_id'] = $category_id;
if ($search) $filters['search'] = $search;
if ($brand) $filters['brand'] = $brand;
if ($min_price) $filters['min_price'] = $min_price;
if ($max_price) $filters['max_price'] = $max_price;

// Sort options
switch ($sort) {
    case 'price_asc':
        $filters['order_by'] = 'p.price ASC';
        break;
    case 'price_desc':
        $filters['order_by'] = 'p.price DESC';
        break;
    case 'popular':
        $filters['order_by'] = 'p.sold_count DESC';
        break;
    default:
        $filters['order_by'] = 'p.created_at DESC';
}

$products = getProducts($filters);
$categories = getCategories();

// Get available brands
$brands_query = $conn->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL ORDER BY brand");
$brands = $brands_query->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
    <div class="breadcrumb" style="padding: 20px 0; color: var(--text-gray);">
        <a href="<?php echo SITE_URL; ?>/">Trang chủ</a> / Sản phẩm
        <?php if ($category_id): ?>
            <?php $cat = getCategoryById($category_id); ?>
            / <?php echo htmlspecialchars($cat['category_name']); ?>
        <?php endif; ?>
    </div>
    
    <div style="display: flex; gap: 30px;">
        <!-- Filters Sidebar -->
        <aside style="width: 280px; flex-shrink: 0;">
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: var(--shadow);">
                <h3 style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--primary-color);">
                    Bộ lọc
                </h3>
                
                <form method="GET" action="">
                    <!-- Category Filter -->
                    <div style="margin-bottom: 25px;">
                        <h4 style="margin-bottom: 12px; font-size: 16px;">Danh mục</h4>
                        <select name="category" class="form-control" onchange="this.form.submit()">
                            <option value="">Tất cả danh mục</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['category_id']; ?>" 
                                        <?php echo $category_id == $cat['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Brand Filter -->
                    <div style="margin-bottom: 25px;">
                        <h4 style="margin-bottom: 12px; font-size: 16px;">Thương hiệu</h4>
                        <select name="brand" class="form-control" onchange="this.form.submit()">
                            <option value="">Tất cả thương hiệu</option>
                            <?php foreach ($brands as $b): ?>
                                <option value="<?php echo $b['brand']; ?>" 
                                        <?php echo $brand === $b['brand'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($b['brand']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Price Filter -->
                    <div style="margin-bottom: 25px;">
                        <h4 style="margin-bottom: 12px; font-size: 16px;">Khoảng giá</h4>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="number" name="min_price" class="form-control" placeholder="Từ" 
                                   value="<?php echo $min_price; ?>" style="width: 100px;">
                            <span>-</span>
                            <input type="number" name="max_price" class="form-control" placeholder="Đến" 
                                   value="<?php echo $max_price; ?>" style="width: 100px;">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                            Áp dụng
                        </button>
                    </div>
                    
                    <?php if ($search): ?>
                        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <?php endif; ?>
                    
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn" 
                       style="width: 100%; text-align: center; background: var(--text-gray);">
                        Xóa bộ lọc
                    </a>
                </form>
            </div>
        </aside>
        
        <!-- Products Grid -->
        <main style="flex: 1;">
            <div style="background: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; 
                        display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong><?php echo count($products); ?></strong> sản phẩm
                </div>
                <form method="GET" action="" style="display: flex; align-items: center; gap: 10px;">
                    <label>Sắp xếp:</label>
                    <select name="sort" class="form-control" style="width: auto;" onchange="this.form.submit()">
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                        <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Bán chạy</option>
                        <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Giá tăng dần</option>
                        <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Giá giảm dần</option>
                    </select>
                    <?php if ($category_id): ?>
                        <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                    <?php endif; ?>
                    <?php if ($search): ?>
                        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <?php endif; ?>
                    <?php if ($brand): ?>
                        <input type="hidden" name="brand" value="<?php echo htmlspecialchars($brand); ?>">
                    <?php endif; ?>
                </form>
            </div>
            
            <?php if (empty($products)): ?>
                <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 8px;">
                    <div style="font-size: 64px; margin-bottom: 20px;">📦</div>
                    <h3 style="margin-bottom: 10px;">Không tìm thấy sản phẩm</h3>
                    <p style="color: var(--text-gray);">Vui lòng thử lại với bộ lọc khác</p>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>">
                                <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $product['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                     onerror="this.src='<?php echo SITE_URL; ?>/assets/images/products/default.jpg'">
                            </a>
                            <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                <?php $discount = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100); ?>
                                <span class="product-badge">-<?php echo $discount; ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">
                                <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>">
                                    <?php echo htmlspecialchars($product['product_name']); ?>
                                </a>
                            </h3>
                            <div class="product-rating">
                                <span class="stars">
                                    <?php 
                                    $rating = $product['rating'];
                                    for ($i = 1; $i <= 5; $i++) {
                                        echo $i <= $rating ? '★' : '☆';
                                    }
                                    ?>
                                </span>
                                <span class="review-count">(<?php echo $product['review_count']; ?>)</span>
                            </div>
                            <div class="product-price">
                                <span class="price-current"><?php echo formatPrice($product['price']); ?></span>
                                <?php if ($product['original_price']): ?>
                                    <span class="price-original"><?php echo formatPrice($product['original_price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div style="margin-bottom: 10px; color: var(--text-gray); font-size: 13px;">
                                Đã bán: <?php echo $product['sold_count']; ?>
                            </div>
                            <div class="product-actions">
                                <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" class="btn btn-primary">
                                    Xem chi tiết
                                </a>
                                <?php if (isLoggedIn()): ?>
                                    <button class="btn btn-success add-to-cart" data-product-id="<?php echo $product['product_id']; ?>">
                                        Thêm vào giỏ
                                    </button>
                                <?php else: ?>
                                    <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-success">
                                        Thêm vào giỏ
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<style>
.form-control {
    padding: 10px 12px;
    border: 1px solid var(--border-color);
    border-radius: 4px;
    font-size: 14px;
    width: 100%;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
}
</style>

<script>
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.dataset.productId;
        
        fetch('<?php echo SITE_URL; ?>/user/process-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=add&product_id=${productId}&quantity=1`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Đã thêm sản phẩm vào giỏ hàng!');
                location.reload();
            } else {
                alert(data.message || 'Có lỗi xảy ra!');
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>