<?php
// app/Controller/HomeController.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'app/Model/Blog.php';
require 'vendor/autoload.php';
include_once "app/Model/Category.php";
include_once "app/Model/Product.php";
include_once "app/Model/Order.php";
require_once 'app/Model/User.php';
require_once 'app/Model/review.php';
class HomeController
{
      private $orderModel;
    public $db;
    public $danhmuc;
    public $sanpham;
    public $user;
    public function __construct()
    {
         if (class_exists('Order')) {
            $this->orderModel = new Order();
        }
        $this->danhmuc = new Category();
        $this->sanpham = new Product();
        $this->user = new User();
    }
 public function newsList()
    {
        $blogModel = new Blog();
        $posts = $blogModel->getAll();
        include 'app/Views/shop/news_list.php';
    }
     public function newsDetail()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id <= 0) {
            echo "Bài viết không tồn tại";
            return;
        }
        $blogModel = new Blog();
        $post = $blogModel->getById($id);
        if (!$post) {
            echo "Bài viết không tồn tại";
            return;
        }
        include 'app/Views/shop/news_detail.php';
    }
    public function Home()
{
    // 1. Gọi hàm lấy danh mục hiển thị
  

    include 'app/Views/shop/Home.php';
}
    protected function loadView($viewName, $data = []) {
        extract($data);
        // Đường dẫn tới thư mục Views (tùy thuộc vào cấu trúc MVC của bạn)
        $filePath = __DIR__ . '/../Views/shop/' . $viewName . '.php';
        if (file_exists($filePath)) {
            include $filePath;
        } else {
            echo "Lỗi: Không tìm thấy View $viewName.";
        }
    }
    public function search()
    {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $dssp_search = [];
        $search_message = "";

        if (!empty($keyword)) {
            // Lưu ý: Cần thêm hàm searchProducts vào Model Product
            if (method_exists($this->sanpham, 'searchProducts')) {
                $dssp_search = $this->sanpham->searchProducts($keyword);
            } else {
                // Fallback nếu chưa có hàm trong model (tránh lỗi crash)
                $dssp_search = [];
                $search_message = "Lỗi: Chưa định nghĩa hàm tìm kiếm trong Model.";
            }

            if (empty($dssp_search)) {
                $search_message = "Không tìm thấy sản phẩm nào với từ khóa: <strong>" . htmlspecialchars($keyword) . "</strong>";
            } else {
                $search_message = "Tìm thấy <strong>" . count($dssp_search) . "</strong> kết quả cho: <strong>" . htmlspecialchars($keyword) . "</strong>";
            }
        } else {
            $search_message = "Vui lòng nhập từ khóa tìm kiếm.";
        }

        include 'app/Views/shop/searchresult.php';
    }
    // app/Controller/HomeController.php

// ... giữ nguyên các code cũ ...

    // --- HÀM MỚI: XỬ LÝ CẬP NHẬT GIỎ HÀNG BẰNG AJAX (Theo hình ảnh 1) ---
    public function ajax_update_cart() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        // Nhận dữ liệu JSON từ JS gửi lên
        $input = json_decode(file_get_contents('php://input'), true);

        if (isset($input['id']) && isset($input['qty'])) {
            $id = intval($input['id']);
            $qty = intval($input['qty']);

            // Kiểm tra sản phẩm có trong giỏ không
            if (isset($_SESSION['cart'][$id])) {

                // 1. Cập nhật số lượng
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$id]); // Xóa nếu số lượng <= 0
                    $subtotal = 0;
                    $new_qty = 0;
                } else {
                    $_SESSION['cart'][$id]['quantity'] = $qty; // Lưu số lượng mới (Lưu ý: code cũ bạn dùng key 'quantity')

                    // Lấy giá để tính toán
                    $price = $_SESSION['cart'][$id]['price'];
                    $subtotal = $price * $qty;
                    $new_qty = $qty;
                }

                // 2. Tính lại Tổng tiền cả giỏ
                $total_cart = 0;
                $total_items = 0;
                if (!empty($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        $total_cart += ($item['price'] * $item['quantity']);
                        $total_items += $item['quantity'];
                    }
                }

                // Trả về JSON
                echo json_encode([
                    'status' => 'success',
                    'subtotal' => number_format($subtotal, 0, ',', '.') . ' đ',
                    'total_cart' => number_format($total_cart, 0, ',', '.') . ' đ',
                    'total_items' => $total_items
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Sản phẩm không tồn tại trong giỏ']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Dữ liệu không hợp lệ']);
        }
        exit(); // Ngắt code để trả về JSON sạch
    }

    public function Cart()
    {
        include 'app/Views/shop/cart.php';
    }

 public function orders()
    {
        include 'app/Views/shop/orders.php';
    }
    public function About()
    {
        include 'app/Views/shop/aboutus.php';
    }

    public function contact()
    {
        include 'app/Views/shop/contact.php';
    }

    public function policy()
    {
        include 'app/Views/shop/policy.php';
    }

    public function orderhistory()
    {
        include 'app/Views/shop/orderhistory.php';
    }

    public function ordersuccess()
    {
        include 'app/Views/shop/ordersuccess.php';
    }

    public function searchresult()
    {
        include 'app/Views/shop/searchresult.php';
    }

    public function support()
    {
        include 'app/Views/shop/support.php';
    }

public function productdetail() {
        if (!isset($_GET['id'])) { echo "Không tìm thấy sản phẩm"; return; }
        $id = $_GET['id'];
        $productDetail = $this->sanpham->getProductDetail($id);
        if (empty($productDetail)) { echo "Không tìm thấy sản phẩm"; return; }

        $current_variant_id = $_GET['variant_id'] ?? null;
        $variant_options = [];
        $current_img_url = null;
        $base_img_url = null;
        $current_quantity = 0;

        foreach ($productDetail as $item) {
            if (empty($item['variant_id']) && $item['is_main'] == 1) {
                $base_img_url = $item['img_url'];
            }
            $vid = $item['variant_id'];
            if (!empty($vid)) {
                if (!isset($variant_options[$vid])) {
                    $variant_options[$vid] = [
                        'id' => $vid, 'option' => $item['variant_option'], 'quantity' => $item['variant_quantity'], 'img_url' => ''
                    ];
                }
                if ($item['img_variant_id'] == $vid) {
                    if ($item['is_main'] == 1 || empty($variant_options[$vid]['img_url'])) {
                        $variant_options[$vid]['img_url'] = $item['img_url'];
                    }
                }
            }
        }
        if (empty($base_img_url)) { $base_img_url = $productDetail[0]['img_url']; }

        if ($current_variant_id === null) {
            $current_img_url = $base_img_url;
            $current_quantity = $productDetail[0]['variant_quantity'] ?? 0;
        } else {
            foreach ($productDetail as $item) {
                if ($item['variant_id'] == $current_variant_id) {
                    $current_quantity = $item['variant_quantity'];
                    if ($item['img_variant_id'] == $current_variant_id) {
                        if ($item['is_main'] == 1) { $current_img_url = $item['img_url']; break; }
                        if ($current_img_url === null) $current_img_url = $item['img_url'];
                    }
                }
            }
        }
        if (empty($current_img_url)) $current_img_url = $base_img_url;

        $product = $productDetail[0];
        $product['current_img_url'] = $current_img_url;
        $product['base_img_url'] = $base_img_url;
        $product['current_quantity'] = $current_quantity;
        $product['current_status'] = ($current_quantity > 0) ? 1 : 0;
        $product['current_variant_id'] = $current_variant_id;

        $category_id = $productDetail[0]['category_id'];
        $relatedProducts = $this->sanpham->getRelatedProducts($category_id, $id, 8);

        include 'app/Views/shop/productdetail.php';
    }


    // --- HÀM 1: ĐĂNG NHẬP THƯỜNG (CÓ LƯU VẾT) ---
public function login()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $userModel = $this->user;

        // 1. Chuẩn bị JSON Header
        ob_clean();
        header('Content-Type: application/json');

        // 2. Lấy dữ liệu: CHỈ DÙNG EMAIL thay cho Username
        $email = $_POST['email'] ?? ''; // <--- Đã đổi từ 'username' sang 'email'
        $password = $_POST['password'] ?? '';

        // 3. Kiểm tra đăng nhập (Hàm checkLogin trong Model phải được sửa để nhận Email)
        // Nếu tên đăng nhập vẫn là email (như trong form login) thì vẫn giữ tên biến là $email
        $user = $userModel->checkLogin($email, $password); // <--- Truyền $email

        if ($user) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $role = $user['role'] ?? 'user';
            $statusUser = $user['status'] ?? 'active';

            // --- QUAN TRỌNG: THÊM SỐ ĐIỆN THOẠI VÀO SESSION ---
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'] ?? '',
                'role' => $role,
                'avatar' => $user['avatar'] ?? '',
                'phone' => $user['phone'] ?? '', // <--- Lấy và lưu SĐT vào session
                'statusUser' => $statusUser
            ];

            echo json_encode([
                'status' => 'success',
                'statusUser' => $statusUser,
                'role' => $role
            ]);
            exit();

        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Sai Email hoặc Mật khẩu' // Cập nhật thông báo lỗi
            ]);
            exit();
        }
    }

    // 5. Hiển thị View Login nếu không phải phương thức POST
    include 'app/Views/shop/Login.php';
}

    public function gglogin()
    {
        include 'app/Views/shop/GoogleLogin.php';
    }

    public function userprofile()
    {
        include 'app/Views/shop/userprofile.php';
    }

 public function register()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        ob_clean();
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $phone = $_POST['phone'] ?? ''; // Đảm bảo đã lấy biến phone

        $userModel = $this->user;

        // 1. KIỂM TRA EMAIL TỒN TẠI
        if ($userModel->checkEmail($email)) {
            echo "exist"; // Email đã tồn tại
            exit();
        }

        // 2. THÊM KIỂM TRA SỐ ĐIỆN THOẠI TỒN TẠI
        if ($userModel->checkPhone($phone)) {
            // Lưu ý: Nếu muốn frontend hiển thị lỗi rõ ràng hơn (VD: "SĐT đã tồn tại"),
            // bạn có thể đổi thành "phone_exist" và sửa lại JS.
            echo "exist"; // SĐT đã tồn tại
            exit();
        }

        // 3. TẠO TÀI KHOẢN NẾU PASS QUA CẢ 2 CHECK
        // (Đảm bảo $userModel->addUser đã được sửa để nhận $phone)
        $isCreated = $userModel->addUser($username, $email, $password, $phone, null, 'user', 1);

        if ($isCreated) {
            echo "success";
            exit();
        } else {
            echo "error";
            exit();
        }
    }
    include 'app/Views/shop/Register.php';
}

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }

    // --- HÀM 2: GOOGLE LOGIN ---
    public function login_google()
    {
        if (ob_get_length()) ob_clean();

        $client = new Google_Client();
        $client->setClientId('YOUR_CLIENT_ID_HERE');
        $client->setClientSecret('YOUR_CLIENT_ID_HERE');
        $client->setRedirectUri('http://localhost/WD20301-Nhom1/?page=google_callback');
        $client->addScope("email");
        $client->addScope("profile");

        header('Location: ' . $client->createAuthUrl());
        exit();
    }

    // --- HÀM 3: GOOGLE CALLBACK (CÓ LƯU VẾT) ---
    public function google_callback()
    {
        if (ob_get_length()) ob_clean();

        $client = new Google_Client();
        $client->setClientId('YOUR_CLIENT_ID_HERE');
        $client->setClientSecret('YOUR_CLIENT_ID_HERE');
        $client->setRedirectUri('http://localhost/WD20301-Nhom1/?page=google_callback');

        if (isset($_GET['code'])) {
            try {
                $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

                if (!isset($token['error'])) {
                    $client->setAccessToken($token['access_token']);
                    $google_oauth = new Google_Service_Oauth2($client);
                    $info = $google_oauth->userinfo->get();

                    $email = $info->email;
                    $name = $info->name;
                    $avatar = $info->picture;

                     $userModel =$this->user;


                    // Kiểm tra và lấy user từ DB
                    if ($userModel->checkEmail($email)) {
                        // Logic cũ của bạn (Lưu ý: Bạn nên viết thêm hàm getUserByEmail để lấy ID chính xác)
                        $_SESSION['user'] = [
                            'id'=>$userModel->checkEmail($email),
                            'email' => $email,
                            'name' => $name,
                            'role' => 'user',
                            'avatar' => $avatar
                            // Cần bổ sung ID thật từ DB vào đây nếu muốn thanh toán không lỗi
                        ];
                    } else {
                        $pass_random = password_hash(rand(100000, 999999), PASSWORD_DEFAULT);
                      $userModel->addUser( $name, $email, $pass_random, null,  $avatar, 'user', 1);

                        $_SESSION['user'] = [
                            'id'=>$userModel->checkEmail($email),
                            'email' => $email,
                            'name' => $name,
                            'role' => 'user',
                            'avatar' => $avatar
                        ];
                    }

                    // --- XỬ LÝ CHUYỂN HƯỚNG ---
                    $targetPage = 'Home'; // Mặc định

                    if (isset($_SESSION['redirect_after_login'])) {
                        $targetPage = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                    }

                    header("Location: index.php?page=" . $targetPage);
                    exit();
                }
            } catch (Exception $e) {
                echo "Lỗi Google: " . $e->getMessage();
                exit();
            }
        }

        header("Location: index.php?page=login");
        exit();
    }

    // --- HÀM 4: THÊM GIỎ HÀNG AJAX ---
    // ... Các phần trên giữ nguyên
    // --- SỬA LẠI HÀM NÀY ---
    public function addToCartAjax() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $price = $_POST['price'];
            $image = $_POST['image'];

            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

            if (!isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] = [
                    'id' => $id,
                    'name' => $name,
                    'price' => $price,
                    'image' => $image,
                    'quantity' => 1
                ];
            } else {
                $_SESSION['cart'][$id]['quantity'] += 1;
            }

            // Đếm tổng số lượng item (không phải số loại sp)
            $totalItems = 0;
            foreach($_SESSION['cart'] as $item) {
                $totalItems += $item['quantity'];
            }

            echo json_encode([
                'status' => 'success',
                'new_count' => $totalItems, // Sửa key thành new_count cho khớp với JS
                'message' => 'Đã thêm sản phẩm thành công!'
            ]);
            exit();
        }
    }

    // --- THÊM HÀM MỚI: CẬP NHẬT GIỎ HÀNG (+/-) ---
    public function updateCart() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        $type = $_GET['type'] ?? ''; // 'increase' hoặc 'decrease'

        if ($id && isset($_SESSION['cart'][$id])) {
            if ($type == 'increase') {
                $_SESSION['cart'][$id]['quantity']++;
            } elseif ($type == 'decrease') {
                $_SESSION['cart'][$id]['quantity']--;
                if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
        header("Location: ?page=cart"); // Load lại trang giỏ hàng
        exit();
    }

    // Thêm hàm xóa luôn cho đủ bộ
    public function deletecart() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = $_GET['id'] ?? null;
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header("Location: ?page=cart");
        exit();
    }
    // ..


    public function category()
    {
        // Lấy giá max thực tế từ DB
        $maxPrice = $this->sanpham->getMaxPrice();

        // Lấy giá max từ URL (nếu có), mặc định là maxPrice lấy từ DB
        $currentFilterMaxPrice = isset($_GET['maxprice']) ? intval($_GET['maxprice']) : $maxPrice;

        // Lấy giá min (có thể mặc định 0)
        $minPrice = isset($_GET['minPrice']) ? intval($_GET['minPrice']) : 0;

        // Lọc nhiều thương hiệu
        $brands = isset($_GET['brand']) ? $_GET['brand'] : [];

        // Lọc theo danh mục (nếu có)
        $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

        // Load danh sách thương hiệu và danh mục cho filter
        $brandsList = $this->sanpham->getAllBrands();
        $firstBrands = array_slice($brandsList, 0, 4);
        $moreBrands = array_slice($brandsList, 4);

        $categories = $this->danhmuc->getalldanhmuc();
        $firstCategories = array_slice($categories, 0, 4);
        $moreCategories = array_slice($categories, 4);

        // Lấy danh sách sản phẩm đã lọc theo bộ lọc
        $dssp = $this->sanpham->filterProducts($brands, $category_id, $minPrice, $currentFilterMaxPrice);

        // Truyền dữ liệu ra view
        include 'app/Views/shop/category.php';
    }
 public function vnpay_return() {

        // 1. Khởi động Session và load Config

        if (session_status() === PHP_SESSION_NONE) session_start();



        // ĐƯỜNG DẪN CHÍNH XÁC: app/Controller/ -> lùi 1 cấp -> config/config.php

        require __DIR__ . '/../config/config.php';



        // --- BƯỚC 1: LẤY DỮ LIỆU & TÁI TẠO HASH ---

        $vnp_SecureHash = $_GET['vnp_SecureHash'] ?? null;

$inputData = array();



foreach ($_GET as $key => $value) {
            if (substr($key, 0, 4) == "vnp_" && $key != "vnp_SecureHash") {
                // RẤT QUAN TRỌNG: Decode giá trị trước khi đưa vào mảng Hash Data
                $inputData[$key] = urldecode($value);
            }
        }


        // VNPAY yêu cầu sắp xếp theo thứ tự A-Z

       ksort($inputData); // Sắp xếp theo A-Z



$hashData = "";

$i = 0;

  foreach ($inputData as $key => $value) {
            if ($i == 0) {
                $hashData .= $key . "=" . $value;
            } else {
                $hashData .= '&' . $key . "=" . $value;
            }
            $i++;
        }

// Tính toán lại Secure Hash

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);



        $resultCode = $_GET['vnp_ResponseCode'] ?? null;

        $billId = $_GET['vnp_TxnRef'] ?? null;



        // --- BƯỚC 2: KIỂM TRA TÍNH HỢP LỆ VÀ XỬ LÝ KẾT QUẢ ---

        $isHashValid = $secureHash == $vnp_SecureHash;

        $status = "failure";

        $message = "Giao dịch không thành công.";



        if ($isHashValid) {

            if ($resultCode == "00") {

                // Giao dịch thành công (Thông báo)

                $message = "Thanh toán VNPAY thành công! Mã đơn hàng: $billId.";

                $status = "success";



                // NƠI ĐÂY BẠN CẦN:

                // 1. Cập nhật trạng thái đơn hàng (Bill ID) thành "CONFIRMED" hoặc "PAID" trong DB

            } else {

                // Giao dịch thất bại

                $message = "Thanh toán thất bại. Mã lỗi VNPAY: $resultCode.";

                $status = "failure";



                // NƠI ĐÂY BẠN CẦN:

                // 1. Cập nhật trạng thái đơn hàng (Bill ID) thành "FAILED" trong DB

            }

        } else {

            // Lỗi Hash

            $message = "Lỗi bảo mật! Giao dịch không hợp lệ (Sai Secure Hash).";

            $status = "hash_error";

        }



        // --- BƯỚC 3: HIỂN THỊ VIEW KẾT QUẢ ---

        // Vnpay_result_view là file bạn cần tạo để hiển thị kết quả.

         $this->loadView('vnpay_return', [

    'status' => $status,

    'message' => $message,

    'billId' => $billId

]);

}
// app/Controller/CheckoutController.php (Bên trong class CheckoutController)

public function forgot_password()
    {
        include 'app/Views/shop/forgot_password.php';
    }
public function send_reset_code() {
    // 1. Dọn dẹp bộ đệm để JSON không bị lỗi cú pháp do khoảng trắng thừa
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json');

    // 2. QUAN TRỌNG: Khởi động Session nếu chưa có
    // Nếu thiếu dòng này, $_SESSION['reset_otp'] sẽ không lưu được -> Luôn báo sai mã
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    try {
        // 3. Nhúng thư viện (Dùng require_once để tránh lỗi nếu lỡ require 2 lần)
        // Đường dẫn này đúng nếu file hiện tại nằm trong thư mục con (ví dụ: app/Controllers)
        // và thư mục PHPMailer nằm ở thư mục gốc (app/PHPMailer hoặc root/PHPMailer)
        if (!file_exists(__DIR__ . '/../PHPMailer/Exception.php')) {
            throw new Exception("Sai đường dẫn thư viện PHPMailer. Hãy kiểm tra lại folder.");
        }

        require_once __DIR__ . '/../PHPMailer/Exception.php';
        require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/../PHPMailer/SMTP.php';

        $input = json_decode(file_get_contents('php://input'), true);
        $email = $input['email'] ?? ''; // Dùng ?? '' để tránh lỗi nếu không có email gửi lên

        // 4. Kiểm tra User
        $user = $this->user->checkEmail($email);
        if (!$user) {
            echo json_encode(['status' => 'error', 'message' => 'Email không tồn tại trong hệ thống.']);
            exit;
        }

        // 5. Tạo OTP và Lưu Session
        $otp = rand(100000, 999999);
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_email'] = $email;
        $_SESSION['otp_time'] = time();

        // 6. Cấu hình gửi mail
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'phanquocduy1312@gmail.com';
        $mail->Password   = 'iulc jkcp dsoj wlvp';
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // SetFrom phải trùng với Username để tránh bị Gmail chặn hoặc đưa vào Spam
        $mail->setFrom('phanquocduy1312@gmail.com', 'TechNest Support');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Mã xác nhận khôi phục mật khẩu';
        $mail->Body    = "<h3>Mã xác nhận của bạn là: <b style='color:red; font-size: 20px;'>$otp</b></h3><p>Mã này có hiệu lực trong 5 phút.</p>";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Đã gửi mã xác nhận!']);
exit();
    } catch (\Exception $e) { // Bắt Exception tổng quát để bắt cả lỗi đường dẫn
        echo json_encode(['status' => 'error', 'message' => "Lỗi: " . $e->getMessage()]);
        exit();
   }
}
public function verify_code(): void {
    if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $user_code = $input['otp'] ?? '';

        if (!isset($_SESSION['reset_otp'])) {
            echo json_encode(['status' => 'error', 'message' => 'Yêu cầu hết hạn. Vui lòng gửi lại mã.']);
            exit();
        }

        // Check hết hạn (ví dụ 5 phút = 300 giây)
        if (time() - $_SESSION['otp_time'] > 300) {
            unset($_SESSION['reset_otp']); // Xóa session
            echo json_encode(['status' => 'error', 'message' => 'Mã đã hết hạn!']);
            exit();
        }

        if ($user_code == $_SESSION['reset_otp']) {
            $_SESSION['can_reset_pass'] = true; // Cờ cho phép đổi pass
            echo json_encode(['status' => 'success']);
            exit();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Mã xác nhận không đúng!']);
            exit();
        }
    }
    public function save_new_password(): void {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $new_pass = $input['new_password'] ?? '';

        // Bảo mật: Kiểm tra xem đã verify OTP chưa
        if (!isset($_SESSION['can_reset_pass']) || !$_SESSION['can_reset_pass']) {
             echo json_encode(['status' => 'error', 'message' => 'Hành động không được phép!']);
            exit();
        }


 $email = $_SESSION['reset_email'];
        $change_pass=$this->user->updatePassword($email,  $new_pass);



        if ($change_pass) {
            // Xóa sạch session sau khi thành công
            session_destroy();
            echo json_encode(['status' => 'success', 'message' => 'Đổi mật khẩu thành công!']);
                exit();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Lỗi DB.']);
             exit();
        }
}
}
?>