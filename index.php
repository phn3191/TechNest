<?php
// 1. Start Session đầu tiên
session_start();

// 2. Include các Controller
include_once "app/Controller/HomeController.php";
include_once "app/Controller/CheckoutController.php";

// 3. Khởi tạo Controller
$controller = new HomeController();
$checkoutController = new CheckoutController();

// 4. Lấy trang cần truy cập
$page = $_GET['page'] ?? 'home';

// ==========================================================
// TRƯỜNG HỢP 1: XỬ LÝ API / AJAX (Không hiện Header/Footer)
// ==========================================================

// Xử lý thanh toán
if ($page == 'process_payment') {
    $checkoutController->process_payment();
    exit();
}
if ($page == 'ajax_check_phone') {
    $checkoutController->ajaxCheckPhone();
    exit();
}
if ($page == 'vnpay_return') {
    $controller->vnpay_return();
    exit();
}

// Xử lý callback Google Login
if ($page == 'google_callback') {
    $controller->google_callback();
    exit();
}

// --- [MỚI] Xử lý cập nhật giỏ hàng AJAX ---
if ($page == 'ajax_update_cart') {
    $controller->ajax_update_cart(); // Gọi hàm trong HomeController
    exit(); // QUAN TRỌNG: Dừng ngay để không load Header/Footer
}

// ==========================================================
// TRƯỜNG HỢP 2: CÁC TRANG GIAO DIỆN BÌNH THƯỜNG
// ==========================================================

// Chỉ hiện Header cho các trang giao diện
include "app/Views/shop/header.php";

// Điều hướng nội dung chính
switch ($page) {
    case 'home':
        $controller->home();
        break;

    case 'addtocart_ajax':
        $controller->addToCartAjax();
        break;

    default:
        // Nếu tên page trùng với tên hàm trong HomeController thì gọi hàm đó
        if (method_exists($controller, $page)) {
            $controller->$page();
        } else {
            // Mặc định về trang chủ nếu không tìm thấy page
            include "app/Views/shop/Home.php";
        }
        break;
}

// Chỉ hiện Footer cho các trang giao diện
include "app/Views/shop/footer.php";
?>