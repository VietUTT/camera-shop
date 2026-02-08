<?php
require_once __DIR__ . '/config.php';

// Product functions
function getProducts($filters = []) {
    global $conn;
    
    $sql = "SELECT p.*, c.category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            WHERE p.status = 'active'";
    
    $params = [];
    $types  = '';
    
    // Lọc theo category
    if (!empty($filters['category_id'])) {
        $sql .= " AND p.category_id = ?";
        $params[] = (int)$filters['category_id'];
        $types .= 'i';
    }
    
    // Lọc theo brand
    if (!empty($filters['brand'])) {
        $sql .= " AND p.brand = ?";
        $params[] = $filters['brand'];
        $types .= 's';
    }
    
    // Giá min - max
    if (!empty($filters['min_price'])) {
        $sql .= " AND p.price >= ?";
        $params[] = $filters['min_price'];
        $types .= 'd';
    }
    if (!empty($filters['max_price'])) {
        $sql .= " AND p.price <= ?";
        $params[] = $filters['max_price'];
        $types .= 'd';
    }
    
    // Tìm kiếm
    if (!empty($filters['search'])) {
        $sql .= " AND (p.product_name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)";
        $search = '%' . trim($filters['search']) . '%';
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $types .= 'sss';
    }
    
    // Sản phẩm nổi bật
    if (!empty($filters['featured'])) {
        $sql .= " AND p.featured = 1";
    }
    
    // === PHẦN SẮP XẾP - SỬA LỖI CHÍNH Ở ĐÂY ===
    $allowed_sort = [
        'newest'       => 'p.created_at',     // Mới nhất
        'price_asc'    => 'p.price',          // Giá tăng dần
        'price_desc'   => 'p.price',          // Giá giảm dần
        'name'         => 'p.product_name',   // Tên A-Z
        'popularity'   => 'p.sold_count',     // Bán chạy
        'rating'       => 'p.rating',         // Đánh giá cao
    ];

    $sort_key = $filters['sort'] ?? $filters['order_by'] ?? 'newest'; // linh hoạt key tên
    $order_column = $allowed_sort[$sort_key] ?? 'p.created_at';

    // Xác định hướng sắp xếp
    if (in_array($sort_key, ['price_asc'])) {
        $order_dir = 'ASC';
    } else {
        $order_dir = 'DESC'; // mặc định giảm dần (mới nhất, giá cao → thấp, bán chạy...)
    }
    // Nếu muốn người dùng truyền order_dir riêng (ASC/DESC)
    if (isset($filters['order_dir']) && strtoupper($filters['order_dir']) === 'ASC') {
        $order_dir = 'ASC';
    }

    $sql .= " ORDER BY {$order_column} {$order_dir}";
    
    // === LIMIT & OFFSET (phân trang) ===
    if (!empty($filters['limit'])) {
        $sql .= " LIMIT ?";
        $params[] = (int)$filters['limit'];
        $types   .= 'i';
    }
    if (!empty($filters['offset'])) {
        $sql .= " OFFSET ?";
        $params[] = (int)$filters['offset'];
        $types   .= 'i';
    }
    
    // Debug SQL (bật khi test)
    if (isset($_GET['debug'])) {
        echo "<pre>SQL: " . htmlspecialchars($sql) . "\nParams: " . print_r($params, true) . "</pre>";
        exit;
    }
    
    // Thực thi
    if ($params) {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare error: " . $conn->error . " | SQL: " . $sql);
            return []; // hoặc throw exception tùy bạn
        }
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query($sql);
        if (!$result) {
            error_log("Query error: " . $conn->error . " | SQL: " . $sql);
            return [];
        }
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getProductById($product_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT p.*, c.category_name 
                            FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.category_id 
                            WHERE p.product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getProductBySlug($slug) {
    global $conn;
    $stmt = $conn->prepare("SELECT p.*, c.category_name 
                            FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.category_id 
                            WHERE p.slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getRelatedProducts($category_id, $product_id, $limit = 4) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products 
                            WHERE category_id = ? AND product_id != ? AND status = 'active' 
                            ORDER BY RAND() LIMIT ?");
    $stmt->bind_param("iii", $category_id, $product_id, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Category functions
function getCategories($active_only = true) {
    global $conn;
    $sql = "SELECT * FROM categories";
    if ($active_only) {
        $sql .= " WHERE status = 'active'";
    }
    $sql .= " ORDER BY category_name";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

function getCategoryById($category_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Cart functions
function getCart($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT c.*, p.product_name, p.price, p.image, p.stock_quantity 
                            FROM cart c 
                            JOIN products p ON c.product_id = p.product_id 
                            WHERE c.user_id = ? 
                            ORDER BY c.created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getCartCount($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['count'];
}

function addToCart($user_id, $product_id, $quantity = 1) {
    global $conn;
    
    // Check if product exists in cart
    $stmt = $conn->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if ($result) {
        // Update quantity
        $new_quantity = $result['quantity'] + $quantity;
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
        $stmt->bind_param("ii", $new_quantity, $result['cart_id']);
        return $stmt->execute();
    } else {
        // Insert new
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $product_id, $quantity);
        return $stmt->execute();
    }
}

function updateCartQuantity($cart_id, $quantity) {
    global $conn;
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
    $stmt->bind_param("ii", $quantity, $cart_id);
    return $stmt->execute();
}

function updateCartSelection($cart_id, $selected) {
    global $conn;
    $stmt = $conn->prepare("UPDATE cart SET selected = ? WHERE cart_id = ?");
    $stmt->bind_param("ii", $selected, $cart_id);
    return $stmt->execute();
}

function removeFromCart($cart_id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ?");
    $stmt->bind_param("i", $cart_id);
    return $stmt->execute();
}

function clearCart($user_id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    return $stmt->execute();
}

// Order functions
function createOrder($user_id, $order_data, $cart_items) {
    global $conn;
    
    $conn->begin_transaction();
    
    try {
        // Generate order code
        $order_code = 'ORD' . date('Ymd') . rand(1000, 9999);
        
        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_code, full_name, phone, email, address, 
                                payment_method, shipping_fee, discount, total_amount, note, status) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("issssssddds", 
            $user_id, 
            $order_code, 
            $order_data['full_name'],
            $order_data['phone'],
            $order_data['email'],
            $order_data['address'],
            $order_data['payment_method'],
            $order_data['shipping_fee'],
            $order_data['discount'],
            $order_data['total_amount'],
            $order_data['note']
        );
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        // Insert order items and update stock
        foreach ($cart_items as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, subtotal) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iissidi", 
                $order_id, 
                $item['product_id'],
                $item['product_name'],
                $item['image'],
                $item['price'],
                $item['quantity'],
                $subtotal
            );
            $stmt->execute();
            
            // Update stock quantity
            $stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ?, sold_count = sold_count + ? WHERE product_id = ?");
            $stmt->bind_param("iii", $item['quantity'], $item['quantity'], $item['product_id']);
            $stmt->execute();
        }
        
        // Remove items from cart
        $cart_ids = array_column($cart_items, 'cart_id');
        $placeholders = str_repeat('?,', count($cart_ids) - 1) . '?';
        $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($cart_ids)), ...$cart_ids);
        $stmt->execute();
        
        $conn->commit();
        return ['success' => true, 'order_id' => $order_id, 'order_code' => $order_code];
        
    } catch (Exception $e) {
        $conn->rollback();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function getOrders($user_id, $status = null) {
    global $conn;
    
    $sql = "SELECT * FROM orders WHERE user_id = ?";
    if ($status) {
        $sql .= " AND status = ?";
    }
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($sql);
    if ($status) {
        $stmt->bind_param("is", $user_id, $status);
    } else {
        $stmt->bind_param("i", $user_id);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getOrderById($order_id, $user_id = null) {
    global $conn;
    
    $sql = "SELECT * FROM orders WHERE order_id = ?";
    if ($user_id) {
        $sql .= " AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $order_id, $user_id);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
    }
    
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getOrderItems($order_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function updateOrderStatus($order_id, $status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $status, $order_id);
    return $stmt->execute();
}

function cancelOrder($order_id, $user_id, $reason) {
    global $conn;
    
    $conn->begin_transaction();
    
    try {
        // Get order items
        $items = getOrderItems($order_id);
        
        // Restore stock
        foreach ($items as $item) {
            $stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity + ?, sold_count = sold_count - ? WHERE product_id = ?");
            $stmt->bind_param("iii", $item['quantity'], $item['quantity'], $item['product_id']);
            $stmt->execute();
        }
        
        // Update order status
        $stmt = $conn->prepare("UPDATE orders SET status = 'cancelled', cancelled_reason = ? WHERE order_id = ? AND user_id = ?");
        $stmt->bind_param("sii", $reason, $order_id, $user_id);
        $stmt->execute();
        
        $conn->commit();
        return true;
        
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}

// Review functions
function getProductReviews($product_id, $status = 'approved') {
    global $conn;
    $stmt = $conn->prepare("SELECT r.*, u.username, u.full_name, u.avatar 
                            FROM reviews r 
                            JOIN users u ON r.user_id = u.user_id 
                            WHERE r.product_id = ? AND r.status = ? 
                            ORDER BY r.created_at DESC");
    $stmt->bind_param("is", $product_id, $status);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function canReviewProduct($user_id, $product_id) {
    global $conn;
    
    // Check if user has purchased this product and order is delivered
    $stmt = $conn->prepare("SELECT COUNT(*) as count 
                            FROM order_items oi 
                            JOIN orders o ON oi.order_id = o.order_id 
                            WHERE o.user_id = ? AND oi.product_id = ? AND o.status = 'delivered'");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if ($result['count'] == 0) return false;
    
    // Check if user already reviewed
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM reviews WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return $result['count'] == 0;
}

// Address functions
function getUserAddresses($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getDefaultAddress($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Message functions
function getMessages($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM messages WHERE user_id = ? ORDER BY created_at ASC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getUnreadMessageCount($user_id, $sender_type) {
    global $conn;
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM messages WHERE user_id = ? AND sender_type = ? AND is_read = 0");
    $stmt->bind_param("is", $user_id, $sender_type);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['count'];
}

function sendMessage($user_id, $sender_type, $message) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO messages (user_id, sender_type, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $sender_type, $message);
    return $stmt->execute();
}

function markMessagesAsRead($user_id, $sender_type) {
    global $conn;
    $stmt = $conn->prepare("UPDATE messages SET is_read = 1 WHERE user_id = ? AND sender_type = ?");
    $stmt->bind_param("is", $user_id, $sender_type);
    return $stmt->execute();
}

// News functions
function getNews($limit = null) {
    global $conn;
    $sql = "SELECT * FROM news WHERE status = 'published' ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

function getNewsById($news_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM news WHERE news_id = ?");
    $stmt->bind_param("i", $news_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getNewsBySlug($slug) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM news WHERE slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if ($result) {
        // Increment views
        $conn->query("UPDATE news SET views = views + 1 WHERE news_id = " . $result['news_id']);
    }
    
    return $result;
}
?>