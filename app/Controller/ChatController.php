<?php
// app/Controller/ChatController.php
require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/AIService.php';
// Không cần require Database.php ở đây vì Product.php đã require rồi

class ChatController {
    
    // Bỏ hàm __construct vì Product Model tự lo việc kết nối DB rồi

    public function chat() {
        header('Content-Type: application/json');

        // 1. Nhận dữ liệu
        $input = json_decode(file_get_contents('php://input'), true);
        $message = $input['message'] ?? '';

        if (!$message) {
            echo json_encode(['reply' => 'TechNest xin chào! Bạn cần hỗ trợ gì không?']);
            return;
        }

        // 2. Gọi Model để lấy thông tin sản phẩm
        // Khi new Product(), nó sẽ tự chạy __construct và kết nối DB
        $productModel = new Product(); 
        $context = $productModel->searchForAI($message);

        // 3. Gọi AI Service
        $aiService = new AIService();
        $reply = $aiService->askAI($message, $context);

        // 4. Trả kết quả
        echo json_encode(['reply' => $reply]);
    }
}

// Xử lý request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new ChatController();
    $controller->chat();
}
?>