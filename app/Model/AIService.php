<?php
// app/Model/AIService.php
require_once __DIR__ . '/../../vendor/autoload.php';
use GuzzleHttp\Client;
use Dotenv\Dotenv;

class AIService {
    private $client;
    private $apiKey;
    
    // Danh sách các model để bạn thay đổi nếu lỗi
    // 1. 'gemini-1.5-flash' (Nhanh, miễn phí, khuyên dùng)
    // 2. 'gemini-1.5-pro' (Thông minh hơn, nhưng chậm hơn)
    // 3. 'gemini-1.0-pro' (Phiên bản cũ của gemini-pro)
    private $model = 'gemini-2.5-flash'; 

    public function __construct() {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../'); 
        $dotenv->load();

        // Lấy Key từ file .env (Nhớ cập nhật KEY MỚI sau khi xóa key cũ bị lộ)
        $this->apiKey = $_ENV['GEMINI_API_KEY']; 
        
        $this->client = new Client([
            'timeout'  => 30.0,
            'verify'   => false, // Tạm thời tắt kiểm tra SSL để tránh lỗi trên Localhost
        ]);
    }

    public function askAI($userMessage, $productContext) {
        $finalPrompt = "Bạn là nhân viên tư vấn TechNest. Hãy trả lời ngắn gọn, thân thiện dựa trên dữ liệu sau:\n" . 
                       $productContext . 
                       "\n\nCâu hỏi: " . $userMessage;

        // URL chuẩn cho phiên bản mới nhất
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key=" . $this->apiKey;

        try {
            $response = $this->client->post($url, [
                'headers' => ['Content-Type' => 'application/json'],
                'json' => [
                    "contents" => [
                        [
                            "parts" => [
                                ["text" => $finalPrompt]
                            ]
                        ]
                    ]
                ]
            ]);

            $body = json_decode($response->getBody(), true);
            
            // Lấy nội dung trả về
            if (isset($body['candidates'][0]['content']['parts'][0]['text'])) {
                return $body['candidates'][0]['content']['parts'][0]['text'];
            } else {
                return "AI không phản hồi đúng định dạng. (Kiểm tra lại Key hoặc hạn ngạch)";
            }

        } catch (\Exception $e) {
            // Log lỗi ra để debug nhưng trả về câu thông báo thân thiện
            error_log("AI Error: " . $e->getMessage()); 
            
            // Kiểm tra lỗi 404 cụ thể để hướng dẫn
            if (strpos($e->getMessage(), '404 Not Found') !== false) {
                return "Lỗi cấu hình Model AI (404). Vui lòng kiểm tra lại tên Model trong code.";
            }
            
            return "Xin lỗi, hệ thống đang bận. Vui lòng thử lại sau.";
        }
    }
}
?>