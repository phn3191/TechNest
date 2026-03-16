<?php
include_once "Database.php";
class Product {
    public $db;
    public function __construct() {
        $this->db = new Database("localhost", "technest5", "root", "");
        $this->db->connect();
    }

    // 1. [SỬA] Hàm lấy sản phẩm có Phân trang
    public function getProducts($limit = null, $offset = null)
    {
        $sql = "SELECT p.id, p.name, p.price, p.sale, p.description, p.status, p.active, p.brand, p.category_id,
                c.name AS category_name,
                pi.img_url AS main_image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN productImages pi ON p.id = pi.product_id AND pi.is_main = 1
                ORDER BY p.id DESC";
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT $offset, $limit";
        }
        return $this->db->getall($sql);
    }
  public function getFlashSaleProducts() {
        $sql = "SELECT p.id, p.name, p.price, p.sale, p.rating, p.rating_count, pi.img_url AS main_image FROM products p LEFT JOIN productImages pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.active = 1 AND p.sale > 0 ORDER BY p.sale DESC";
        return $this->db->getall($sql);
    }
    // 2. [MỚI] Hàm đếm tổng số sản phẩm (để tính số trang)
    public function countAll() {
        $sql = "SELECT COUNT(*) as total FROM products";
        $result = $this->db->getall($sql);
        return $result[0]['total'] ?? 0;
    }

    // 3. [MỚI] Hàm cập nhật trạng thái Active (AJAX)
    public function updateActive($id, $active) {
        $sql = "UPDATE products SET active = '{$active}' WHERE id = '{$id}'";
        return $this->db->action($sql);
    }

    // ... (Giữ nguyên các hàm addProduct, updateProduct, getProductDetail, filterProducts cũ của bạn) ...
    public function addProduct($name, $price, $description, $status, $brand, $category_id, $images) {
        // Lưu ý: Khi thêm mới, mặc định active = 1 (đã set trong DB)
        $sql = "INSERT INTO products (name, price, description, status, brand, category_id) VALUES ('$name', $price, '$description', '$status', '$brand', $category_id)";
        $this->db->action($sql);
        $productId = $this->db->connect->lastInsertId();
        foreach ($images as $img) {
            $sqlImg = "INSERT INTO productImages (product_id, variant_id, img_url, type, is_main) VALUES ($productId, NULL, '{$img['img_url']}', '{$img['type']}', {$img['is_main']})";
            $this->db->action($sqlImg);
        }
        return $productId;
    }

    public function updateProduct($id, $name, $price, $description, $status, $brand, $category_id, $images = []) {
        $sql = "UPDATE products SET name = '{$name}', price = {$price}, description = '{$description}', status = '{$status}', brand = '{$brand}', category_id = {$category_id} WHERE id = {$id}";
        $this->db->action($sql);
        if (!empty($images)) {
            $this->db->action("DELETE FROM productImages WHERE product_id = {$id}");
            foreach ($images as $img) {
                $sqlImg = "INSERT INTO productImages (product_id, variant_id, img_url, type, is_main) VALUES ({$id}, NULL, '{$img['img_url']}', '{$img['type']}', {$img['is_main']})";
                $this->db->action($sqlImg);
            }
        }
        return $id;
    }

      public function getProductDetail($id) {
        $sql = "
            SELECT
                p.id, p.name, p.price, p.sale, p.rating, p.rating_count,
                p.description AS mota, p.status, p.active, p.brand, p.category_id,
                c.name AS category_name,
                v.id AS variant_id, v.option AS variant_option, v.quantity AS variant_quantity,
                pi.img_url, pi.is_main, pi.variant_id AS img_variant_id
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN productvariants v ON p.id = v.Product_id
            LEFT JOIN productimages pi ON p.id = pi.product_id
            WHERE p.id = :id
        ";
        // Sử dụng hàm All của Database class để lấy nhiều dòng (vì 1 sp có thể nhiều ảnh/variant)
        return $this->db->All($sql, ['id' => $id]);
    }

    // ... Giữ nguyên các hàm còn lại (filterProducts, getAllBrands, getMaxPrice, getRelatedProducts, getProductById, searchProducts, laySanPhamTrangChu) ...
    // Lưu ý: Hàm laySanPhamTrangChu nên sửa WHERE c.status = 1 AND p.active = 1 để ẩn sản phẩm khi tắt

 public function laySanPhamTrangChu() {
        $sql = "SELECT p.id, p.name, p.price, p.sale, p.rating, p.rating_count, p.description, p.status, p.brand, p.category_id, c.name AS category_name, pi.img_url AS main_image FROM products p INNER JOIN categories c ON p.category_id = c.id LEFT JOIN productImages pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE c.status = 1 AND p.active = 1 ORDER BY p.id DESC LIMIT 8";
        return $this->db->getall($sql);
    }
    // ... (Giữ phần còn lại) ...
    public function filterProducts($brands = [], $category_id = null, $minPrice = null, $maxPrice = null) {
        // Code cũ giữ nguyên
        $brands = is_array($brands) ? $brands : [$brands];
        $sql = "SELECT p.id, p.name, p.price, p.description, p.status, p.brand, p.category_id, c.name AS category_name, pi.img_url AS main_image FROM products p LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN productImages pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE 1";
        $params = [];
        if (!empty($brands)) { $placeholders = implode(',', array_fill(0, count($brands), '?')); $sql .= " AND p.brand IN ($placeholders)"; $params = array_merge($params, $brands); }
        if (!empty($category_id)) { $sql .= " AND p.category_id = ?"; $params[] = $category_id; }
        if ($minPrice !== null) { $sql .= " AND p.price >= ?"; $params[] = $minPrice; }
        if ($maxPrice !== null) { $sql .= " AND p.price <= ?"; $params[] = $maxPrice; }
        $sql .= " ORDER BY p.id DESC";
        $stmt = $this->db->connect->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getAllBrands() { $sql = "SELECT DISTINCT brand FROM products ORDER BY brand ASC"; return $this->db->getall($sql); }
    public function getMaxPrice() { $sql = "SELECT MAX(price) AS max_price FROM products"; $stmt = $this->db->connect->prepare($sql); $stmt->execute(); $row = $stmt->fetch(PDO::FETCH_ASSOC); return $row['max_price'] ?? 0; }
    public function getRelatedProducts($category_id, $currentProductId, $limit = 4) { $sql = "SELECT p.id, p.name, p.price, p.brand, pi.img_url AS main_image FROM products p LEFT JOIN productImages pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.category_id = ? AND p.id != ? ORDER BY p.id DESC LIMIT $limit"; $stmt = $this->db->connect->prepare($sql); $stmt->execute([$category_id, $currentProductId]); return $stmt->fetchAll(PDO::FETCH_ASSOC); }
    public function getProductById($id) { $sql = "SELECT p.id, p.name, p.price, p.description, p.status, p.brand, p.category_id, COALESCE(c.name, '') AS category_name, COALESCE(pi.img_url, '') AS main_image FROM products p LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN productImages pi ON pi.product_id = p.id AND pi.is_main = 1 WHERE p.id = ? LIMIT 1"; $stmt = $this->db->connect->prepare($sql); $stmt->execute([$id]); return $stmt->fetch(PDO::FETCH_ASSOC); }
    public function searchProducts($keyword) { $sql = "SELECT p.*, pi.img_url AS main_image FROM products p LEFT JOIN productImages pi ON p.id = pi.product_id AND pi.is_main = 1 WHERE p.name LIKE ? ORDER BY p.id DESC"; $searchTerm = "%" . $keyword . "%"; return $this->db->All($sql, [$searchTerm]); }
  
    // --- CODE CHUẨN THEO DATABASE TECHNEST10 ---
    
  public function searchForAI($keyword) {
        // NGHIỆP VỤ 1: Tìm kiếm thông minh (Smart Search)
        // Kết hợp tìm trong Tên SP, Mô tả SP VÀ Tên Danh Mục
        // Ví dụ: Khách gõ "Chuột", SQL sẽ tìm trong bảng Categories thấy "Bàn Phím - Chuột" -> Lấy ra Logitech, Razer...
        
        $sql = "SELECT p.name, p.price, p.sale, p.description, p.status, c.name as category_name 
                FROM products p
                LEFT JOIN categories c ON p.Category_id = c.id
                WHERE (p.name LIKE :keyword 
                    OR p.description LIKE :keyword 
                    OR c.name LIKE :keyword) 
                AND p.active = 1 
                LIMIT 6"; // Tăng limit lên một chút để AI có nhiều lựa chọn
        
        $stmt = $this->db->connect->prepare($sql); 
        $searchTerm = "%" . $keyword . "%";
        $stmt->bindParam(':keyword', $searchTerm);
        $stmt->execute();
        
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($products)) return "";
        
        $context = "Dữ liệu tìm thấy trong kho:\n";
        foreach ($products as $p) {
            // Xử lý giá
            $finalPrice = $p['price'] * (1 - $p['sale'] / 100);
            $priceStr = number_format($finalPrice, 0, ',', '.') . " VNĐ";
            
            // NGHIỆP VỤ 2: Cung cấp thông tin Danh mục cho AI biết
            $context .= "- Loại: {$p['category_name']} | Tên: {$p['name']} | Giá: {$priceStr} | Mô tả: " . substr(strip_tags($p['description']), 0, 100) . "...\n";
        }
        
        return $context;
    }
    // --- KẾT THÚC BỔ SUNG ---
}
?>