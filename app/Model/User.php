<?php
include_once "Database.php";

class User
{
    public $db;

    public function __construct()
    {
        // Lưu ý: Kiểm tra lại đường dẫn file Database.php nếu cần
        $this->db = new Database("localhost", "technest5", "root", "");
        $this->db->connect();
    }

    // --- 1. Thêm User (Đã thêm Phone) ---
    public function addUser($username, $email, $password, $phone, $avatar, $role, $status)
    {
        $sql = "INSERT INTO users (name, email, password, phone, avatar, role, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $username,
            $email,
            $password,
            $phone, // Đã thêm biến này
            $avatar,
            $role,
            $status
        ];

        return $this->db->actionCRUD($sql, $params);
    }

    // --- 2. Kiểm tra số điện thoại ---
    public function checkPhone($phone)
    {
        // Sử dụng getOne để kiểm tra xem có tồn tại user nào với sđt này không
        $sql = "SELECT id FROM users WHERE phone = ?";
        $user = $this->db->getOne($sql, [$phone]);

        return $user !== false; // Trả về true nếu đã tồn tại
    }

    // --- 3. Kiểm tra Email ---
    public function checkEmail($email)
    {
        $sql = "SELECT id FROM users WHERE email = ?";
        // Giả sử hàm getOne của bạn trả về mảng nếu tìm thấy, false nếu không
        $result = $this->db->getOne($sql, [$email]);

        if ($result) {
            return $result['id'];
        } else {
            return false;
        }
    }

    // --- 4. Kiểm tra đăng nhập ---
    public function checkLogin($username, $password)
    {
        $sql = "SELECT * FROM users WHERE (phone = ? OR email = ?) AND password = ?";
        $params = [$username, $username, $password];
        return $this->db->getOne($sql, $params);
    }

    // --- 5. Lấy danh sách User ---
    public function getAll()
    {
        $sql = 'SELECT * FROM users';
        $params = [];
        return $this->db->All($sql, $params);
    }

    // --- 6. Lấy 1 User ---
    public function getOne($id)
    {
        $sql = 'SELECT * FROM users WHERE id=?';
        $params = [$id];
        return $this->db->getOne($sql, $params);
    }

    // --- 7. Update thông tin User ---
    public function updateUser($id, $name, $email, $password, $avatar, $role)
    {
        $sql = "UPDATE users SET name=?, email=?, password=?, avatar=?, role=? WHERE id=?";
        $params = [
            $name,
            $email,
            $password,
            $avatar,
            $role,
            $id
        ];
        return $this->db->actionCRUD($sql, $params);
    }

    // --- 8. Update Trạng thái (Dùng cho Ajax) ---
    public function updateStatus($id, $status)
    {
        $sql = "UPDATE users SET status=? WHERE id=?";
        $params = [
            $status,
            $id
        ];
        return $this->db->actionCRUD($sql, $params);
    }

    // --- 9. Xóa User ---
    public function deleteUser($id)
    {
        $sql = "DELETE FROM users WHERE id = ?";
        $params = [$id];
        return $this->db->actionCRUD($sql, $params);
    }

    // --- 10. Đổi mật khẩu ---
    public function updatePassword($email, $newPassword)
    {
        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $params = [$newPassword, $email];
        return $this->db->actionCRUD($sql, $params);
    }
}
?>