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

try {
    switch ($action) {
        case 'add':
            $product_id = (int)$_POST['product_id'];
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            // Check product exists and in stock
            $product = getProductById($product_id);
            if (!$product) {
                throw new Exception('Sản phẩm không tồn tại');
            }
            if ($product['stock_quantity'] < $quantity) {
                throw new Exception('Không đủ hàng trong kho');
            }
            
            if (addToCart($user_id, $product_id, $quantity)) {
                echo json_encode(['success' => true, 'message' => 'Đã thêm vào giỏ hàng']);
            } else {
                throw new Exception('Không thể thêm vào giỏ hàng');
            }
            break;
            
        case 'update':
            $cart_id = (int)$_POST['cart_id'];
            $quantity = (int)$_POST['quantity'];
            
            if ($quantity < 1) {
                throw new Exception('Số lượng không hợp lệ');
            }
            
            // Check cart item belongs to user
            $stmt = $conn->prepare("SELECT c.*, p.stock_quantity FROM cart c 
                                    JOIN products p ON c.product_id = p.product_id 
                                    WHERE c.cart_id = ? AND c.user_id = ?");
            $stmt->bind_param("ii", $cart_id, $user_id);
            $stmt->execute();
            $cart_item = $stmt->get_result()->fetch_assoc();
            
            if (!$cart_item) {
                throw new Exception('Không tìm thấy sản phẩm trong giỏ hàng');
            }
            
            if ($quantity > $cart_item['stock_quantity']) {
                throw new Exception('Số lượng vượt quá tồn kho');
            }
            
            if (updateCartQuantity($cart_id, $quantity)) {
                echo json_encode(['success' => true]);
            } else {
                throw new Exception('Không thể cập nhật số lượng');
            }
            break;
            
        case 'select':
            $cart_id = (int)$_POST['cart_id'];
            $selected = (int)$_POST['selected'];
            
            // Verify ownership
            $stmt = $conn->prepare("SELECT user_id FROM cart WHERE cart_id = ?");
            $stmt->bind_param("i", $cart_id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            
            if (!$result || $result['user_id'] != $user_id) {
                throw new Exception('Không có quyền');
            }
            
            if (updateCartSelection($cart_id, $selected)) {
                echo json_encode(['success' => true]);
            } else {
                throw new Exception('Không thể cập nhật');
            }
            break;
            
        case 'remove':
            $cart_id = (int)$_POST['cart_id'];
            
            // Verify ownership
            $stmt = $conn->prepare("SELECT user_id FROM cart WHERE cart_id = ?");
            $stmt->bind_param("i", $cart_id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            
            if (!$result || $result['user_id'] != $user_id) {
                throw new Exception('Không có quyền');
            }
            
            if (removeFromCart($cart_id)) {
                echo json_encode(['success' => true]);
            } else {
                throw new Exception('Không thể xóa');
            }
            break;
            
        default:
            throw new Exception('Action không hợp lệ');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>