<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/camera-shop/includes/functions.php';

$page_title = 'Chi tiết sản phẩm';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$product = getProductBySlug($slug);

if (!$product) {
    redirect(SITE_URL . '/products.php');
}

$related_products = getRelatedProducts($product['category_id'], $product['product_id'], 4);
$reviews = getProductReviews($product['product_id']);
$specifications = json_decode($product['specifications'], true);

include 'includes/header.php';
?>

<div class="container">
    <div class="breadcrumb" style="padding: 20px 0; color: var(--text-gray);">
        <a href="<?php echo SITE_URL; ?>/">Trang chủ</a> / 
        <a href="<?php echo SITE_URL; ?>/products.php">Sản phẩm</a> / 
        <?php echo htmlspecialchars($product['product_name']); ?>
    </div>
    
    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <!-- Product Image -->
            <div>
                <div style="border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
                    <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $product['image']; ?>" 
                         alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                         style="width: 100%; display: block;"
                         onerror="this.src='<?php echo SITE_URL; ?>/assets/images/products/default.jpg'">
                </div>
            </div>
            
            <!-- Product Info -->
            <div>
                <h1 style="font-size: 28px; margin-bottom: 15px; color: var(--text-dark);">
                    <?php echo htmlspecialchars($product['product_name']); ?>
                </h1>
                
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-color);">
                    <div class="product-rating">
                        <span class="stars" style="font-size: 20px;">
                            <?php 
                            $rating = $product['rating'];
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $rating ? '★' : '☆';
                            }
                            ?>
                        </span>
                        <span><?php echo $product['rating']; ?></span>
                    </div>
                    <span style="color: var(--text-gray);">|</span>
                    <span><?php echo $product['review_count']; ?> đánh giá</span>
                    <span style="color: var(--text-gray);">|</span>
                    <span><?php echo $product['sold_count']; ?> đã bán</span>
                </div>
                
                <div style="background: var(--light-bg); padding: 20px; border-radius: 8px; margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <span class="price-current" style="font-size: 32px;">
                            <?php echo formatPrice($product['price']); ?>
                        </span>
                        <?php if ($product['original_price']): ?>
                            <span class="price-original" style="font-size: 20px;">
                                <?php echo formatPrice($product['original_price']); ?>
                            </span>
                            <?php $discount = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100); ?>
                            <span style="background: var(--accent-color); color: white; padding: 5px 12px; border-radius: 4px; font-weight: 600;">
                                -<?php echo $discount; ?>%
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <strong>Thương hiệu:</strong> <?php echo htmlspecialchars($product['brand']); ?>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <strong>Tình trạng:</strong> 
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <span style="color: var(--success);">Còn hàng (<?php echo $product['stock_quantity']; ?> sản phẩm)</span>
                    <?php else: ?>
                        <span style="color: var(--error);">Hết hàng</span>
                    <?php endif; ?>
                </div>
                
                <?php if ($product['stock_quantity'] > 0): ?>
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 600;">Số lượng:</label>
                        <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" 
                               style="width: 100px; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px;">
                    </div>
                    
                    <div style="display: flex; gap: 15px;">
                        <?php if (isLoggedIn()): ?>
                            <button class="btn btn-success" id="add-to-cart" style="flex: 1; padding: 15px; font-size: 16px;">
                                🛒 Thêm vào giỏ hàng
                            </button>
                            <button class="btn btn-primary" id="buy-now" style="flex: 1; padding: 15px; font-size: 16px;">
                                Mua ngay
                            </button>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-success" style="flex: 1; text-align: center; padding: 15px; font-size: 16px;">
                                Đăng nhập để mua
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">Sản phẩm tạm hết hàng</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Product Description & Specifications -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
        <div>
            <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px;">
                <h2 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                    Mô tả sản phẩm
                </h2>
                <div style="line-height: 1.8; color: var(--text-dark);">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>
            </div>
            
            <!-- Reviews -->
            <div style="background: white; padding: 30px; border-radius: 8px;">
                <h2 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                    Đánh giá sản phẩm (<?php echo count($reviews); ?>)
                </h2>
                
                <?php if (empty($reviews)): ?>
                    <p style="text-align: center; color: var(--text-gray); padding: 40px 0;">
                        Chưa có đánh giá nào
                    </p>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div style="padding: 20px 0; border-bottom: 1px solid var(--border-color);">
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                                <img src="<?php echo SITE_URL; ?>/assets/images/users/<?php echo $review['avatar']; ?>" 
                                     style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"
                                     onerror="this.src='<?php echo SITE_URL; ?>/assets/images/users/default-avatar.png'">
                                <div>
                                    <strong><?php echo htmlspecialchars($review['full_name'] ?: $review['username']); ?></strong>
                                    <div class="stars" style="color: #ffc107;">
                                        <?php for ($i = 1; $i <= 5; $i++) echo $i <= $review['rating'] ? '★' : '☆'; ?>
                                    </div>
                                </div>
                            </div>
                            <p style="color: var(--text-dark);"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                            <small style="color: var(--text-gray);"><?php echo formatDate($review['created_at']); ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div>
            <div style="background: white; padding: 25px; border-radius: 8px;">
                <h3 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                    Thông số kỹ thuật
                </h3>
                <?php if ($specifications): ?>
                    <table style="width: 100%;">
                        <?php foreach ($specifications as $key => $value): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 12px 0; font-weight: 600; text-transform: capitalize;">
                                    <?php echo str_replace('_', ' ', $key); ?>
                                </td>
                                <td style="padding: 12px 0; text-align: right;">
                                    <?php echo htmlspecialchars($value); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p style="color: var(--text-gray);">Đang cập nhật...</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <div>
        <h2 class="section-title">Sản phẩm liên quan</h2>
        <div class="product-grid">
            <?php foreach ($related_products as $rp): ?>
            <div class="product-card">
                <div class="product-image">
                    <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $rp['slug']; ?>">
                        <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $rp['image']; ?>" 
                             alt="<?php echo htmlspecialchars($rp['product_name']); ?>"
                             onerror="this.src='<?php echo SITE_URL; ?>/assets/images/products/default.jpg'">
                    </a>
                </div>
                <div class="product-info">
                    <h3 class="product-name">
                        <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $rp['slug']; ?>">
                            <?php echo htmlspecialchars($rp['product_name']); ?>
                        </a>
                    </h3>
                    <div class="product-price">
                        <span class="price-current"><?php echo formatPrice($rp['price']); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
<?php if (isLoggedIn()): ?>
document.getElementById('add-to-cart').addEventListener('click', function() {
    const quantity = document.getElementById('quantity').value;
    
    fetch('<?php echo SITE_URL; ?>/user/process-cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=<?php echo $product['product_id']; ?>&quantity=${quantity}`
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

document.getElementById('buy-now').addEventListener('click', function() {
    const quantity = document.getElementById('quantity').value;
    
    fetch('<?php echo SITE_URL; ?>/user/process-cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=<?php echo $product['product_id']; ?>&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '<?php echo SITE_URL; ?>/user/cart.php';
        } else {
            alert(data.message || 'Có lỗi xảy ra!');
        }
    });
});
<?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
