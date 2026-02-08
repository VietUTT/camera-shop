<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
    exit;
}

$user_id = getUserId();
$action = $_POST['action'] ?? '';
$order_id = (int)($_POST['order_id'] ?? 0);

// Verify order belongs to user
$order = getOrderById($order_id, $user_id);
if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Đơn hàng không tồn tại']);
    exit;
}

try {
    switch ($action) {
        case 'cancel':
            if ($order['status'] !== 'pending') {
                throw new Exception('Chỉ có thể hủy đơn hàng đang chờ xác nhận');
            }
            
            $reason = sanitize($_POST['reason'] ?? 'Người dùng hủy');
            
            if (cancelOrder($order_id, $user_id, $reason)) {
                echo json_encode(['success' => true, 'message' => 'Đã hủy đơn hàng']);
            } else {
                throw new Exception('Không thể hủy đơn hàng');
            }
            break;
            
        case 'confirm_received':
            if ($order['status'] !== 'shipping') {
                throw new Exception('Đơn hàng chưa ở trạng thái đang giao');
            }
            
            if (updateOrderStatus($order_id, 'delivered')) {
                echo json_encode(['success' => true, 'message' => 'Đã xác nhận nhận hàng']);
            } else {
                throw new Exception('Không thể cập nhật trạng thái');
            }
            break;
            
        case 'delete':
            if (!in_array($order['status'], ['delivered', 'cancelled'])) {
                throw new Exception('Chỉ có thể xóa đơn hàng đã hoàn thành hoặc đã hủy');
            }
            
            $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ? AND user_id = ?");
            $stmt->bind_param("ii", $order_id, $user_id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Đã xóa đơn hàng']);
            } else {
                throw new Exception('Không thể xóa đơn hàng');
            }
            break;
            
        default:
            throw new Exception('Action không hợp lệ');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>