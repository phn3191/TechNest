<?php
include_once __DIR__ . "/Database.php";
class Blog {
    public $db;
    public function __construct() {
        $this->db = new Database("localhost", "technest5", "root", "");
        $this->db->connect();
        $this->ensureTable();
    }

    private function ensureTable() {
        try {
            $stmt = $this->db->connect->prepare("SELECT 1 FROM blogs LIMIT 1");
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02' || strpos($e->getMessage(), 'Base table or view not found') !== false) {
                $sql = "CREATE TABLE IF NOT EXISTS `blogs` (
                  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                  `title` VARCHAR(255) NOT NULL,
                  `slug` VARCHAR(255) DEFAULT NULL,
                  `content` TEXT,
                  `image` VARCHAR(255) DEFAULT NULL,
                  `status` ENUM('draft','published') NOT NULL DEFAULT 'draft',
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `slug_unique` (`slug`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

                $this->db->connect->exec($sql);
                return true;
            }
            throw $e;
        }
    }

    // Lấy tất cả bài viết (có thể lọc theo status)
    public function getAll($status = null, $limit = null) {
        $sql = "SELECT id, title, slug, image, status, created_at FROM blogs";

        if ($status) {
            $sql .= " WHERE status = :status";
        }

        $sql .= " ORDER BY created_at DESC";

        if ($limit) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $this->db->connect->prepare($sql);

        if ($status) {
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        }
        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy bài viết theo ID
    public function getById($id) {
        $sql = "SELECT * FROM blogs WHERE id = ? LIMIT 1";
        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy bài viết theo slug (cho URL thân thiện)
    public function getBySlug($slug) {
        $sql = "SELECT * FROM blogs WHERE slug = ? LIMIT 1";
        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm bài viết mới
    public function add($title, $slug, $content, $image = null, $status = 'draft') {
        // Tự động tạo slug nếu không có
        if (empty($slug)) {
            $slug = $this->generateSlug($title);
        }

        $sql = "INSERT INTO blogs (title, slug, content, image, status, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $this->db->connect->prepare($sql);
        $result = $stmt->execute([$title, $slug, $content, $image, $status]);

        return $result ? $this->db->connect->lastInsertId() : false;
    }

    // Cập nhật bài viết
    public function update($id, $title, $slug, $content, $image = null, $status = 'draft') {
        if (empty($slug)) {
            $slug = $this->generateSlug($title);
        }

        if ($image !== null) {
            $sql = "UPDATE blogs SET title = ?, slug = ?, content = ?, image = ?, status = ?, updated_at = NOW() WHERE id = ?";
            $params = [$title, $slug, $content, $image, $status, $id];
        } else {
            $sql = "UPDATE blogs SET title = ?, slug = ?, content = ?, status = ?, updated_at = NOW() WHERE id = ?";
            $params = [$title, $slug, $content, $status, $id];
        }

        $stmt = $this->db->connect->prepare($sql);
        return $stmt->execute($params);
    }

    // Xóa bài viết
    public function delete($id) {
        // Lấy thông tin ảnh trước khi xóa
        $post = $this->getById($id);

        $sql = "DELETE FROM blogs WHERE id = ?";
        $stmt = $this->db->connect->prepare($sql);
        $result = $stmt->execute([$id]);

        // Xóa file ảnh nếu tồn tại
        if ($result && $post && !empty($post['image'])) {
            $imagePath = $post['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        return $result;
    }

    // Tạo slug từ tiêu đề (hỗ trợ tiếng Việt)
    private function generateSlug($title) {
        // Chuyển đổi tiếng Việt có dấu sang không dấu
        $slug = $this->removeVietnameseTones($title);
        // Chuyển thành chữ thường
        $slug = strtolower($slug);
        // Thay khoảng trắng và ký tự đặc biệt bằng dấu gạch ngang
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        // Loại bỏ dấu gạch ngang thừa
        $slug = trim($slug, '-');

        // Kiểm tra trùng lặp và thêm số nếu cần
        $originalSlug = $slug;
        $counter = 1;
        while ($this->slugExists($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    // Bỏ dấu tiếng Việt
    private function removeVietnameseTones($str) {
        $vietnamese = array(
            'à', 'á', 'ả', 'ã', 'ạ', 'ă', 'ằ', 'ắ', 'ẳ', 'ẵ', 'ặ',
            'â', 'ầ', 'ấ', 'ẩ', 'ẫ', 'ậ',
            'đ',
            'è', 'é', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ề', 'ế', 'ể', 'ễ', 'ệ',
            'ì', 'í', 'ỉ', 'ĩ', 'ị',
            'ò', 'ó', 'ỏ', 'õ', 'ọ', 'ô', 'ồ', 'ố', 'ổ', 'ỗ', 'ộ',
            'ơ', 'ờ', 'ớ', 'ở', 'ỡ', 'ợ',
            'ù', 'ú', 'ủ', 'ũ', 'ụ', 'ư', 'ừ', 'ứ', 'ử', 'ữ', 'ự',
            'ỳ', 'ý', 'ỷ', 'ỹ', 'ỵ'
        );

        $latin = array(
            'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a',
            'a', 'a', 'a', 'a', 'a', 'a',
            'd',
            'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e',
            'i', 'i', 'i', 'i', 'i',
            'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o',
            'o', 'o', 'o', 'o', 'o', 'o',
            'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u',
            'y', 'y', 'y', 'y', 'y'
        );

        return str_replace($vietnamese, $latin, $str);
    }

    // Kiểm tra slug có tồn tại không
    private function slugExists($slug) {
        $sql = "SELECT id FROM blogs WHERE slug = ? LIMIT 1";
        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch() !== false;
    }

    // Lấy bài viết published cho trang chủ
    public function getLatestPublished($limit = 3) {
        return $this->getAll('published', $limit);
    }
}