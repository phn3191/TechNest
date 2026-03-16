<?php
include_once "Database.php";
class Category {
    public $db;
    public function __construct() {
        $this->db = new Database("localhost", "technest5", "root", "");
        $this->db->connect();
    }

    // 1. Sửa hàm lấy danh mục: Thêm tham số $limit và $offset
    public function getalldanhmuc($limit = null, $offset = null) {
        $sql = "SELECT * FROM categories ORDER BY id ASC"; // Mới nhất lên đầu
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT $offset, $limit";
        }
        return $this->db->getall($sql);
    }

    // 2. [MỚI] Hàm đếm tổng số danh mục (để tính số trang)
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM categories";
        $result = $this->db->getall($sql);
        return $result[0]['total'] ?? 0;
    }

    // 3. [MỚI] Hàm cập nhật trạng thái (AJAX)
    public function updateStatus($id, $status) {
        $sql = "UPDATE categories SET status = '{$status}' WHERE id = '{$id}'";
        return $this->db->action($sql);
    }

    // ... Các hàm cũ giữ nguyên ...
    public function addcategory($name,$img) {
        // Thêm mặc định status = 1
        $sql = "INSERT INTO categories (name,image,status) VALUES ('{$name}','{$img}', 1)";
        return $this->db->action($sql);
    }
    public function updatedanhmuc($id,$name,$img) {
         if($img) {
             $sql = "UPDATE categories SET name = '{$name}', image='{$img}' WHERE id = '{$id}'";
        } else {
             $sql = "UPDATE categories SET name = '{$name}' WHERE id = '{$id}'";
        }
        return $this->db->action($sql);
    }
    public function getid($id) {
        $sql = "SELECT * FROM categories WHERE id='{$id}' ";
        return $this->db->getall($sql);
    }
    public function layDanhMucHienThi() {
    // Chỉ lấy danh mục có status = 1 (Đang hoạt động)
    $sql = "SELECT * FROM categories WHERE status = 1 ORDER BY id ASC";
    return $this->db->getall($sql);
}
}
?>