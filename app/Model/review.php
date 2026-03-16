<?php
include_once "Database.php"; // Đảm bảo đường dẫn đúng tới file Database của bạn

class Review {
    public $db;

    public function __construct() {
        // Kết nối CSDL
        $this->db = new Database("localhost", "technest5", "root", "");
        $this->db->connect();
    }

    // 1. Thêm đánh giá mới
    public function addReview($product_id, $user_id, $rating, $comment) {
        $sql = "INSERT INTO review (product_id, user_id, rating, comment, create_at) 
                VALUES (?, ?, ?, ?, NOW())";
        return $this->db->actionCRUD($sql, [$product_id, $user_id, $rating, $comment]);
    }

    // 2. Lấy danh sách đánh giá (Có hỗ trợ LIMIT & OFFSET để phân trang)
    public function getReviewsByProduct($product_id, $limit = 4, $offset = 0) {
    $limit = intval($limit);
    $offset = intval($offset);

    // [THÊM] AND r.status = 1 để chỉ lấy đánh giá được duyệt
    $sql = "SELECT r.*, u.name, u.avatar 
            FROM review r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = ? 
            AND r.status = 1  
            ORDER BY r.create_at DESC 
            LIMIT $limit OFFSET $offset";

    return $this->db->All($sql, [$product_id]);
}

    // 3. Tính điểm trung bình và tổng số đánh giá
  public function getRatingStats($product_id) {
    // [THÊM] AND status = 1
    $sql = "SELECT COUNT(*) as total, AVG(rating) as avg 
            FROM review 
            WHERE product_id = ? 
            AND status = 1";
    
    $result = $this->db->getOne($sql, [$product_id]);

    return [
        'total' => $result['total'] ?? 0,
        'avg'   => round($result['avg'] ?? 0, 1)
    ];
}
  public function getAllReviewsForAdmin() {
    $sql = "SELECT 
                r.*, 
                u.name as user_name, 
                u.avatar as user_avatar, 
                p.name as product_name, 
                pi.img_url as product_img 
            FROM review r
            JOIN users u ON r.user_id = u.id
            JOIN products p ON r.product_id = p.id
            LEFT JOIN productimages pi ON p.id = pi.product_id AND pi.is_main = 1
            ORDER BY r.create_at DESC";
    
    return $this->db->All($sql, []); 
}
// 2. Ẩn/Hiện đánh giá
public function updateReviewStatus($id, $status) {
        $sql = "UPDATE review SET status = ? WHERE id = ?";
        return $this->db->actionCRUD($sql, [$status, $id]);
    }
}
?>