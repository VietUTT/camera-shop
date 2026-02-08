<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/user-check.php';

$page_title = 'Đơn mua';
$user_id = getUserId();
$status_filter = $_GET['status'] ?? 'all';

// Get orders based on status
$orders = getOrders($user_id, $status_filter === 'all' ? null : $status_filter);

require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/orders.css">

<div class="container">
    <h1 class="section-title">Đơn Mua Của Tôi</h1>
    
    <?php showAlert(); ?>
    
    <!-- Status Tabs -->
    <div class="order-tabs" style="background: white; padding: 0; border-radius: 8px; margin-bottom: 20px; overflow: hidden;">
        <div style="display: flex; border-bottom: 2px solid var(--border-color);">
            <a href="?status=all" class="tab <?php echo $status_filter === 'all' ? 'active' : ''; ?>">
                Tất cả
            </a>
            <a href="?status=pending" class="tab <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">
                Chờ xác nhận
            </a>
            <a href="?status=confirmed" class="tab <?php echo $status_filter === 'confirmed' ? 'active' : ''; ?>">
                Chờ lấy hàng
            </a>
            <a href="?status=shipping" class="tab <?php echo $status_filter === 'shipping' ? 'active' : ''; ?>">
                Đang giao
            </a>
            <a href="?status=delivered" class="tab <?php echo $status_filter === 'delivered' ? 'active' : ''; ?>">
                Đã giao
            </a>
            <a href="?status=cancelled" class="tab <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>">
                Đã hủy
            </a>
        </div>
    </div>
    
    <!-- Orders List -->
    <?php if (empty($orders)): ?>
        <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 8px;">
            <div style="font-size: 64px; margin-bottom: 20px;">📦</div>
            <h3 style="margin-bottom: 10px;">Chưa có đơn hàng</h3>
            <p style="color: var(--text-gray); margin-bottom: 20px;">
                <?php 
                if ($status_filter === 'all') {
                    echo 'Bạn chưa có đơn hàng nào!';
                } else {
                    echo 'Không có đơn hàng nào trong trạng thái này!';
                }
                ?>
            </p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): 
            $order_items = getOrderItems($order['order_id']);
            $status_text = [
                'pending' => 'Chờ xác nhận',
                'confirmed' => 'Chờ lấy hàng',
                'preparing' => 'Đang chuẩn bị',
                'shipping' => 'Đang giao',
                'delivered' => 'Đã giao',
                'cancelled' => 'Đã hủy',
                'returned' => 'Đã trả hàng'
            ];
        ?>
        <div class="order-card" style="background: white; border-radius: 8px; margin-bottom: 20px; overflow: hidden; border: 1px solid var(--border-color);">
            <!-- Order Header -->
            <div style="padding: 20px; background: var(--light-bg); border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong>Đơn hàng: <?php echo $order['order_code']; ?></strong>
                    <span style="margin-left: 20px; color: var(--text-gray);">
                        <?php echo formatDate($order['created_at']); ?>
                    </span>
                </div>
                <div>
                    <span class="status-badge status-<?php echo $order['status']; ?>" 
                          style="padding: 6px 15px; border-radius: 20px; font-weight: 600; font-size: 14px;
                                 <?php 
                                 $colors = [
                                     'pending' => 'background: #fff3cd; color: #856404;',
                                     'confirmed' => 'background: #cfe2ff; color: #084298;',
                                     'preparing' => 'background: #cfe2ff; color: #084298;',
                                     'shipping' => 'background: #d1ecf1; color: #0c5460;',
                                     'delivered' => 'background: #d4edda; color: #155724;',
                                     'cancelled' => 'background: #f8d7da; color: #721c24;',
                                 ];
                                 echo $colors[$order['status']] ?? '';
                                 ?>">
                        <?php echo $status_text[$order['status']] ?? $order['status']; ?>
                    </span>
                </div>
            </div>
            
            <!-- Order Items -->
            <div style="padding: 20px;">
                <?php foreach ($order_items as $item): ?>
                <div style="display: grid; grid-template-columns: 80px 1fr auto; gap: 15px; padding: 15px 0; border-bottom: 1px dashed var(--border-color);">
                    <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $item['product_image']; ?>" 
                         style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;"
                         onerror="this.src='<?php echo SITE_URL; ?>/assets/images/products/default.jpg'">
                    <div>
                        <h4 style="margin-bottom: 8px; font-size: 16px;">
                            <?php echo htmlspecialchars($item['product_name']); ?>
                        </h4>
                        <div style="color: var(--text-gray); font-size: 14px;">
                            x<?php echo $item['quantity']; ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-weight: 600; color: var(--accent-color);">
                            <?php echo formatPrice($item['price']); ?>
                        </div>
                        <div style="color: var(--text-gray); font-size: 14px; margin-top: 5px;">
                            Thành tiền: <?php echo formatPrice($item['subtotal']); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Order Total -->
                <div style="padding-top: 15px; text-align: right;">
                    <div style="margin-bottom: 8px;">
                        <span style="color: var(--text-gray);">Tổng số tiền:</span>
                        <strong style="font-size: 20px; color: var(--accent-color); margin-left: 15px;">
                            <?php echo formatPrice($order['total_amount']); ?>
                        </strong>
                    </div>
                    <div style="color: var(--text-gray); font-size: 14px;">
                        Phương thức: <?php 
                        $payment_methods = [
                            'cod' => 'Thanh toán khi nhận hàng',
                            'bank_transfer' => 'Chuyển khoản',
                            'momo' => 'Ví MoMo',
                            'vnpay' => 'VNPay'
                        ];
                        echo $payment_methods[$order['payment_method']] ?? $order['payment_method'];
                        ?>
                    </div>
                </div>
            </div>
            
            <!-- Order Actions -->
            <div style="padding: 15px 20px; background: var(--light-bg); display: flex; justify-content: flex-end; gap: 10px;">
                <a href="<?php echo SITE_URL; ?>/user/order-detail.php?id=<?php echo $order['order_id']; ?>" 
                   class="btn" style="background: var(--text-gray);">
                    Xem chi tiết
                </a>
                
                <?php if ($order['status'] === 'pending'): ?>
                    <button class="btn btn-danger cancel-order" data-order-id="<?php echo $order['order_id']; ?>">
                        Hủy đơn
                    </button>
                <?php endif; ?>
                
                <?php if ($order['status'] === 'shipping'): ?>
                    <button class="btn btn-success confirm-received" data-order-id="<?php echo $order['order_id']; ?>">
                        Đã nhận hàng
                    </button>
                <?php endif; ?>
                
                <?php if ($order['status'] === 'delivered'): ?>
                    <a href="<?php echo SITE_URL; ?>/user/review.php?order_id=<?php echo $order['order_id']; ?>" 
                       class="btn btn-primary">
                        Đánh giá
                    </a>
                <?php endif; ?>
                
                <?php if (in_array($order['status'], ['delivered', 'cancelled'])): ?>
                    <button class="btn btn-danger delete-order" data-order-id="<?php echo $order['order_id']; ?>">
                        Xóa đơn
                    </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
.tab {
    flex: 1;
    padding: 15px 20px;
    text-align: center;
    color: var(--text-dark);
    text-decoration: none;
    border-bottom: 3px solid transparent;
    transition: all 0.3s;
}

.tab:hover {
    background: var(--light-bg);
}

.tab.active {
    color: var(--primary-color);
    border-bottom-color: var(--primary-color);
    font-weight: 600;
}
</style>

<script>
// Cancel order
document.querySelectorAll('.cancel-order').forEach(btn => {
    btn.addEventListener('click', function() {
        const orderId = this.dataset.orderId;
        const reason = prompt('Lý do hủy đơn:');
        
        if (reason) {
            fetch('<?php echo SITE_URL; ?>/user/process-order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=cancel&order_id=${orderId}&reason=${encodeURIComponent(reason)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Đã hủy đơn hàng thành công!');
                    location.reload();
                } else {
                    alert(data.message || 'Có lỗi xảy ra!');
                }
            });
        }
    });
});

// Confirm received
document.querySelectorAll('.confirm-received').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Xác nhận đã nhận được hàng?')) {
            const orderId = this.dataset.orderId;
            
            fetch('<?php echo SITE_URL; ?>/user/process-order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=confirm_received&order_id=${orderId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Cảm ơn bạn! Vui lòng đánh giá sản phẩm.');
                    location.reload();
                } else {
                    alert(data.message || 'Có lỗi xảy ra!');
                }
            });
        }
    });
});

// Delete order
document.querySelectorAll('.delete-order').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Bạn có chắc muốn xóa đơn hàng này?')) {
            const orderId = this.dataset.orderId;
            
            fetch('<?php echo SITE_URL; ?>/user/process-order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=delete&order_id=${orderId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Có lỗi xảy ra!');
                }
            });
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>