<?php
// app/Model/Order.php
include_once "Database.php";

class Order {
    public $db;
    public function __construct() {
        $this->db = new Database("localhost", "technest5", "root", "");
        $this->db->connect();
    }
    
public function checkUserByPhone($phone) {
    // Giả sử bảng tên là 'users' và cột sđt là 'phone'
    $sql = "SELECT id, name, phone FROM users WHERE phone = ?";
    // Sử dụng hàm query select của bên bạn, ví dụ:
    return $this->db->getOne($sql,[$phone]); 
    // Hoặc nếu dùng prepare statement thuần:
    // $stmt = $this->db->connect->prepare($sql);
    // $stmt->execute([$phone]);
    // return $stmt->fetch();
}
// File: app/Model/Order.php

// Thêm tham số $passwordRaw vào hàm
public function createGuestUser($fullname, $phone, $passwordRaw) {
    
    // Mã hóa mật khẩu nhận được
    $passwordHash = password_hash($passwordRaw, PASSWORD_DEFAULT);
    
    $role = 'user'; 
    $nameToSave = $fullname;

    $sql = "INSERT INTO users (name, phone, password, role) VALUES (?, ?, ?, ?)";
    
    // Chú ý: Cột trong DB của bạn là 'phone' hay 'tel' thì nhớ sửa cho khớp nhé
    return $this->db->pdo_execute_return_id($sql, [$nameToSave, $phone, $passwordHash, $role]);
}
    // 1. Thêm địa chỉ
    public function addAddress($user_id, $phone, $address) {
        $sql = "INSERT INTO address (user_id, phone, address) VALUES (?, ?, ?)";
        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$user_id, $phone, $address]);
        return $this->db->connect->lastInsertId();
    }

    // 2. Thêm Payment
    public function addPayment($user_id, $method, $status) {
        $sql = "INSERT INTO payment (user_id, payment_method, status) VALUES (?, ?, ?)";
        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$user_id, $method, $status]);
        return $this->db->connect->lastInsertId();
    }

    // 3. Thêm Bill (Hóa đơn)
    public function addBill($user_id, $payment_id, $total_money, $note, $status) {
        $voucher_id = null;
        $sql = "INSERT INTO bills (user_id, voucher_id, payment_id, total_money, note, status, create_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$user_id, $voucher_id, $payment_id, $total_money, $note, $status]);
        return $this->db->connect->lastInsertId();
    }

    // 4. Thêm Bill Details
    public function addBillDetail($bill_id, $product_id, $price, $quantity) {
        $sql = "INSERT INTO billdetails (bill_id, product_id, currentPrice, quantity) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->connect->prepare($sql);
        return $stmt->execute([$bill_id, $product_id, $price, $quantity]);
    }

    // 5. Lấy thông tin chi tiết 1 hóa đơn
    public function getBillById($bill_id) {
        $sql = "SELECT b.*, p.payment_method
                FROM bills b
                LEFT JOIN payment p ON b.payment_id = p.id
                WHERE b.id = ?";

        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$bill_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 6. Lấy danh sách sản phẩm trong hóa đơn
    public function getBillDetails($bill_id) {
        $sql = "SELECT
                    bd.*,
                    pr.name,
                    pi.img_url as image
                FROM billdetails bd
                JOIN products pr ON bd.product_id = pr.id
                LEFT JOIN productimages pi ON pr.id = pi.product_id AND pi.is_main = 1
                WHERE bd.bill_id = ?";

        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$bill_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 7. Lấy dữ liệu gộp cho User (Lịch sử đơn hàng)
    public function getAggregatedBillDataByid($userId)
    {
        $sql = "
            SELECT
                b.id AS bill_id,
                b.user_id,
                b.total_money,
                b.status AS bill_status,
                b.create_at,
                bd.product_id,
                bd.quantity,
                bd.currentPrice,
                pdt.name AS product_name,
                a.phone,
                a.address,
                p.payment_method
            FROM
                bills b
            INNER JOIN
                billdetails bd ON b.id = bd.bill_id
            LEFT JOIN
                products pdt ON bd.product_id = pdt.id
            LEFT JOIN
                address a ON b.user_id = a.user_id
            LEFT JOIN
                payment p ON b.payment_id = p.id  -- Đã sửa: JOIN qua payment_id thay vì user_id
            WHERE
                b.user_id = :user_id
            ORDER BY
                b.id DESC
        ";

        $params = [':user_id' => $userId];
        return $this->db->All($sql, $params);
    }

    // 8. Lấy tất cả dữ liệu gộp (Cho trang Admin quản lý đơn hàng)
    public function getAllAggregatedBillData()
    {
        $sql = "
            SELECT
                b.id AS bill_id,
                b.user_id,
                b.total_money,
                b.status AS bill_status,
                b.create_at,
                b.note AS bill_note,
                bd.product_id,
                bd.quantity,
                bd.currentPrice,
                pdt.name AS product_name,
                u.name AS customer_name,
                u.email AS customer_email,
                a.phone,
                a.address,
                p.payment_method
            FROM
                bills b
            INNER JOIN
                billdetails bd ON b.id = bd.bill_id
            LEFT JOIN
                products pdt ON bd.product_id = pdt.id
            LEFT JOIN
                users u ON b.user_id = u.id
            LEFT JOIN
                address a ON b.user_id = a.user_id
            LEFT JOIN
                payment p ON b.payment_id = p.id -- Đã sửa: JOIN qua payment_id để tránh trùng lặp
            ORDER BY
                b.id DESC
        ";

        $params = [];
        return $this->db->All($sql, $params);
    }
  public function getTopSellingProducts() {
        $sql = "SELECT p.name, SUM(bd.quantity) as total_sold
                FROM billdetails bd
                JOIN products p ON bd.product_id = p.id
                JOIN bills b ON bd.bill_id = b.id
                WHERE b.status != 'Cancelled'
                GROUP BY bd.product_id
                ORDER BY total_sold DESC
                LIMIT 4";
        return $this->db->All($sql);
    }
  public function getDashboardStats() {
        // Tổng doanh thu (Chỉ tính đơn đã hoàn thành)
        $revenue = $this->db->connect->query("SELECT SUM(total_money) FROM bills WHERE status = 'Completed'")->fetchColumn();

        // Tổng số đơn hàng
        $totalOrders = $this->db->connect->query("SELECT COUNT(*) FROM bills")->fetchColumn();

        // Tổng khách hàng (User có trong hệ thống)
        $totalUsers = $this->db->connect->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

        // Đơn hàng thành công
        $successOrders = $this->db->connect->query("SELECT COUNT(*) FROM bills WHERE status = 'Completed'")->fetchColumn();

        return [
            'revenue' => $revenue ?: 0,
            'total_orders' => $totalOrders,
            'total_users' => $totalUsers,
            'success_orders' => $successOrders
        ];
    }
    // 3. Lấy 5 đơn hàng mới nhất
    public function getRecentOrders() {
        $sql = "SELECT b.id, b.total_money, b.status, b.create_at,
                       COALESCE(NULLIF(b.bill_name, ''), u.name, 'Khách vãng lai') as customer_name
                FROM bills b
                LEFT JOIN users u ON b.user_id = u.id
                ORDER BY b.create_at DESC
                LIMIT 5";
        return $this->db->All($sql);
    }

    // 4. Dữ liệu biểu đồ doanh thu (7 ngày gần nhất)
    public function getRevenueChartData() {
        $sql = "SELECT DATE(create_at) as date, SUM(total_money) as total
                FROM bills
                WHERE status != 'Cancelled'
                GROUP BY DATE(create_at)
                ORDER BY date ASC
                LIMIT 7";
        return $this->db->All($sql);
    }
    // 9. Cập nhật trạng thái đơn hàng (Dùng cho Admin)
    public function updateBillStatus($billId, $newStatus)
    {
        $sql = "UPDATE bills SET status = :new_status WHERE id = :bill_id";

        $params = [
            ':new_status' => $newStatus,
            ':bill_id' => $billId
        ];

        try {
            $stmt = $this->db->connect->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>