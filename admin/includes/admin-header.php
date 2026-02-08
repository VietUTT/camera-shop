<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin - Camera Shop</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/admin/css/admin-style.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <h2>Camera<span>Admin</span></h2>
            </div>
            
            <nav class="admin-nav">
                <a href="<?php echo SITE_URL; ?>/admin/" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">
                    <span>📊</span> Dashboard
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : ''; ?>">
                    <span>📦</span> Đơn hàng
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : ''; ?>">
                    <span>📷</span> Sản phẩm
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : ''; ?>">
                    <span>📁</span> Danh mục
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/users.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : ''; ?>">
                    <span>👥</span> Người dùng
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/reviews.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'reviews.php' ? 'active' : ''; ?>">
                    <span>⭐</span> Đánh giá
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/messages.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : ''; ?>">
                    <span>💬</span> Tin nhắn
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/stats.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) === 'stats.php' ? 'active' : ''; ?>">
                    <span>📈</span> Thống kê
                </a>
                
                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                    <a href="<?php echo SITE_URL; ?>/" class="nav-item">
                        <span>🏠</span> Về trang chủ
                    </a>
                    <a href="<?php echo SITE_URL; ?>/logout.php" class="nav-item">
                        <span>🚪</span> Đăng xuất
                    </a>
                </div>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <h1><?php echo $page_title ?? 'Admin Panel'; ?></h1>
                <div class="admin-user">
                    <?php $user = getUser(); ?>
                    <span>Xin chào, <strong><?php echo htmlspecialchars($user['username']); ?></strong></span>
                </div>
            </header>
            
            <div class="admin-alerts">
                <?php showAlert(); ?>
            </div>