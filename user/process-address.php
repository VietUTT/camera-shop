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
            $full_name = sanitize($_POST['full_name']);
            $phone = sanitize($_POST['phone']);
            $province = sanitize($_POST['province']);
            $district = sanitize($_POST['district']);
            $ward = sanitize($_POST['ward']);
            $street_address = sanitize($_POST['street_address']);
            $is_default = isset($_POST['is_default']) ? 1 : 0;
            
            // If set as default, unset other defaults
            if ($is_default) {
                $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $user_id");
            }
            
            $stmt = $conn->prepare("INSERT INTO addresses (user_id, full_name, phone, province, district, ward, street_address, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssssi", $user_id, $full_name, $phone, $province, $district, $ward, $street_address, $is_default);
            
            if ($stmt->execute()) {
                setAlert('Thêm địa chỉ thành công', 'success');
                header("Location: " . SITE_URL . "/user/addresses.php");
                exit;
            }
            break;
            
        case 'edit':
            $address_id = (int)$_POST['address_id'];
            $full_name = sanitize($_POST['full_name']);
            $phone = sanitize($_POST['phone']);
            $province = sanitize($_POST['province']);
            $district = sanitize($_POST['district']);
            $ward = sanitize($_POST['ward']);
            $street_address = sanitize($_POST['street_address']);
            $is_default = isset($_POST['is_default']) ? 1 : 0;
            
            // Verify ownership
            $check = $conn->query("SELECT user_id FROM addresses WHERE address_id = $address_id")->fetch_assoc();
            if (!$check || $check['user_id'] != $user_id) {
                throw new Exception('Không có quyền');
            }
            
            // If set as default, unset other defaults
            if ($is_default) {
                $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $user_id");
            }
            
            $stmt = $conn->prepare("UPDATE addresses SET full_name = ?, phone = ?, province = ?, district = ?, ward = ?, street_address = ?, is_default = ? WHERE address_id = ?");
            $stmt->bind_param("ssssssi", $full_name, $phone, $province, $district, $ward, $street_address, $is_default, $address_id);
            
            if ($stmt->execute()) {
                setAlert('Cập nhật địa chỉ thành công', 'success');
                header("Location: " . SITE_URL . "/user/addresses.php");
                exit;
            }
            break;
            
        case 'set_default':
            $address_id = (int)$_POST['address_id'];
            
            // Verify ownership
            $check = $conn->query("SELECT user_id FROM addresses WHERE address_id = $address_id")->fetch_assoc();
            if (!$check || $check['user_id'] != $user_id) {
                throw new Exception('Không có quyền');
            }
            
            $conn->query("UPDATE addresses SET is_default = 0 WHERE user_id = $user_id");
            $conn->query("UPDATE addresses SET is_default = 1 WHERE address_id = $address_id");
            
            echo json_encode(['success' => true]);
            break;
            
        case 'delete':
            $address_id = (int)$_POST['address_id'];
            
            // Verify ownership
            $check = $conn->query("SELECT user_id, is_default FROM addresses WHERE address_id = $address_id")->fetch_assoc();
            if (!$check || $check['user_id'] != $user_id) {
                throw new Exception('Không có quyền');
            }
            
            if ($check['is_default']) {
                throw new Exception('Không thể xóa địa chỉ mặc định');
            }
            
            $conn->query("DELETE FROM addresses WHERE address_id = $address_id");
            echo json_encode(['success' => true]);
            break;
            
        default:
            throw new Exception('Action không hợp lệ');
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
