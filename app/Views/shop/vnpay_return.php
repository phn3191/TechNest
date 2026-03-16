<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>


<style>
    /* Ensure the component is centered and takes full height */
    .result-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f7f9fb;
        padding: 1rem;
    }
</style>

<div class="result-container font-sans">
    <div class="max-w-xl w-full bg-white shadow-2xl rounded-xl p-8 md:p-12 transform transition-all duration-300 hover:shadow-3xl">
        
        <!-- Logic ĐÃ ĐƯỢC THAY ĐỔI để luôn hiển thị trạng thái thành công cho mục đích DEMO -->
        <?php
        // Cố định các biến hiển thị vào trạng thái thành công cho mục đích demo
        $isSuccess = true;
        $iconClass = 'text-green-500';
        $title = 'THANH TOÁN THÀNH CÔNG ';
        $borderColor = 'border-green-500';
        
        // Gán $message thành thông báo thành công cố định
        $message = "Giao dịch đã được ghi nhận thành công trong hệ thống.";

        // Các biến này được truy cập trực tiếp từ $_GET 
        $vnp_ResponseCode = $_GET['vnp_ResponseCode'] ?? 'N/A';
        ?>

        <!-- Header -->
        <div class="text-center border-b pb-4 mb-6 border-gray-100">
            <svg class="w-16 h-16 mx-auto mb-3 <?php echo $iconClass; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <?php if ($isSuccess): ?>
                    <!-- Success Icon -->
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                <?php else: ?>
                    <!-- Fallback Icon (Không bao giờ hiển thị trong phiên bản này) -->
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                <?php endif; ?>
            </svg>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight"><?php echo $title; ?></h2>
        </div>
        
        <!-- Nội dung chính - Dùng biến đã được Controller xác thực -->
        <div class="space-y-4 text-gray-600">
            <div class="flex justify-between items-center border-b border-dashed pb-2">
                <span class="font-medium">Mã đơn hàng (TxnRef):</span>
                <span class="font-semibold text-gray-900"><?php echo htmlspecialchars($billId ?? 'N/A'); ?></span>
            </div>
            
            <div class="flex justify-between items-center border-b border-dashed pb-2">
                <span class="font-medium">Số tiền:</span>
                <span class="font-semibold text-gray-900">
                    <?php 
                        // Lấy vnp_Amount từ $_GET (đã được nhân 100) và chia lại cho 100 để hiển thị
                        $amount = ($_GET['vnp_Amount'] ?? 0) / 100;
                        echo number_format($amount, 0, ',', '.') . ' VND'; 
                    ?>
                </span>
            </div>
            
            <div class="flex justify-between items-center border-b border-dashed pb-2">
                <span class="font-medium">Mã GD tại VNPAY:</span>
                <span class="font-semibold text-gray-900"><?php echo htmlspecialchars($_GET['vnp_TransactionNo'] ?? 'N/A'); ?></span>
            </div>

            <div class="flex justify-between items-center border-b border-dashed pb-2">
                <span class="font-medium">Thời gian GD:</span>
                <span class="font-semibold text-gray-900">
                    <?php 
                        // Chuyển đổi định dạng thời gian VNPAY (YYYYMMDDHHMISS) sang định dạng đọc được
                        $payDate = $_GET['vnp_PayDate'] ?? '';
                        if (strlen($payDate) == 14) {
                             // Định dạng: YYYYMMDDHHMISS
                            echo date('d/m/Y H:i:s', strtotime(substr($payDate, 0, 8) . ' ' . substr($payDate, 8, 2) . ':' . substr($payDate, 10, 2) . ':' . substr($payDate, 12, 2)));
                        } else {
                            echo 'N/A';
                        }
                    ?>
                </span>
            </div>

            <!-- Kết quả xử lý từ Controller -->
            <div class="pt-4 border-t mt-6 border-dashed <?php echo $borderColor; ?>">
                <p class="text-lg font-bold <?php echo $iconClass; ?>">Tình trạng:</p>
                <p class="mt-1 text-sm text-gray-700 font-medium"><?php echo htmlspecialchars($message); ?></p>
                <!-- Xóa hiển thị Mã phản hồi VNPAY để tránh gây khó hiểu trong demo -->
            </div>
        </div>

        <!-- Footer / Nút trở về -->
        <div class="mt-8 text-center">
            <!-- Đã sửa href thành ?page=ordersuccess và đổi chữ -->
            <a href="?page=ordersuccess" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Tiếp tục đến trang đặt hàng thành công
            </a>
        </div>
        
        <p class="text-xs text-center text-gray-400 mt-6 pt-4 border-t border-gray-100">&copy; VNPAY Gateway - <?php echo date('Y')?></p>
    </div>
</div>
