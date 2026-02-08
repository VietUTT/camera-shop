<?php
session_start();
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    if (isset($_POST['action']) && $_POST['action'] === 'upload_avatar') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
        exit;
    }
    redirect(SITE_URL . '/login.php');
}

$user_id = getUserId();
$action = $_POST['action'] ?? 'update_profile';

// Handle avatar upload
if ($action === 'upload_avatar') {
    header('Content-Type: application/json');
    
    if (!isset($_FILES['avatar'])) {
        echo json_encode(['success' => false, 'message' => 'Không có file']);
        exit;
    }
    
    $result = uploadImage($_FILES['avatar'], USER_IMAGE_PATH);
    
    if ($result['success']) {
        // Delete old avatar
        $user = getUser();
        if ($user['avatar'] !== 'default-avatar.png') {
            deleteImage($user['avatar'], USER_IMAGE_PATH);
        }
        
        // Update database
        $stmt = $conn->prepare("UPDATE users SET avatar = ? WHERE user_id = ?");
        $stmt->bind_param("si", $result['filename'], $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'filename' => $result['filename']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không thể cập nhật database']);
        }
    } else {
        echo json_encode($result);
    }
    exit;
}

// Handle change password
if ($action === 'change_password') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current user
    $user = getUser();
    
    // Verify current password
    if (!password_verify($current_password, $user['password'])) {
        setAlert('Mật khẩu hiện tại không đúng', 'error');
        redirect(SITE_URL . '/user/profile.php');
    }
    
    // Check new password
    if (strlen($new_password) < 6) {
        setAlert('Mật khẩu mới phải có ít nhất 6 ký tự', 'error');
        redirect(SITE_URL . '/user/profile.php');
    }
    
    if ($new_password !== $confirm_password) {
        setAlert('Mật khẩu xác nhận không khớp', 'error');
        redirect(SITE_URL . '/user/profile.php');
    }
    
    // Update password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $stmt->bind_param("si", $hashed_password, $user_id);
    
    if ($stmt->execute()) {
        setAlert('Đổi mật khẩu thành công', 'success');
    } else {
        setAlert('Có lỗi xảy ra', 'error');
    }
    
    redirect(SITE_URL . '/user/profile.php');
}

// Handle update profile
$full_name = sanitize($_POST['full_name']);
$email = sanitize($_POST['email']);
$phone = sanitize($_POST['phone']);
$gender = sanitize($_POST['gender']);
$birth_date = sanitize($_POST['birth_date']);
$id_card = sanitize($_POST['id_card']);
$bio = sanitize($_POST['bio']);

// Validation
if (empty($full_name) || empty($email)) {
    setAlert('Vui lòng nhập đầy đủ thông tin bắt buộc', 'error');
    redirect(SITE_URL . '/user/profile.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setAlert('Email không hợp lệ', 'error');
    redirect(SITE_URL . '/user/profile.php');
}

// Check email exists (except current user)
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
$stmt->bind_param("si", $email, $user_id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    setAlert('Email đã được sử dụng bởi tài khoản khác', 'error');
    redirect(SITE_URL . '/user/profile.php');
}

// Update profile
$stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, gender = ?, birth_date = ?, id_card = ?, bio = ? WHERE user_id = ?");
$stmt->bind_param("sssssssi", $full_name, $email, $phone, $gender, $birth_date, $id_card, $bio, $user_id);

if ($stmt->execute()) {
    setAlert('Cập nhật thông tin thành công', 'success');
} else {
    setAlert('Có lỗi xảy ra, vui lòng thử lại', 'error');
}

redirect(SITE_URL . '/user/profile.php');
?>