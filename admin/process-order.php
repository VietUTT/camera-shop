<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Không có quyền']);
    exit;
}

$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'update_status':
            $order_id = (int)$_POST['order_id'];
            $status = sanitize($_POST['status']);
            
            $valid_statuses = ['pending', 'confirmed', 'preparing', 'shipping', 'delivered', 'cancelled'];
            if (!in_array($status, $valid_statuses)) {
                throw new Exception('Trạng thái không hợp lệ');
            }
            
            if (updateOrderStatus($order_id, $status)) {
                echo json_encode(['success' => true, 'message' => 'Đã cập nhật trạng thái']);
            } else {
                throw new Exception('Không thể cập nhật');
            }
            break;
            
        default:
            throw new Exception('Action không hợp lệ');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
