<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/admin-check.php';

$page_title = 'Dashboard';

// Statistics
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'delivered'")->fetch_assoc()['total'] ?? 0;
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];

$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
$shipping_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'shipping'")->fetch_assoc()['count'];

// Recent orders
$recent_orders = $conn->query("SELECT o.*, u.username FROM orders o 
                               LEFT JOIN users u ON o.user_id = u.user_id 
                               ORDER BY o.created_at DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

// Top selling products
$top_products = $conn->query("SELECT * FROM products ORDER BY sold_count DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-content">
    <h1>Dashboard</h1>
    
    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; border-radius: 8px;">
            <div style="font-size: 14px; opacity: 0.9; margin-bottom: 10px;">Tổng đơn hàng</div>
            <div style="font-size: 32px; font-weight: 700;"><?php echo number_format($total_orders); ?></div>
            <div style="font-size: 13px; opacity: 0.8; margin-top: 10px;">
                <?php echo $pending_orders; ?> đơn chờ xác nhận
            </div>
        </div>
        
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 25px; border-radius: 8px;">
            <div style="font-size: 14px; opacity: 0.9; margin-bottom: 10px;">Doanh thu</div>
            <div style="font-size: 32px; font-weight: 700;"><?php echo formatPrice($total_revenue); ?></div>
            <div style="font-size: 13px; opacity: 0.8; margin-top: 10px;">
                Đơn đã giao thành công
            </div>
        </div>
        
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 25px; border-radius: 8px;">
            <div style="font-size: 14px; opacity: 0.9; margin-bottom: 10px;">Sản phẩm</div>
            <div style="font-size: 32px; font-weight: 700;"><?php echo number_format($total_products); ?></div>
            <div style="font-size: 13px; opacity: 0.8; margin-top: 10px;">
                Đang hoạt động
            </div>
        </div>
        
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 25px; border-radius: 8px;">
            <div style="font-size: 14px; opacity: 0.9; margin-bottom: 10px;">Người dùng</div>
            <div style="font-size: 32px; font-weight: 700;"><?php echo number_format($total_users); ?></div>
            <div style="font-size: 13px; opacity: 0.8; margin-top: 10px;">
                Tài khoản đã đăng ký
            </div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Recent Orders -->
        <div class="admin-card">
            <h2 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                Đơn hàng mới nhất
            </h2>
            
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/admin/order-detail.php?id=<?php echo $order['order_id']; ?>"
                               style="color: var(--primary-color); font-weight: 600;">
                                <?php echo $order['order_code']; ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($order['username'] ?? 'N/A'); ?></td>
                        <td><?php echo formatPrice($order['total_amount']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php 
                                $statuses = [
                                    'pending' => 'Chờ xác nhận',
                                    'confirmed' => 'Đã xác nhận',
                                    'preparing' => 'Đang chuẩn bị',
                                    'shipping' => 'Đang giao',
                                    'delivered' => 'Đã giao',
                                    'cancelled' => 'Đã hủy'
                                ];
                                echo $statuses[$order['status']] ?? $order['status'];
                                ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-primary" style="margin-top: 15px;">
                Xem tất cả đơn hàng →
            </a>
        </div>
        
        <!-- Top Products -->
        <div class="admin-card">
            <h2 style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color);">
                Sản phẩm bán chạy
            </h2>
            
            <?php foreach ($top_products as $product): ?>
            <div style="display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border-color);">
                <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $product['image']; ?>"
                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;"
                     onerror="this.src='<?php echo SITE_URL; ?>/assets/images/products/default.jpg'">
                <div style="flex: 1;">
                    <div style="font-weight: 600; margin-bottom: 5px; font-size: 14px;">
                        <?php echo htmlspecialchars($product['product_name']); ?>
                    </div>
                    <div style="color: var(--accent-color); font-weight: 600;">
                        <?php echo formatPrice($product['price']); ?>
                    </div>
                    <div style="color: var(--text-gray); font-size: 13px;">
                        Đã bán: <?php echo $product['sold_count']; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-primary" style="margin-top: 15px; width: 100%;">
                Quản lý sản phẩm →
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>