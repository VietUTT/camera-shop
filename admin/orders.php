<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/admin-check.php';

$page_title = 'Quản lý đơn hàng';

// Filters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT o.*, u.username FROM orders o 
        LEFT JOIN users u ON o.user_id = u.user_id 
        WHERE 1=1";

if ($status_filter) {
    $sql .= " AND o.status = '$status_filter'";
}

if ($search) {
    $search_term = sanitize($search);
    $sql .= " AND (o.order_code LIKE '%$search_term%' OR o.full_name LIKE '%$search_term%' OR o.phone LIKE '%$search_term%')";
}

$sql .= " ORDER BY o.created_at DESC";
$orders = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Quản lý đơn hàng</h1>
    </div>
    
    <!-- Filters -->
    <div class="admin-filters">
        <form method="GET" style="display: flex; gap: 15px; align-items: end; flex: 1;">
            <div class="filter-group">
                <label>Trạng thái</label>
                <select name="status" class="form-control">
                    <option value="">Tất cả</option>
                    <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                    <option value="confirmed" <?php echo $status_filter === 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                    <option value="preparing" <?php echo $status_filter === 'preparing' ? 'selected' : ''; ?>>Đang chuẩn bị</option>
                    <option value="shipping" <?php echo $status_filter === 'shipping' ? 'selected' : ''; ?>>Đang giao</option>
                    <option value="delivered" <?php echo $status_filter === 'delivered' ? 'selected' : ''; ?>>Đã giao</option>
                    <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Tìm kiếm</label>
                <input type="text" name="search" class="form-control" placeholder="Mã đơn, tên, SĐT..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <button type="submit" class="btn btn-primary">Lọc</button>
            <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn" style="background: var(--text-gray);">Reset</a>
        </form>
    </div>
    
    <!-- Orders Table -->
    <div class="admin-card">
        <div style="margin-bottom: 15px; color: var(--text-gray);">
            Tìm thấy <strong><?php echo count($orders); ?></strong> đơn hàng
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Sản phẩm</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-gray);">
                            Không có đơn hàng nào
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): 
                        $items = getOrderItems($order['order_id']);
                        $item_count = count($items);
                    ?>
                    <tr>
                        <td>
                            <strong style="color: var(--primary-color);">
                                <?php echo $order['order_code']; ?>
                            </strong>
                        </td>
                        <td>
                            <div><?php echo htmlspecialchars($order['full_name']); ?></div>
                            <div style="color: var(--text-gray); font-size: 13px;">
                                <?php echo htmlspecialchars($order['phone']); ?>
                            </div>
                        </td>
                        <td><?php echo $item_count; ?> sản phẩm</td>
                        <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                        <td>
                            <?php 
                            $payment_methods = [
                                'cod' => 'COD',
                                'bank_transfer' => 'Chuyển khoản',
                                'momo' => 'MoMo',
                                'vnpay' => 'VNPay'
                            ];
                            echo $payment_methods[$order['payment_method']] ?? $order['payment_method'];
                            ?>
                        </td>
                        <td>
                            <select class="status-select form-control" data-order-id="<?php echo $order['order_id']; ?>"
                                    style="padding: 6px 10px; font-size: 13px; width: auto;">
                                <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Chờ xác nhận</option>
                                <option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                                <option value="preparing" <?php echo $order['status'] === 'preparing' ? 'selected' : ''; ?>>Đang chuẩn bị</option>
                                <option value="shipping" <?php echo $order['status'] === 'shipping' ? 'selected' : ''; ?>>Đang giao</option>
                                <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Đã giao</option>
                                <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                            </select>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-view view-order" data-order-id="<?php echo $order['order_id']; ?>">
                                    Chi tiết
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Order Detail Modal -->
<div id="orderModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h2>Chi tiết đơn hàng</h2>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div id="orderDetail"></div>
    </div>
</div>

<script>
// Change order status
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = this.dataset.orderId;
        const newStatus = this.value;
        
        if (confirm('Cập nhật trạng thái đơn hàng?')) {
            fetch('<?php echo SITE_URL; ?>/admin/process-order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=update_status&order_id=${orderId}&status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Đã cập nhật trạng thái', 'success');
                } else {
                    alert(data.message || 'Có lỗi xảy ra!');
                    location.reload();
                }
            });
        } else {
            location.reload();
        }
    });
});

// View order detail
document.querySelectorAll('.view-order').forEach(btn => {
    btn.addEventListener('click', function() {
        const orderId = this.dataset.orderId;
        
        fetch(`<?php echo SITE_URL; ?>/admin/get-order-detail.php?id=${orderId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('orderDetail').innerHTML = html;
                document.getElementById('orderModal').classList.add('show');
            });
    });
});

function closeModal() {
    document.getElementById('orderModal').classList.remove('show');
}

window.onclick = function(event) {
    if (event.target.id === 'orderModal') {
        closeModal();
    }
}
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

