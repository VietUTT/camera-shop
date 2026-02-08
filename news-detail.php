<?php
session_start();
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$news = getNewsBySlug($slug);

if (!$news) {
    header("Location: " . SITE_URL . "/news.php");
    exit;
}

$page_title = $news['title'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="breadcrumb" style="padding: 20px 0; color: var(--text-gray);">
        <a href="<?php echo SITE_URL; ?>/">Trang chủ</a> / 
        <a href="<?php echo SITE_URL; ?>/news.php">Tin tức</a> / 
        <?php echo htmlspecialchars($news['title']); ?>
    </div>
    
    <article style="background: white; padding: 40px; border-radius: 8px; max-width: 900px; margin: 0 auto;">
        <h1 style="font-size: 32px; margin-bottom: 20px; color: var(--text-dark);">
            <?php echo htmlspecialchars($news['title']); ?>
        </h1>
        
        <div style="display: flex; gap: 20px; padding: 15px 0; margin-bottom: 30px; border-bottom: 2px solid var(--border-color); color: var(--text-gray);">
            <span>📅 <?php echo date('d/m/Y', strtotime($news['created_at'])); ?></span>
            <span>👁️ <?php echo number_format($news['views']); ?> lượt xem</span>
        </div>
        
        <?php if ($news['image']): ?>
        <div style="margin-bottom: 30px;">
            <img src="<?php echo SITE_URL; ?>/assets/images/news/<?php echo $news['image']; ?>" 
                 alt="<?php echo htmlspecialchars($news['title']); ?>"
                 style="width: 100%; border-radius: 8px;"
                 onerror="this.src='<?php echo SITE_URL; ?>/assets/images/news/default.jpg'">
        </div>
        <?php endif; ?>
        
        <div class="news-content" style="line-height: 1.8; font-size: 16px;">
            <?php echo $news['content']; ?>
        </div>
    </article>
    
    <div style="text-align: center; margin: 40px 0;">
        <a href="<?php echo SITE_URL; ?>/news.php" class="btn btn-primary">
            ← Quay lại danh sách tin tức
        </a>
    </div>
</div>

<style>
.news-content h3 {
    color: var(--primary-color);
    margin: 30px 0 15px;
}

.news-content p {
    margin-bottom: 15px;
}

.news-content ul, .news-content ol {
    margin: 15px 0 15px 30px;
}

.news-content li {
    margin-bottom: 8px;
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
