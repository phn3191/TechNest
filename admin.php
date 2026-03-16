<?php
// admin.php
if (session_status() === PHP_SESSION_NONE) session_start();

include_once "app/Controller/AdminController.php";

$controller = new AdminController();
$page = $_GET['page'] ?? 'dashboard';

// --- DANH SÁCH CÁC TRANG LÀ API (AJAX) ---
$ajax_pages = [
    'ajax_update_category_status',
    'ajax_update_product_active',
    'update_bill_status',
    'ajax_update_user_status' // <--- THÊM DÒNG NÀY (Phải khớp tên hàm trong Controller)
];

// Chỉ hiện Header nếu KHÔNG PHẢI trang AJAX
if (!in_array($page, $ajax_pages)) {
    include "app/Views/admin/admin_header.php";
}

if (method_exists($controller, $page)) {
    $controller->$page();
} else {
    include "app/Views/admin/dashboard.php";
}
?>