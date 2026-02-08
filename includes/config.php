<?php
// Configuration file
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '123456');
define('DB_NAME', 'camera_shop');

// Site configuration
define('SITE_NAME', 'Camera Shop');
define('SITE_URL', 'http://localhost/camera-shop');
define('ADMIN_EMAIL', 'admin@camerashop.com');

// Path configuration
define('UPLOAD_PATH', __DIR__ . '/../assets/images/');
define('PRODUCT_IMAGE_PATH', UPLOAD_PATH . 'products/');
define('USER_IMAGE_PATH', UPLOAD_PATH . 'users/');
define('NEWS_IMAGE_PATH', UPLOAD_PATH . 'news/');

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Kết nối database thất bại: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}

// Helper functions
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUser() {
    if (!isLoggedIn()) return null;
    
    global $conn;
    $user_id = getUserId();
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function formatPrice($price) {
    return number_format($price, 0, ',', '.') . 'đ';
}

function formatDate($date) {
    return date('d/m/Y H:i', strtotime($date));
}

function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[àáạảãâầấậẩẫăằắặẳẵ]/u', 'a', $string);
    $string = preg_replace('/[èéẹẻẽêềếệểễ]/u', 'e', $string);
    $string = preg_replace('/[ìíịỉĩ]/u', 'i', $string);
    $string = preg_replace('/[òóọỏõôồốộổỗơờớợởỡ]/u', 'o', $string);
    $string = preg_replace('/[ùúụủũưừứựửữ]/u', 'u', $string);
    $string = preg_replace('/[ỳýỵỷỹ]/u', 'y', $string);
    $string = preg_replace('/[đ]/u', 'd', $string);
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    return trim($string, '-');
}

function uploadImage($file, $target_dir) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'message' => 'Chỉ chấp nhận file ảnh JPG, PNG, GIF, WEBP'];
    }
    
    if ($file['size'] > 5000000) { // 5MB
        return ['success' => false, 'message' => 'File ảnh không được vượt quá 5MB'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $target_file = $target_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Lỗi khi upload file'];
}

function deleteImage($filename, $dir) {
    $file_path = $dir . $filename;
    if (file_exists($file_path) && $filename !== 'default-avatar.png') {
        unlink($file_path);
        return true;
    }
    return false;
}

// Alert message functions
function setAlert($message, $type = 'success') {
    $_SESSION['alert'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}

function showAlert() {
    $alert = getAlert();
    if ($alert) {
        $type_class = $alert['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo "<div class='alert {$type_class} alert-dismissible fade show' role='alert'>
                {$alert['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}
?>