<?php
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Tin tức';
$current_page = 'news';

$cart_count = 0;
$unread_messages = 0;

if (isLoggedIn()) {
    $cart_count = getCartCount(getUserId());
    $unread_messages = getUnreadMessageCount(getUserId(), 'admin');
}

// include 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Camera Shop - Hệ Thống Camera An Ninh</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/main.css">
    <?php if (isset($extra_css)): ?>
        <?php foreach ($extra_css as $css): ?>
            <link rel="stylesheet" href="<?php echo SITE_URL . $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <header class="header">
        <div class="header-top">
            <div class="container">
                <div class="header-top-content">
                    <div class="header-contact">
                        <span><i class="icon-phone"></i> Hotline: 1900-xxxx</span>
                        <span><i class="icon-email"></i> contact@camerashop.com</span>
                    </div>
                    <div class="header-account">
                        <?php if (isLoggedIn()): ?>
                            <?php $user = getUser(); ?>
                            <div class="user-menu">
                                <span class="user-name">
                                    <img src="<?php echo SITE_URL; ?>/assets/images/users/<?php echo $user['avatar']; ?>" alt="Avatar" class="user-avatar-small">
                                    <?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?>
                                </span>
                                <div class="user-dropdown">
                                    <a href="<?php echo SITE_URL; ?>/user/profile.php">Tài khoản</a>
                                    <a href="<?php echo SITE_URL; ?>/user/orders.php">Đơn mua</a>
                                    <?php if (isAdmin()): ?>
                                        <a href="<?php echo SITE_URL; ?>/admin/">Quản trị</a>
                                    <?php endif; ?>
                                    <a href="<?php echo SITE_URL; ?>/logout.php">Đăng xuất</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/login.php">Đăng nhập</a>
                            <a href="<?php echo SITE_URL; ?>/register.php">Đăng ký</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="container">
                <div class="header-main-content">
                    <div class="logo">
                        <a href="<?php echo SITE_URL; ?>/">
                            <h1>Camera<span>Shop</span></h1>
                        </a>
                    </div>
                    
                    <div class="search-box">
                        <form action="<?php echo SITE_URL; ?>/products.php" method="GET">
                            <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <button type="submit"><i class="icon-search"></i></button>
                        </form>
                    </div>
                    
                    <div class="header-icons">
                        <?php if (isLoggedIn()): ?>
                            <a href="<?php echo SITE_URL; ?>/user/messages.php" class="icon-link">
                                <i class="icon-message"></i>
                                <?php if ($unread_messages > 0): ?>
                                    <span class="badge"><?php echo $unread_messages; ?></span>
                                <?php endif; ?>
                            </a>
                            <a href="<?php echo SITE_URL; ?>/user/cart.php" class="icon-link">
                                <i class="icon-cart"></i>
                                <?php if ($cart_count > 0): ?>
                                    <span class="badge"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/login.php" class="icon-link">
                                <i class="icon-cart"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <nav class="main-nav">
            <div class="container">
                <ul class="nav-menu">
                    <li class="<?php echo $current_page == 'index' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/">Trang chủ</a>
                    </li>
                    <li class="<?php echo $current_page == 'products' || $current_page == 'product-detail' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/products.php">Sản phẩm</a>
                        <!-- <ul class="dropdown">
                            ?php
                            $categories = getCategories();
                            foreach ($categories as $cat):
                            ?>
                                <li><a href="?php echo SITE_URL; ?>/products.php?category=?php echo $cat['category_id']; ?>">?php echo htmlspecialchars($cat['category_name']); ?></a></li>
                            ?php endforeach; ?>
                        </ul> -->
                    </li>
                    <li class="<?php echo $current_page == 'promotions' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/promotions.php">Khuyến mãi</a>
                    </li>
                    <li class="<?php echo $current_page == 'news' || $current_page == 'news-detail' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/news.php">Tin tức</a>
                    </li>
                    <li class="<?php echo $current_page == 'contact' ? 'active' : ''; ?>">
                        <a href="<?php echo SITE_URL; ?>/contact.php">Liên hệ</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    
    <main class="main-content">