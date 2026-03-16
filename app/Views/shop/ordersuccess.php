<?php
// 1. Khởi động session
if (session_status() === PHP_SESSION_NONE) session_start();

// 2. Kiểm tra xem có ID đơn hàng mới nhất không
if (!isset($_SESSION['latest_bill_id'])) {
    // Nếu không có, quay về trang chủ
    echo "<script>window.location.href = '?page=home';</script>";
    exit();
}

$billId = $_SESSION['latest_bill_id'];

// --- LẤY THÔNG TIN KHÁCH TỪ SESSION ---
$orderInfo = $_SESSION['latest_order_info'] ?? null;
$receiverName = $orderInfo['fullname'] ?? 'Khách hàng';
$receiverPhone = $orderInfo['phone'] ?? '';
$receiverAddress = $orderInfo['address'] ?? '';

// 3. Gọi Model để lấy dữ liệu hóa đơn từ DB
include_once "app/Model/Order.php";
$orderModel = new Order();

// Lấy thông tin Bill
$bill = $orderModel->getBillById($billId);
$details = $orderModel->getBillDetails($billId);

if (!$bill) {
    echo "Lỗi: Không tìm thấy thông tin đơn hàng trong CSDL.";
    exit();
}

// Nếu session không có note riêng, dùng note trong DB
$receiverNote = $orderInfo['note'] ?? $bill['note'];

// 4. Xử lý màu sắc trạng thái
$statusColor = 'bg-yellow-100 text-yellow-700 border-yellow-200';
$statusText = 'Đang chờ xử lý';

if ($bill['status'] == 'confirmed') {
    $statusColor = 'bg-blue-100 text-blue-700 border-blue-200';
    $statusText = 'Đã xác nhận';
} elseif ($bill['status'] == 'completed') {
    $statusColor = 'bg-green-100 text-green-700 border-green-200';
    $statusText = 'Hoàn thành';
} elseif ($bill['status'] == 'cancelled') {
    $statusColor = 'bg-red-100 text-red-700 border-red-200';
    $statusText = 'Đã hủy';
}
?>

<main class="w-full bg-gray-50 dark:bg-gray-900 min-h-screen py-10 px-4 flex justify-center">
    <div class="bg-white dark:bg-gray-800 w-full max-w-3xl rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">

        <div class="bg-green-600 p-6 text-center text-white">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                <span class="material-symbols-outlined text-4xl">check_circle</span>
            </div>
            <h1 class="text-2xl font-black uppercase tracking-wide">Đặt Hàng Thành Công!</h1>
            <p class="opacity-90 text-sm">Cảm ơn bạn đã mua sắm. Dưới đây là chi tiết đơn hàng của bạn.</p>
        </div>

        <div class="p-6 md:p-8">

            <?php if (isset($_SESSION['new_account_created']) && $_SESSION['new_account_created'] === true): ?>
                <div class="mb-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="material-symbols-outlined text-blue-500">info</span>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg leading-6 font-bold text-blue-800">
                                Chúng tôi đã tạo tài khoản cho bạn!
                            </h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p class="mb-2">Để thuận tiện cho việc theo dõi đơn hàng và tích điểm, hệ thống đã tự động tạo tài khoản với số điện thoại của bạn.</p>
                                
                                <div class="bg-white p-4 rounded-lg border border-blue-200 inline-block shadow-sm">
                                    <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-gray-700">
                                        <span class="font-medium">Tài khoản:</span>
                                        <span class="font-bold text-black"><?= htmlspecialchars($receiverPhone) ?></span>
                                        
                                        <span class="font-medium">Mật khẩu:</span>
                                        <span class="font-black text-red-600 text-lg tracking-widest">
                                            <?= $_SESSION['new_account_password'] ?? '******' ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <p class="mt-2 text-xs text-gray-500 italic">
                                    * Vui lòng chụp lại màn hình hoặc ghi nhớ mật khẩu để đăng nhập lần sau.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    // Xóa Session sau khi đã hiển thị để F5 không hiện lại
                    unset($_SESSION['new_account_created']);
                    unset($_SESSION['new_account_password']);
                ?>
            <?php endif; ?>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 pb-6 border-b border-gray-100 dark:border-gray-700 gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Mã đơn hàng</p>
                    <p class="text-2xl font-black text-gray-800 dark:text-white">#TN-<?= $bill['id'] ?></p>
                </div>

                <div class="text-left md:text-right">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Trạng thái đơn hàng</p>
                    <span class="inline-block px-4 py-1 rounded-full text-sm font-bold border <?= $statusColor ?>">
                        <?= $statusText ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gray-50 dark:bg-gray-700/30 p-5 rounded-xl border border-gray-100 dark:border-gray-600">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-xl">person_pin</span>
                        Thông tin người nhận
                    </h3>

                    <div class="text-sm text-gray-600 dark:text-gray-300 space-y-3">
                        <div class="flex flex-col">
                            <span class="text-gray-500 text-xs uppercase">Họ và tên:</span>
                            <span class="font-bold text-gray-800 dark:text-white text-base"><?= htmlspecialchars($receiverName) ?></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-gray-500 text-xs uppercase">Số điện thoại:</span>
                            <span class="font-bold text-gray-800 dark:text-white"><?= htmlspecialchars($receiverPhone) ?></span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-gray-500 text-xs uppercase">Địa chỉ:</span>
                            <span class="font-medium text-gray-800 dark:text-white"><?= htmlspecialchars($receiverAddress) ?></span>
                        </div>
                        <?php if(!empty($receiverNote) && $receiverNote !== $bill['note']): ?>
                        <div class="flex flex-col pt-2 border-t border-gray-200 dark:border-gray-600">
                            <span class="text-gray-500 text-xs uppercase">Ghi chú:</span>
                            <span class="italic"><?= htmlspecialchars($receiverNote) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700/30 p-5 rounded-xl border border-gray-100 dark:border-gray-600">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-xl">schedule</span>
                        Thời gian & Thanh toán
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Ngày đặt:</span>
                            <span class="font-medium dark:text-white"><?= date('d/m/Y', strtotime($bill['create_at'])) ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Giờ đặt:</span>
                            <span class="font-medium dark:text-white"><?= date('H:i:s', strtotime($bill['create_at'])) ?></span>
                        </div>
                        <div class="flex justify-between text-sm items-center pt-2 border-t border-gray-200 dark:border-gray-600">
                            <span class="text-gray-500">Phương thức:</span>
                            <span class="font-bold text-primary uppercase"><?= $bill['payment_method'] ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="font-bold text-lg text-gray-800 dark:text-white mb-4">Chi tiết sản phẩm</h3>
            <div class="border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden mb-8">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 text-xs uppercase">
                        <tr>
                            <th class="p-4">Sản phẩm</th>
                            <th class="p-4 text-center">SL</th>
                            <th class="p-4 text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        <?php if (!empty($details)): ?>
                            <?php foreach ($details as $item): ?>
                            <tr>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded bg-gray-100 flex-shrink-0 overflow-hidden">
                                            <img src="upload/sp/<?= htmlspecialchars($item['image']) ?>" class="w-full h-full object-cover" onerror="this.src='upload/product/default.png'">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-gray-800 dark:text-white line-clamp-1"><?= htmlspecialchars($item['name']) ?></p>
                                            <p class="text-xs text-gray-500"><?= number_format($item['currentPrice'], 0, ',', '.') ?> đ</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-center font-medium text-sm">x<?= $item['quantity'] ?></td>
                                <td class="p-4 text-right font-bold text-sm text-gray-800 dark:text-white">
                                    <?= number_format($item['currentPrice'] * $item['quantity'], 0, ',', '.') ?> đ
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="p-4 text-center">Không có sản phẩm nào</td></tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <td colspan="2" class="p-4 text-right text-gray-500 font-medium">Tổng thanh toán:</td>
                            <td class="p-4 text-right">
                                <span class="text-xl font-black text-red-600">
                                    <?= number_format($bill['total_money'], 0, ',', '.') ?> đ
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="?page=home" class="flex items-center justify-center gap-2 w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-white font-bold py-3 rounded-lg hover:bg-gray-200 transition-colors">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    Tiếp tục mua sắm
                </a>

                <button onclick="window.print()" class="flex items-center justify-center gap-2 w-full bg-primary text-gray-900 font-bold py-3 rounded-lg hover:bg-yellow-400 transition-colors">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Lưu phiếu xác nhận
                </button>
            </div>
        </div>
    </div>
</main>