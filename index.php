<?php
session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Trang chủ';

// Get featured products
$featured_products = getProducts(['featured' => true, 'limit' => 8]);
$categories = getCategories();
$latest_news = getNews(3);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <!-- Banner -->
    <div class="banner">
        <div class="banner-content">
            <div class="banner-text">
                <h2>Hệ Thống Camera An Ninh Chất Lượng Cao</h2>
                <p>Bảo vệ ngôi nhà - Bảo vệ tài sản - An tâm mọi lúc mọi nơi</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn">Khám phá ngay</a>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <section class="categories">
        <h2 class="section-title">Danh Mục Sản Phẩm</h2>
        <div class="category-grid">
            <?php foreach ($categories as $category): ?>
            <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $category['category_id']; ?>" class="category-card">
                <i class="icon-camera"></i>
                <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                <p><?php echo htmlspecialchars($category['description']); ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <h2 class="section-title">Sản Phẩm Nổi Bật</h2>
        <div class="product-grid">
            <?php foreach ($featured_products as $product): ?>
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
    </section>

    <!-- Commitments -->
    <section class="commitments" style="margin: 50px 0;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: var(--shadow);">
                <div style="font-size: 48px; color: var(--secondary-color); margin-bottom: 15px;">🏆</div>
                <h3 style="margin-bottom: 10px;">Sản Phẩm Chính Hãng</h3>
                <p style="color: var(--text-gray);">100% camera chính hãng, có tem chống hàng giả</p>
            </div>
            <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: var(--shadow);">
                <div style="font-size: 48px; color: var(--secondary-color); margin-bottom: 15px;">🛡️</div>
                <h3 style="margin-bottom: 10px;">Bảo Hành Dài Hạn</h3>
                <p style="color: var(--text-gray);">Bảo hành 24-36 tháng, đổi mới trong 7 ngày</p>
            </div>
            <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: var(--shadow);">
                <div style="font-size: 48px; color: var(--secondary-color); margin-bottom: 15px;">🚚</div>
                <h3 style="margin-bottom: 10px;">Giao Hàng Nhanh</h3>
                <p style="color: var(--text-gray);">Giao hàng toàn quốc, nội thành trong 2h</p>
            </div>
            <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: var(--shadow);">
                <div style="font-size: 48px; color: var(--secondary-color); margin-bottom: 15px;">🔧</div>
                <h3 style="margin-bottom: 10px;">Lắp Đặt Tận Nơi</h3>
                <p style="color: var(--text-gray);">Đội ngũ kỹ thuật chuyên nghiệp, tư vấn nhiệt tình</p>
            </div>
        </div>
    </section>

    <!-- Latest News -->
    <?php if (!empty($latest_news)): ?>
    <section class="latest-news">
        <h2 class="section-title">Tin Tức Mới Nhất</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">
            <?php foreach ($latest_news as $news): ?>
            <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow);">
                <div style="height: 200px; overflow: hidden;">
                    <img src="<?php echo SITE_URL; ?>/assets/images/news/<?php echo $news['image']; ?>" 
                         alt="<?php echo htmlspecialchars($news['title']); ?>"
                         style="width: 100%; height: 100%; object-fit: cover;"
                         onerror="this.src='<?php echo SITE_URL; ?>/assets/images/news/default.jpg'">
                </div>
                <div style="padding: 20px;">
                    <h3 style="margin-bottom: 10px; font-size: 18px;">
                        <a href="<?php echo SITE_URL; ?>/news-detail.php?slug=<?php echo $news['slug']; ?>" 
                           style="color: var(--text-dark);">
                            <?php echo htmlspecialchars($news['title']); ?>
                        </a>
                    </h3>
                    <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 15px;">
                        <?php echo htmlspecialchars(substr($news['excerpt'], 0, 120)) . '...'; ?>
                    </p>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: var(--text-gray);">
                        <span>👁️ <?php echo number_format($news['views']); ?> lượt xem</span>
                        <span><?php echo date('d/m/Y', strtotime($news['created_at'])); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<style>
.icon-camera:before {
    content: "📷";
    font-size: 48px;
}
</style>

<script>
// Add to cart functionality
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
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra!');
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>