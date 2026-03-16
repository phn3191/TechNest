<?php
// app/Controller/CheckoutController.php
include_once "app/Model/Order.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
class CheckoutController {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

// ... các thành phần khác của Controller
public function createVnpayPaymentUrl($orderId, $amount, $orderInfo) {
    // 1. Load Config
    require __DIR__ . '/../config/config.php'; // Đảm bảo đường dẫn đúng

    // 2. Thiết lập dữ liệu
    $vnp_TxnRef = $orderId; 
    $vnp_Amount = $amount; 
    $vnp_Locale = 'vn'; 
    $vnp_IpAddr = $_SERVER['REMOTE_ADDR']; 

    $inputData = array(
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => $vnp_TmnCode,
        "vnp_Amount" => $vnp_Amount * 100, // Nhân 100 theo quy định VNPAY
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $vnp_IpAddr,
        "vnp_Locale" => $vnp_Locale,
        "vnp_OrderInfo" => $orderInfo,
        "vnp_OrderType" => "billpayment",
        "vnp_ReturnUrl" => $vnp_Returnurl,
        "vnp_TxnRef" => $vnp_TxnRef,
        "vnp_ExpireDate"=> $expire
    );

    if (isset($vnp_BankCode) && $vnp_BankCode != "") {
        $inputData['vnp_BankCode'] = $vnp_BankCode;
    }

    // 3. Tạo chuỗi Hash
    ksort($inputData);
    $query = "";
    $i = 0;
    $hashdata = "";
    foreach ($inputData as $key => $value) {
        if ($i == 1) {
            $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
        } else {
            $hashdata .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
        $query .= urlencode($key) . "=" . urlencode($value) . '&';
    }

    $vnp_Url = $vnp_Url . "?" . $query;
    if (isset($vnp_HashSecret)) {
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
    }

    // --- SỬA Ở ĐÂY: KHÔNG HEADER, KHÔNG DIE ---
    // Thay vì header(...), hãy trả về chuỗi URL
    return $vnp_Url; 
}
public function process_payment() {
    // --- THÊM DÒNG NÀY ĐẦU TIÊN ---
    ob_start(); // Bắt đầu buffer output để tránh lỗi Header already sent

    // 1. Khởi động Session nếu chưa có
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    try {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new Exception('Phương thức truy cập không hợp lệ.');
        }

        // Lấy dữ liệu
        $fullname = $_POST['fullname'] ?? ''; 
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $userNote = $_POST['note'] ?? '';
        $paymentMethod = $_POST['payment_method'] ?? 'COD';

        if (empty($phone) || empty($address) || empty($fullname) || empty($_SESSION['cart'])) {
            throw new Exception('Dữ liệu đặt hàng không hợp lệ.');
        }

        // --- XỬ LÝ USER (Logic cũ của bạn giữ nguyên) ---
    // NGHIỆP VỤ XỬ LÝ USER
$userId = 0;

// 1. Nếu đang đăng nhập thì lấy luôn ID
if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    $userId = $_SESSION['user']['id'];
} 
// 2. Nếu là khách vãng lai
else {
    // Kiểm tra SĐT trong database
    $existingUser = $this->orderModel->checkUserByPhone($phone);

    if ($existingUser) {
        // TRƯỜNG HỢP A: SĐT ĐÃ CÓ -> Dùng lại ID cũ
        $userId = $existingUser['id'];
        
        // (Tùy chọn) Có thể cập nhật lại họ tên mới nếu họ đổi tên
        // $this->orderModel->updateName($userId, $fullname);
    } else {
        // TRƯỜNG HỢP B: SĐT MỚI TINH -> Tạo tài khoản mới
        $autoPassword = rand(100000, 999999);
        
        // Gọi hàm vừa sửa ở Bước 1
        $userId = $this->orderModel->createGuestUser($fullname, $phone, $autoPassword);
        
        // Lưu mật khẩu vào Session để hiện thông báo (như đã làm ở các bước trước)
        $_SESSION['new_account_created'] = true;
        $_SESSION['new_account_password'] = $autoPassword;
    }
}
// ...

        // Tính tiền
        $cart = $_SESSION['cart'];
        $totalMoney = 0;
        foreach ($cart as $item) {
            $totalMoney += $item['price'] * $item['quantity'];
        }

        // Xử lý Database
        $isVnpay = ($paymentMethod === 'vnpay');
        $orderStatus = 'PENDING';

        if (!$this->orderModel->db->connect->inTransaction()) {
            $this->orderModel->db->connect->beginTransaction();
        }

        // Insert dữ liệu
        $this->orderModel->addAddress($userId, $phone, $address);
        $paymentId = $this->orderModel->addPayment($userId, $paymentMethod, $orderStatus);
        $billId = $this->orderModel->addBill($userId, $paymentId, $totalMoney, $userNote, $orderStatus);
        
        foreach ($cart as $item) {
            $this->orderModel->addBillDetail($billId, $item['id'], $item['price'], $item['quantity']);
        }

        $this->orderModel->db->connect->commit();
        
        // Setup Session Success
        unset($_SESSION['cart']);
        $_SESSION['latest_bill_id'] = $billId;
        $_SESSION['latest_order_info'] = [
            'fullname' => $fullname,
            'phone'    => $phone,
            'address'  => $address,
            'note'     => $userNote,
            'total'    => $totalMoney
        ];

        // --- PHẦN QUAN TRỌNG: CHUYỂN HƯỚNG ---
        if ($isVnpay) {
            // Gọi hàm vừa sửa ở Bước 1
            $paymentUrl = $this->createVnpayPaymentUrl(
               $billId, // Dùng billId làm mã giao dịch      
               $totalMoney,      
               'Thanh toan don hang #' . $billId 
            );

            // Xóa buffer trước khi chuyển hướng
            ob_end_clean(); 
            
            if ($paymentUrl) {
                header("Location: " . $paymentUrl);
                exit();
            } else {
                 throw new Exception('Không thể tạo URL thanh toán.');
            }
        } else {
            // Trường hợp COD (Tiền mặt)
            ob_end_clean(); // Xóa buffer
            header("Location: index.php?page=ordersuccess"); // Đảm bảo đường dẫn đúng
            exit();
        }

    } catch (Exception $e) {
        if (isset($this->orderModel->db->connect) && $this->orderModel->db->connect->inTransaction()) {
            $this->orderModel->db->connect->rollBack();
        }
        ob_end_clean(); // Xóa buffer nếu có lỗi
        echo "<script>
            alert('Lỗi: " . htmlspecialchars($e->getMessage()) . "');
            window.history.back();
        </script>";
        exit();
    }
}
// app/Controller/CheckoutController.php (Bên trong class CheckoutController)
public function ajaxCheckPhone() {
    // 1. Chỉ nhận request POST và JSON
    $data = json_decode(file_get_contents('php://input'), true);
    $phone = $data['phone'] ?? '';

    $response = ['exists' => false];

    if (!empty($phone)) {
        // Gọi Model kiểm tra (đảm bảo hàm checkUserByPhone đã có trong Model Order)
        $user = $this->orderModel->checkUserByPhone($phone);
        if ($user) {
            $response = [
                'exists' => true,
                'name' => $user['name'] // Trả về tên để hỏi
            ];
        }
    }

    // 2. Trả về JSON và DỪNG NGAY LẬP TỨC (Quan trọng)
    // Để không bị dính HTML của trang web vào phản hồi
    header('Content-Type: application/json');
    echo json_encode($response);
    exit(); 
}

}
?>