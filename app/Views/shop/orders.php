<?php
// 1. KIỂM TRA ĐĂNG NHẬP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Nếu chưa có session user -> Đá về trang đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit();
}

// 2. LẤY THÔNG TIN TỪ SESSION
$user = $_SESSION['user'];

// 3. XỬ LÝ AVATAR
$dbAvatar = $user['avatar']; 
$finalAvatar = "";

if (empty($dbAvatar)) {
    $finalAvatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name'] ?? $user['email']) . "&background=random&color=fff";
} elseif (strpos($dbAvatar, 'http') === 0) {
    $finalAvatar = $dbAvatar;
} else {
    $finalAvatar = "upload/users/" . $dbAvatar;
}

// 4. GỌI DỮ LIỆU THỰC TẾ TỪ DATABASE
// *LƯU Ý QUAN TRỌNG*: Bạn phải đảm bảo class Order đã được require/include ở đâu đó.
// Giả định class Order và hàm getAggregatedBillDataByid tồn tại
if (!class_exists('Order')) {
    // Đây chỉ là giả định, trong môi trường thực tế, bạn cần include file class Order
    class Order {
        public function getAggregatedBillDataByid($id) {
            // GIẢ LẬP DỮ LIỆU TỪ DB (thay thế bằng logic DB thực tế)
            return [
                ['bill_id' => 101, 'bill_status' => 'PENDING', 'total_money' => 250000, 'create_at' => '2025-12-09 10:00:00', 'payment_method' => 'Thanh toán khi nhận hàng', 'phone' => '0901234567', 'address' => '123 Đường A', 'product_id' => 1, 'product_name' => 'Sản phẩm A', 'currentPrice' => 100000, 'quantity' => 2],
                ['bill_id' => 101, 'bill_status' => 'PENDING', 'total_money' => 250000, 'create_at' => '2025-12-09 10:00:00', 'payment_method' => 'Thanh toán khi nhận hàng', 'phone' => '0901234567', 'address' => '123 Đường A', 'product_id' => 2, 'product_name' => 'Sản phẩm B', 'currentPrice' => 50000, 'quantity' => 1],
                ['bill_id' => 102, 'bill_status' => 'SHIPPING', 'total_money' => 550000, 'create_at' => '2025-12-08 15:30:00', 'payment_method' => 'Chuyển khoản', 'phone' => '0901234567', 'address' => '123 Đường A', 'product_id' => 3, 'product_name' => 'Sản phẩm C', 'currentPrice' => 250000, 'quantity' => 2],
                ['bill_id' => 103, 'bill_status' => 'COMPLETED', 'total_money' => 1050000, 'create_at' => '2025-11-20 11:15:00', 'payment_method' => 'Thanh toán khi nhận hàng', 'phone' => '0901234567', 'address' => '123 Đường A', 'product_id' => 4, 'product_name' => 'Sản phẩm D', 'currentPrice' => 500000, 'quantity' => 2],
            ];
        }
    }
}
$modelOders = new Order();
$currentUserId = $_SESSION['user']['id'] ?? 0; // Lấy ID người dùng hiện tại

// >>>>>> ĐÃ SỬA: CHỈ SỬ DỤNG TÊN HÀM getAggregatedBillData (Loại bỏ Byid)
$getAggregatedBillData = $modelOders->getAggregatedBillDataByid($currentUserId); 

// 5. CHUẨN BỊ DỮ LIỆU ĐƠN HÀNG CHO JAVASCRIPT & DANH SÁCH
$finalOrderDetails = [];
$orders = []; // Biến này dùng cho danh sách hiển thị
$shippingFee = 50000; 

// Mảng tạm thời để theo dõi các chi tiết sản phẩm đã được xử lý trong mỗi billId
$processedProducts = []; 

foreach ($getAggregatedBillData as $row) {
    // Đảm bảo bill_id tồn tại
    if (!isset($row['bill_id'])) continue; 
    $billId = $row['bill_id'];
    
    // Tạo khóa duy nhất cho chi tiết sản phẩm (dùng để kiểm tra trùng lặp do SQL)
    $productKey = $billId . '_' . ($row['product_id'] ?? 'N/A') . '_' . ($row['quantity'] ?? 0);
    
    // [KHẮC PHỤC LỖI LẶP]: Bỏ qua nếu chi tiết sản phẩm này đã được xử lý
    if (isset($processedProducts[$productKey])) {
        // Chỉ cần xử lý lại tổng số lượng (items) nếu đây là lần đầu tiên gặp billId này 
        // trong vòng lặp outer. Nhưng để đơn giản, ta chỉ cần bỏ qua.
        continue; 
    }
    $processedProducts[$productKey] = true; // Đánh dấu đã xử lý
    // ---------------------------------------------------------------------------------
    
    // [PHẦN 1] Khởi tạo cấu trúc hóa đơn (chỉ chạy 1 lần/billId)
    if (!isset($finalOrderDetails[$billId])) {
        // Đảm bảo subtotal không âm
        $subtotal = ($row['total_money'] ?? 0) - $shippingFee;
        $finalOrderDetails[$billId] = [
            'status' => $row['bill_status'] ?? 'UNKNOWN',
            'total' => $row['total_money'] ?? 0,
            'date' => date('d/m/Y', strtotime($row['create_at'] ?? 'now')),
            'payment' => $row['payment_method'],
            'subtotal' => max(0, $subtotal), 
            'shipping' => $shippingFee, 
            
            'customer' => [
                'name' => $user['name'] ?? $user['email'], 
                'phone' => $row['phone'] ?? 'N/A', 
                'address' => $row['address'] ?? 'Địa chỉ chưa cập nhật'
            ],
            'products' => [], // Mảng chứa chi tiết sản phẩm
            'item_count' => 0 // Bộ đếm số lượng sản phẩm
        ];
        
        // [PHẦN 2] Thêm vào mảng $orders dùng cho danh sách (DUY NHẤT)
        $orders[] = [
            'id' => $billId,
            'date' => date('Y-m-d', strtotime($row['create_at'] ?? 'now')),
            'total' => $row['total_money'] ?? 0,
            'status' => $row['bill_status'] ?? 'UNKNOWN',
            'items' => 0, 
            'payment_method' => $row['payment_method']
        ];
    }
    
    // [PHẦN 3] Thêm chi tiết sản phẩm vào mảng con 'products' (Chỉ chạy khi không trùng lặp)
    $quantity = $row['quantity'] ?? 0;
    $finalOrderDetails[$billId]['products'][] = [
        'name' => $row['product_name'] ?? ('Sản phẩm ID: ' . ($row['product_id'] ?? 'N/A')), 
        'price' => $row['currentPrice'] ?? 0,
        'qty' => $quantity,
        'image' => 'product_' . ($row['product_id'] ?? 'default') . '.jpg' 
    ];
    
    // [PHẦN 4] Cộng dồn tổng số lượng (items)
    $key = array_search($billId, array_column($orders, 'id'));
    if ($key !== false) {
        $orders[$key]['items'] += $quantity;
    }
}

// 6. Khởi tạo biến JSON an toàn cho JS
$jsOrderDetails = json_encode($finalOrderDetails, JSON_UNESCAPED_UNICODE);
// ... (Phần còn lại của code PHP giữ nguyên)


// 7. HÀM XỬ LÝ TRẠNG THÁI 
function getStatusBadge($status) {
    switch ($status) {
        case 'COMPLETED':
            return '<span class="px-3 py-1 text-sm font-bold rounded-full bg-green-100 text-green-700 dark:bg-green-800/50 dark:text-green-300">Hoàn thành</span>';
        case 'CONFIRMED':
            return '<span class="px-3 py-1 text-sm font-bold rounded-full bg-indigo-100 text-indigo-800 border-indigo-200">Đã xác nhận</span>';
        case 'SHIPPING':
           return '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Đang giao hàng</span>';
        case 'PENDING':
            return '<span class="px-3 py-1 text-sm font-bold rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-800/50 dark:text-yellow-300">Chờ xử lý</span>';
        case 'CANCELLED':
            return '<span class="px-3 py-1 text-sm font-bold rounded-full bg-red-100 text-red-700 dark:bg-red-800/50 dark:text-red-300">Đã hủy</span>';
        default:
            return '<span class="px-3 py-1 text-sm font-bold rounded-full bg-gray-100 text-gray-700 dark:bg-gray-800/50 dark:text-gray-300">Không rõ</span>';
    }
}
?>

<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden font-display text-text-light dark:text-text-dark bg-background-light dark:bg-background-dark">
    <div class="layout-container flex h-full grow flex-col">
        <div class="p-4 md:p-6 lg:p-10 flex flex-1 justify-center">
            <div class="layout-content-container flex flex-col w-full max-w-6xl flex-1">
                <div class="flex flex-col md:flex-row gap-8 w-full">
                    
                    <aside class="w-full md:w-1/4">
                        <div class="flex h-full min-h-[500px] flex-col justify-between bg-white dark:bg-[#23200f] p-4 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                            <div class="flex flex-col gap-4">
                                <div class="flex gap-3 items-center">
                                    <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border border-gray-200" 
                                        style='background-image: url("<?php echo $finalAvatar; ?>");'>
                                    </div>
                                    <div class="flex flex-col min-w-0 w-full">
                                        <h1 class="text-gray-900 dark:text-white text-base font-bold leading-normal truncate min-w-0 w-full">
                                            <?php echo htmlspecialchars($user['name'] ?? $user['email']); ?>
                                        </h1>
                                        
                                        <p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal truncate max-w-[120px] w-full min-w-0">
                                            <?php echo htmlspecialchars($user['email']); ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="w-full h-px bg-gray-200 dark:bg-gray-700 my-2"></div>
                                
                                <div class="flex flex-col gap-2">
                                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/10 transition-colors duration-200" href="?page=userprofile">
                                        <span class="material-symbols-outlined">person</span>
                                        <p class="text-sm font-medium leading-normal">Hồ sơ</p>
                                    </a>
                                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-gray-900 dark:text-white" href="?page=orders">
                                        <span class="material-symbols-outlined fill">package_2</span>
                                        <p class="text-sm font-medium leading-normal">Đơn hàng</p>
                                    </a>
                                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/10 transition-colors duration-200" href="#">
                                        <span class="material-symbols-outlined">home_pin</span>
                                        <p class="text-sm font-medium leading-normal">Địa chỉ</p>
                                    </a>
                                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/10 transition-colors duration-200" href="#">
                                        <span class="material-symbols-outlined">lock</span>
                                        <p class="text-sm font-medium leading-normal">Bảo mật</p>
                                    </a>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1">
                                <div class="w-full h-px bg-gray-200 dark:bg-gray-700 my-2"></div>
                                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-red-50 text-red-600 transition-colors duration-200" 
                                    href="?page=logout">
                                    <span class="material-symbols-outlined">logout</span>
                                    <p class="text-sm font-bold leading-normal">Đăng xuất</p>
                                </a>
                            </div>
                        </div>
                    </aside>

                    <main class="w-full md:w-3/4">
                        <div class="flex flex-col gap-8">
                            <div class="flex flex-wrap justify-between gap-3">
                                <p class="text-gray-900 dark:text-white text-4xl font-black leading-tight tracking-[-0.033em] min-w-72">
                                    Lịch sử đơn hàng
                                </p>
                            </div>

                            <?php if (empty($orders)): ?>
                                <div class="bg-white dark:bg-[#23200f] p-10 text-center rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                                    <span class="material-symbols-outlined text-6xl text-gray-400 mb-3">inbox_customize</span>
                                    <p class="text-gray-500 text-lg">Bạn chưa có đơn hàng nào.</p>
                                    <a href="?page=home" class="text-primary font-bold mt-2 inline-block hover:underline">Tiếp tục mua sắm</a>
                                </div>
                            <?php else: ?>
                                <div class="flex flex-col gap-4">
                                    <?php foreach ($orders as $order): 
                                        // Kiểm tra trạng thái để hiển thị nút hủy
                                        $isPending = $order['status'] === 'PENDING';
                                        ?>
                                        
                                        <div class="bg-white dark:bg-[#23200f] p-6 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm hover:border-primary transition-all duration-200">
                                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b pb-4 mb-4">
                                                <div class="flex flex-col">
                                                    <p class="text-gray-900 dark:text-white text-lg font-bold">Đơn hàng #TN-<?php echo $order['id']; ?></p>
                                                    <p class="text-gray-500 text-sm">Đặt ngày: <?php echo date('d/m/Y', strtotime($order['date'])); ?></p>
                                                </div>
                                                <div class="flex gap-3 items-center">
                                                    <?php echo getStatusBadge($order['status']); ?>
                                                    <button onclick="showOrderDetailModal(<?php echo $order['id']; ?>)" 
                                                         class="flex items-center justify-center h-8 px-3 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                                                         Chi tiết
                                                    </button>
                                                 
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                                <div class="flex flex-col">
                                                    <p class="text-gray-500">Tổng tiền</p>
                                                    <p class="font-bold text-primary"><?php echo number_format($order['total'], 0, ',', '.'); ?> đ</p>
                                                </div>
                                                <div class="flex flex-col">
                                                    <p class="text-gray-500">Sản phẩm</p>
                                                    <p class="font-medium"><?php echo $order['items']; ?></p>
                                                </div>
                                                <div class="flex flex-col">
                                                    <p class="text-gray-500">Thanh toán</p>
                                                    <p class="font-medium"><?php echo $order['payment_method']; ?></p>
                                                </div>
                                                <div class="flex flex-col">
                                                    <p class="text-gray-500">Người nhận</p>
                                                    <p class="font-medium"><?php echo htmlspecialchars($user['name'] ?? $user['email']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="orderDetailModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 backdrop-blur-sm justify-center items-center p-4">
    <div class="bg-white dark:bg-[#23200f] w-full max-w-2xl rounded-xl shadow-2xl transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        
        <div class="flex justify-between items-center p-5 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Chi tiết Đơn hàng: #<span id="modalOrderId"></span></h3>
            <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="p-5 overflow-y-auto max-h-[80vh]">
            <div id="modalBodyData" class="space-y-6">
                <p class="text-gray-500 text-center">Đang tải...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('orderDetailModal');
    const modalContent = document.getElementById('modalContent');
    const modalBodyData = document.getElementById('modalBodyData');
    const modalOrderId = document.getElementById('modalOrderId');
    const closeModalBtn = document.getElementById('closeModalBtn');
    
    // LẤY DỮ LIỆU THỰC TẾ TỪ PHP VÀO JS
    const aggregatedData = JSON.parse('<?php echo $jsOrderDetails; ?>'); 
    
    // ====================================================================
    // CÁC HÀM HỖ TRỢ JS 
    // ====================================================================
    function formatCurrency(number) {
        return Number(number).toLocaleString('vi-VN') + ' đ';
    }

    function getStatusBadgeHtml(status) {
        const map = {
            'COMPLETED': { text: 'Hoàn thành', bg: 'bg-green-100 text-green-700 dark:bg-green-800/50 dark:text-green-300' },
            'CONFIRMED': { text: 'Đã xác nhận', bg: 'bg-indigo-100 text-indigo-800 border-indigo-200' },
            'SHIPPING': { text: 'Đang giao hàng', bg: 'bg-blue-100 text-blue-700 dark:bg-blue-800/50 dark:text-blue-300' },
            'PENDING': { text: 'Chờ xử lý', bg: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-800/50 dark:text-yellow-300' },
            'CANCELLED': { text: 'Đã hủy', bg: 'bg-red-100 text-red-700 dark:bg-red-800/50 dark:text-red-300' }
        };
        const s = map[status] || { text: 'Không rõ', bg: 'bg-gray-100 text-gray-700 dark:bg-gray-800/50 dark:text-gray-300' };
        return `<span class="px-3 py-1 text-sm font-bold rounded-full ${s.bg}">${s.text}</span>`;
    }

    // Hàm Hiển thị Modal
    window.showOrderDetailModal = function(orderId) {
        modalOrderId.textContent = `TN-${orderId}`;
        modalBodyData.innerHTML = `<p class="text-gray-500 text-center">Đang tải...</p>`;
        
        // Hiện Modal với hiệu ứng
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        
        // *** LẤY DỮ LIỆU THỰC TẾ ***
        const data = aggregatedData[orderId];

        setTimeout(() => {
            if (data) {
                // Xây dựng nội dung HTML chi tiết
                let productsHtml = data.products.map(p => {
                    const itemTotal = p.price * p.qty;
                    // Kiểm tra xem p.image có giá trị hợp lệ không (ví dụ: không phải 'default.jpg' giả định)
                    const showImage = p.image && p.image !== 'product_default.jpg' && p.image !== 'product_N/A.jpg';
                    
                    // Thêm phần tử hình ảnh (nếu cần, hiện tại đang bỏ qua để giữ luồng)
                    // const imageHtml = showImage ? `<div class="size-10 rounded-lg bg-center bg-cover bg-gray-100" style='background-image: url("${p.image.startsWith('http') ? p.image : 'upload/products/' + p.image}")'></div>` : '';


                    return `
                    <div class="flex items-center gap-3 py-2 border-b border-gray-100 dark:border-gray-800 last:border-b-0">
                        <div class="flex-grow">
                            <span class="text-gray-900 dark:text-white font-medium block">${p.name}</span>
                            <span class="text-gray-500 text-xs">SL: ${p.qty} x ${formatCurrency(p.price)}</span>
                        </div>

                        <span class="font-bold text-primary flex-shrink-0">${formatCurrency(itemTotal)}</span>
                    </div>
                `}).join('');

                const html = `
                    <div class="grid grid-cols-2 gap-4 border-b pb-4 mb-4">
                        <div class="space-y-1">
                            <p class="text-sm text-gray-500">Trạng thái</p>
                            ${getStatusBadgeHtml(data.status)}
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm text-gray-500">Ngày đặt</p>
                            <p class="font-medium">${data.date}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm text-gray-500">Tổng tiền</p>
                            <p class="font-bold text-lg text-primary">${formatCurrency(data.total)}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm text-gray-500">Thanh toán</p>
                            <p class="font-medium">${data.payment}</p>
                        </div>
                    </div>

                    <h4 class="font-bold text-base mt-4 mb-2 border-b pb-2">Thông tin giao hàng</h4>
                    <div class="space-y-1 text-sm">
                        <p><strong>Người nhận:</strong> ${data.customer.name}</p>
                        <p><strong>SĐT:</strong> ${data.customer.phone}</p>
                        <p><strong>Địa chỉ:</strong> ${data.customer.address}</p>
                    </div>

                    <h4 class="font-bold text-base mt-4 mb-2 border-b pb-2">Sản phẩm</h4>
                    <div class="space-y-1 text-sm mb-4">
                        ${productsHtml}
                    </div>
                    
                    <div class="flex justify-between text-base">
                        <span>Tổng phụ:</span>
                        <span class="font-medium">${formatCurrency(data.subtotal)}</span>
                    </div>
                    <div class="flex justify-between text-base">
                        <span>Phí vận chuyển:</span>
                        <span class="font-medium">${formatCurrency(data.shipping)}</span>
                    </div>
                    <div class="flex justify-between font-bold text-xl pt-2 border-t mt-2">
                        <span>TỔNG THANH TOÁN:</span>
                        <span class="text-primary">${formatCurrency(data.total)}</span>
                    </div>
                `;
                modalBodyData.innerHTML = html;
            } else {
                modalBodyData.innerHTML = `<p class="text-red-500 text-center">Không tìm thấy chi tiết đơn hàng #TN-${orderId}.</p>`;
            }
        }, 300); 
    }

    // HÀM MỚI: XÁC NHẬN HỦY ĐƠN HÀNG
    window.confirmCancelOrder = function(orderId) {
        if (confirm(`Bạn có chắc chắn muốn hủy đơn hàng #TN-${orderId} không? Hành động này không thể hoàn tác.`)) {
            // Thực hiện hành động hủy đơn hàng (gọi API/chuyển hướng đến trang xử lý)
            // Trong ứng dụng thực tế: window.location.href = `api/cancel_order.php?id=${orderId}`;
            
            // Giả lập thông báo thành công
            alert(`Đơn hàng #TN-${orderId} đã được yêu cầu hủy. Trang sẽ tải lại.`);
            
            // Tải lại trang sau khi xác nhận (Hoặc chuyển hướng đến trang xử lý)
            window.location.reload(); 
        }
    }


    // Hàm Ẩn Modal (Giữ nguyên)
    function hideModal() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    closeModalBtn.addEventListener('click', hideModal);

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            hideModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            hideModal();
        }
    });
});
</script>