<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $current_url = $_SERVER['REQUEST_URI'];
    header("Location: " . SITE_URL . "/login.php?redirect=" . urlencode($current_url));
    exit();
}

// Check if user is admin trying to access user pages
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    // Allow admin to access user pages for testing
    // header("Location: " . SITE_URL . "/admin/");
    // exit();
}
?>