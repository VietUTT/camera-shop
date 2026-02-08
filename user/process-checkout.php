<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: " . SITE_URL . "/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . SITE_URL . "/user/cart.php");
    exit;
}

$user_id = getUserId();

// Get selected cart items
$cart_items = $conn->query("SELECT c.*, p.product_name, p.price, p.image, p.stock_quantity 
                             FROM cart c 
                             JOIN products p ON c.product_id = p.product_id 
                             WHERE c.user_id = $user_id AND c.selected = 1")->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    setAlert('Không có sản phẩm nào được chọn', 'error');
    header("Location: " . SITE_URL . "/user/cart.php");
    exit;
}

// Get address data
$address_id = $_POST['address_id'] ?? '';
$full_address = '';
$full_name = '';
$phone = '';
$email = getUser()['email'];

if ($address_id === 'new' || empty($address_id)) {
    // New address
    $full_name = sanitize($_POST['new_fullname']);
    $phone = sanitize($_POST['new_phone']);
    $province = sanitize($_POST['new_province']);
    $district = sanitize($_POST['new_district']);
    $ward = sanitize($_POST['new_ward']);
    $street = sanitize($_POST['new_street']);
    
    $full_address = "$street, $ward, $district, $province";
    
    // Save new address
    $stmt = $conn->prepare("INSERT INTO addresses (user_id, full_name, phone, province, district, ward, street_address, is_default) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, 0)");
    $stmt->bind_param("issssss", $user_id, $full_name, $phone, $province, $district, $ward, $street);
    $stmt->execute();
} else {
    // Existing address
    $stmt = $conn->prepare("SELECT * FROM addresses WHERE address_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $address_id, $user_id);
    $stmt->execute();
    $address = $stmt->get_result()->fetch_assoc();
    
    if (!$address) {
        setAlert('Địa chỉ không hợp lệ', 'error');
        header("Location: " . SITE_URL . "/user/checkout.php");
        exit;
    }
    
    $full_name = $address['full_name'];
    $phone = $address['phone'];
    $full_address = $address['street_address'] . ', ' . $address['ward'] . ', ' . $address['district'] . ', ' . $address['province'];
}

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping_fee = 30000;
$discount = 0;
$total_amount = $subtotal + $shipping_fee - $discount;

// Payment method
$payment_method = sanitize($_POST['payment_method']);
$note = sanitize($_POST['note'] ?? '');

// Create order
$order_data = [
    'full_name' => $full_name,
    'phone' => $phone,
    'email' => $email,
    'address' => $full_address,
    'payment_method' => $payment_method,
    'shipping_fee' => $shipping_fee,
    'discount' => $discount,
    'total_amount' => $total_amount,
    'note' => $note
];

$result = createOrder($user_id, $order_data, $cart_items);

if ($result['success']) {
    setAlert('Đặt hàng thành công! Mã đơn hàng: ' . $result['order_code'], 'success');
    header("Location: " . SITE_URL . "/user/orders.php?status=pending");
} else {
    setAlert('Đặt hàng thất bại: ' . $result['message'], 'error');
    header("Location: " . SITE_URL . "/user/checkout.php");
}
exit;
?>