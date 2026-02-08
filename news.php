<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/camera-shop/includes/functions.php';

$page_title = 'Tin tức';
$current_page = 'news';

$cart_count = 0;
$unread_messages = 0;

if (isLoggedIn()) {
    $cart_count = getCartCount(getUserId());
    $unread_messages = getUnreadMessageCount(getUserId(), 'admin');
}

require_once __DIR__ . '/includes/header.php';  // Chỉ include 1 lần thôi

$news_list = getNews();
?>

<div class="container">
    <h1 class="section-title">Tin Tức & Bài Viết</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px;">
        <?php foreach ($news_list as $news): ?>
        <article style="background: white; border-radius: 8px; overflow: hidden; box-shadow: var(--shadow); transition: transform 0.3s;">
            <div style="height: 220px; overflow: hidden;">
                <img src="<?php echo SITE_URL; ?>/assets/images/news/<?php echo $news['image']; ?>" 
                     alt="<?php echo htmlspecialchars($news['title']); ?>"
                     style="width: 100%; height: 100%; object-fit: cover;"
                     onerror="this.src='<?php echo SITE_URL; ?>/assets/images/news/default.jpg'">
            </div>
            <div style="padding: 25px;">
                <h2 style="font-size: 20px; margin-bottom: 12px;">
                    <a href="<?php echo SITE_URL; ?>/news-detail.php?slug=<?php echo $news['slug']; ?>" 
                       style="color: var(--text-dark); text-decoration: none;">
                        <?php echo htmlspecialchars($news['title']); ?>
                    </a>
                </h2>
                <p style="color: var(--text-gray); line-height: 1.6; margin-bottom: 15px;">
                    <?php echo htmlspecialchars(substr($news['excerpt'], 0, 150)) . '...'; ?>
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <span style="color: var(--text-gray); font-size: 14px;">
                        👁️ <?php echo number_format($news['views']); ?> lượt xem
                    </span>
                    <span style="color: var(--text-gray); font-size: 14px;">
                        <?php echo date('d/m/Y', strtotime($news['created_at'])); ?>
                    </span>
                </div>
                <a href="<?php echo SITE_URL; ?>/news-detail.php?slug=<?php echo $news['slug']; ?>" 
                   class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 15px;">
                    Đọc thêm
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
