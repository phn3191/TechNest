<?php
include_once "app/Model/Category.php";
include_once "app/Model/Product.php";
include_once "app/Model/Order.php"; // Chắc chắn đã include model Order mới
require_once 'app/Model/User.php';
require_once 'app/Model/review.php';
require_once 'app/Model/Blog.php';
ob_start();

class AdminController {
    public $db;
    public $danhmuc;
    public $sanpham;
    public $userModel; // Thêm property userModel
public $orderModel;

    public function __construct() {
        $this->danhmuc = new category();
        $this->sanpham = new product();
        $this->userModel = new User(); // Khởi tạo User model
          $this -> orderModel = new Order();// Khởi tạo User model
    }
    public function update_statusreview() {
         if (ob_get_length()) ob_clean();
        $reviewModel = new Review();
       if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'update_status') {
        $id = $_POST['review_id'];
        $newStatus = $_POST['status']; // Nhận trực tiếp 0 hoặc 1 từ JS
        
        $reviewModel->updateReviewStatus($id, $newStatus);
        
        // Trả về JSON
        if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['success' => true]);
            exit;
        }
    }
}

    }
public function quanlyreview() {
        include 'app/Views/admin/quanlyreview.php';
    }
    public function adminheader() {
        include 'app/Views/admin/admin_header.php';
    }

    // --- QUẢN LÝ ĐƠN HÀNG (Order Management) ---
    public function order() {
        // 1. Khởi tạo Model Order
   

        // 3. Gửi dữ liệu sang View để xử lý hiển thị
        include 'app/Views/admin/quanlyorder.php';
    }

    // --- API CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG (AJAX) ---
    public function update_bill_status() {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        $orderModel = new Order();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $billId = $_POST['bill_id'] ?? null;
            $newStatus = $_POST['new_status'] ?? null;

            if (empty($billId) || empty($newStatus)) {
                echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu.']);
                exit;
            }

            // Gọi Model cập nhật
            $rowsAffected = $orderModel->updateBillStatus($billId, $newStatus);

            if ($rowsAffected !== false) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật thành công.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Lỗi Database.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Sai method.']);
        }
        exit;
    }

    // --- CÁC HÀM KHÁC GIỮ NGUYÊN ---
    public function addproduct() {
        $categories = $this->danhmuc->getalldanhmuc();
        if (isset($_POST['addproduct']) && $_POST['addproduct']) {
            $name = $_POST['name'];
            $category_id = $_POST['category_id'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $status = "còn hàng";
            $brand = "";

            $images = [];
            $uploadDir = "upload/product/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            if (!empty($_FILES['images']['name'][0])) {
                foreach ($_FILES['images']['name'] as $i => $fileName) {
                    if ($_FILES['images']['error'][$i] == 0) {
                        $tmp = $_FILES['images']['tmp_name'][$i];
                        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                        $newName = uniqid("img_") . "." . $ext;
                        if (move_uploaded_file($tmp, $uploadDir . $newName)) {
                            $images[] = [
                                "img_url" => $uploadDir . $newName,
                                "type" => "product",
                                "is_main" => $i == 0 ? 1 : 0
                            ];
                        }
                    }
                }
            }
            $result = $this->sanpham->addProduct($name, $price, $description, $status, $brand, $category_id, $images);
            if ($result) {
                header("Location: admin.php?page=quanlyproduct");
                exit;
            } else {
                echo "<script>alert('Lỗi thêm sản phẩm');</script>";
            }
        }
        include 'app/Views/admin/addproduct.php';
    }

    public function quanlyproduct() {
    $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($page < 1) $page = 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $total_records = $this->sanpham->countAll();
        $total_pages = ceil($total_records / $limit);
        $dssp = $this->sanpham->getProducts($limit, $offset);

        include 'app/Views/admin/quanlyproduct.php';
    }

    public function ajax_update_product_active() {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $active = $_POST['active'] ?? null;
            if ($id !== null && $active !== null) {
                $this->sanpham->updateActive($id, $active);
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
        exit;
    }



     public function dashboard() {
        // Khởi tạo Model
        if (!isset($this->orderModel)) {
            $this->orderModel = new Order();
        }

        // 1. Lấy thống kê
        $stats = $this->orderModel->getDashboardStats();

        // 2. Lấy top sản phẩm
        $topProducts = $this->orderModel->getTopSellingProducts();

        // 3. Lấy đơn hàng mới
        $recentOrders = $this->orderModel->getRecentOrders();

        // 4. Xử lý dữ liệu biểu đồ
        $chartData = $this->orderModel->getRevenueChartData();
        $labels = [];
        $values = [];

        foreach ($chartData as $item) {
            $labels[] = date('d/m', strtotime($item['date'])); // Format ngày: 12/12
            $values[] = $item['total'] / 1000000; // Đổi sang đơn vị Triệu
        }

        // Truyền dữ liệu sang View
        $chartLabelsJSON = json_encode($labels);
        $chartValuesJSON = json_encode($values);

        include 'app/Views/admin/dashboard.php';
    }

    public function setting() {
        include 'app/Views/admin/setting.php';
    }

    public function quanlydanhmuc() {
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($page < 1) $page = 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;
        $total_records = $this->danhmuc->countAll();
        $total_pages = ceil($total_records / $limit);
        $dsdm = $this->danhmuc->getalldanhmuc($limit, $offset);
        include 'app/Views/admin/quanlydanhmuc.php';
    }

    public function ajax_update_category_status() {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $status = $_POST['status'] ?? null;
            if ($id !== null && $status !== null) {
                $this->danhmuc->updateStatus($id, $status);
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
        exit;
    }

    public function addcategory() {
        if (isset($_POST['addcat']) && $_POST['addcat']) {
            $name = $_POST['catname'];
            $img = $_FILES['catimage']['name'];
            $this->danhmuc->addcategory($name, $img);
            header("Location: admin.php?page=quanlydanhmuc");
        }
        include 'app/Views/admin/addcategory.php';
    }

    public function updatedanhmuc() {
        $categories = $this->danhmuc->getalldanhmuc();
        $id = $_GET['idedit'];
        if(isset($id) && $id && isset($_POST['editcat']) && $_POST['editcat']) {
            $name = $_POST['catname'];
            $img = $_FILES['catimage']['name'];
            $this->danhmuc->updatedanhmuc($id, $name, $img);

            if (isset($_FILES["img"]) && $_FILES["img"]["error"] === 0) {
                move_uploaded_file($_FILES["img"]["tmp_name"], "upload/img/" . basename($_FILES["img"]["name"]));
            }
            header("Location: admin.php?page=quanlydanhmuc");
        }
        include 'app/Views/admin/updatecategory.php';
    }

    public function updateproduct() {
        $id = $_GET['idedit'] ?? null;
        $modelProduct = new Product();
        $categories = $this->danhmuc->getalldanhmuc();
        $product = $id ? $modelProduct->getProductById($id) : null;

        if ($id && isset($_POST['editproduct'])) {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $status = $_POST['status'];
            $brand = $_POST['brand'];
            $category_id = $_POST['category_id'];

            $images = [];
            $uploadDir = "upload/product/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            if (!empty($_FILES['images']['name'][0])) {
                foreach ($_FILES['images']['name'] as $i => $fileName) {
                    if ($_FILES['images']['error'][$i] == 0) {
                        $tmp = $_FILES['images']['tmp_name'][$i];
                        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                        $newName = uniqid("img_") . "." . $ext;
                        if (move_uploaded_file($tmp, $uploadDir . $newName)) {
                            $images[] = ["img_url" => $uploadDir . $newName, "type" => "product", "is_main" => $i == 0 ? 1 : 0];
                        }
                    }
                }
            }
            $this->sanpham->updateProduct($id, $name, $price, $description, $status, $brand, $category_id, $images);
            header("Location: admin.php?page=quanlyproduct");
            exit;
        }
        if (isset($_GET['idedit'])) {
            $sp_edit = $modelProduct->getProductById($_GET['idedit']);
        }
        include 'app/Views/admin/updateproduct.php';
    }

    // --- QUẢN LÝ USER (User Management) ---
    public function quanlyuser() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $allUser = $this->userModel->getAll();

        // Xử lý xóa nhanh nếu có tham số id trên URL
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->userModel->deleteUser($id);
            header("Location: ?page=quanlyuser");
            exit();
        }
        include 'app/Views/admin/quanlyuser.php';
    }

    // --- API: UPDATE USER STATUS (Cho file quanlyuser.php) ---
    public function ajax_update_user_status() {
        // Clear buffer để trả về JSON sạch
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $status = $_POST['status'] ?? null;

            if ($id !== null && $status !== null) {
                // Gọi model update
                $result = $this->userModel->updateStatus($id, $status);

                // Trả về kết quả
                echo json_encode(['success' => true, 'message' => 'Cập nhật thành công']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu id hoặc status']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Sai phương thức request']);
        }
        exit;
    }

    public function addUser() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            ob_clean();
            $username = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $phone = $_POST['phone'] ?? ''; // Lấy phone từ form
            $role = $_POST['role'] ?? 'user';
            $avatarPath = null;

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $targetDir = "upload/users/";
                if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
                $fileName = time() . "_" . basename($_FILES["avatar"]["name"]);
                if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetDir . $fileName)) {
                    $avatarPath = $fileName;
                }
            }

            if ($this->userModel->checkEmail($email)) {
                echo "exist"; exit();
            }

            // Gọi hàm addUser với đầy đủ tham số (bao gồm phone)
            $isCreated = $this->userModel->addUser($username, $email, $password, $phone, $avatarPath, $role, 1);
            echo $isCreated ? "success" : "error";
            exit();
        }
        include 'app/Views/admin/add_user.php';
    }

    public function editUser() {
        $id = $_GET['id'] ?? null;
        if (!$id) { echo "<script>alert('Thiếu ID'); location.href='?page=quanlyuser';</script>"; exit; }

        $user = $this->userModel->getOne($id);
        if (!$user) { echo "<script>alert('Không thấy User'); location.href='?page=quanlyuser';</script>"; exit; }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            ob_clean();
            $name = $_POST['name'];
            $email = $_POST['email'];
            $role = $_POST['role'];
            $password = !empty($_POST['password']) ? $_POST['password'] : $user['password'];
            $avatarPath = $_POST['old_avatar'];

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $targetDir = "upload/users/";
                $fileName = time() . "_" . basename($_FILES["avatar"]["name"]);
                if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $targetDir . $fileName)) {
                    $avatarPath = $fileName;
                }
            }
            $isUpdated = $this->userModel->updateUser($id, $name, $email, $password, $avatarPath, $role);
            echo $isUpdated ? "success" : "error";
            exit;
        }
        include 'app/Views/admin/edit_user.php';
    }
        public function blogList() {
        $blogModel = new Blog();
        $all = $blogModel->getAll();
        include 'app/Views/admin/blog_list.php';
    }

    public function blogAdd() {
        $blogModel = new Blog();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $slug = $_POST['slug'] ?? '';
            $content = $_POST['content'] ?? '';
            $status = $_POST['status'] ?? 'draft';

            // handle image upload
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $targetDir = 'upload/blog/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                $fn = time() . '_' . basename($_FILES['image']['name']);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $fn)) {
                    $imagePath = $targetDir . $fn;
                }
            }

            $blogModel->add($title, $slug, $content, $imagePath, $status);
            header('Location: admin.php?page=blogList');
            exit();
        }
        include 'app/Views/admin/blog_add.php';
    }

    public function blogEdit() {
        $blogModel = new Blog();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: admin.php?page=blog_list');
            exit();
        }
        $post = $blogModel->getById($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $slug = $_POST['slug'] ?? '';
            $content = $_POST['content'] ?? '';
            $status = $_POST['status'] ?? 'draft';

            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $targetDir = 'upload/blog/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                $fn = time() . '_' . basename($_FILES['image']['name']);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $fn)) {
                    $imagePath = $targetDir . $fn;
                }
            }

            $blogModel->update($id, $title, $slug, $content, $imagePath, $status);
            header('Location: admin.php?page=blogList');
            exit();
        }
        include 'app/Views/admin/blog_edit.php';
    }

    public function blogDelete() {
        $blogModel = new Blog();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $blogModel->delete($id);
        }
        header('Location: admin.php?page=blogList');
        exit();
    }
}
?>