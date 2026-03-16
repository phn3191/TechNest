<?php
// 1. CÁC HÀM HELPER PHP
// (Đảm bảo $rawAdminOrders đã được lấy từ Controller trước khi vào đây)
        $orderModel = new Order();
 $rawAdminOrders = $orderModel->getAllAggregatedBillData();

function formatCurrency($number) {
    return number_format($number, 0, ',', '.') . ' đ';
}

function getStatusColorClass($status) {
    $status = strtoupper($status); // Fix lỗi chữ thường/hoa
    switch ($status) {
        case 'PENDING':   return 'bg-yellow-100 text-yellow-800 border-yellow-200';
        case 'CONFIRMED': return 'bg-indigo-100 text-indigo-800 border-indigo-200';
        case 'SHIPPING':  return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'COMPLETED': return 'bg-green-100 text-green-800 border-green-200';
        case 'CANCELLED': return 'bg-red-100 text-red-800 border-red-200';
        default:          return 'bg-gray-100 text-gray-800';
    }
}

// 2. XỬ LÝ DỮ LIỆU TỪ CONTROLLER
$adminOrders = [];
$adminOrderDetails = [];
$processedBillIds = []; 
$shippingFee = 30000;

if (!empty($rawAdminOrders)) {
    foreach ($rawAdminOrders as $row) {
        $billId = $row['bill_id'];
        
        // [FIX QUAN TRỌNG] Logic lấy địa chỉ chuẩn xác hơn
        // 1. Ưu tiên address_delivery (địa chỉ giao hàng lưu trong bill)
        // 2. Nếu không có, lấy bill_address (tên khác thường gặp)
        // 3. Cuối cùng mới lấy address của user
        $custAddr = $row['address_delivery'] 
                 ?? $row['bill_address'] 
                 ?? $row['address'] 
                 ?? 'Khách chưa nhập địa chỉ';

        $prodId = $row['product_id'] ?? 'Unknown';
        $productKey = $billId . '_' . $prodId;

        $statusRaw   = strtoupper($row['bill_status'] ?? 'PENDING');
        $custName    = $row['customer_name'] ?? $row['fullname'] ?? 'Khách vãng lai';
        $custPhone   = $row['phone'] ?? $row['customer_phone'] ?? 'N/A';
        $custEmail   = $row['customer_email'] ?? $row['email'] ?? 'Không có email';
        $totalMoney  = $row['total_money'] ?? 0;
        $createDate  = $row['create_at'] ?? 'now';
        
        $prodPrice   = $row['currentPrice'] ?? $row['price'] ?? 0;
        $prodName    = $row['product_name'] ?? $row['name'] ?? ('Sản phẩm #' . $prodId);
        $prodImg     = $row['img'] ?? $row['image'] ?? '';
        $quantity    = $row['quantity'] ?? 1;

        if (!isset($processedBillIds[$billId])) {
            $adminOrderDetails[$billId] = [
                'id'       => $billId,
                'status'   => $statusRaw,
                'total'    => $totalMoney,
                'date'     => date('d/m/Y H:i', strtotime($createDate)),
                'payment'  => $row['payment_method'] ?? 'COD',
                'subtotal' => $totalMoney - $shippingFee, 
                'shipping' => $shippingFee,
                'note'     => $row['bill_note'] ?? $row['note'] ?? '',
                'customer' => [
                    'name'    => $custName,
                    'email'   => $custEmail,
                    'phone'   => $custPhone,
                    'address' => $custAddr // Đã dùng biến chuẩn ở trên
                ],
                'products' => [], 
                'item_count' => 0
            ];

            $adminOrders[] = [
                'id'             => $billId,
                'customer_name'  => $custName,
                'customer_phone' => $custPhone,
                'date'           => date('d/m/Y', strtotime($createDate)),
                'time'           => date('H:i', strtotime($createDate)),
                'timestamp'      => strtotime($createDate),
                'total'          => $totalMoney,
                'status'         => $statusRaw,
            ];

            $processedBillIds[$billId] = ['products_check' => []];
        }

        if (!isset($processedBillIds[$billId]['products_check'][$productKey])) {
            if ($prodId !== 'Unknown') { 
                $adminOrderDetails[$billId]['products'][] = [
                    'name'  => $prodName,
                    'price' => $prodPrice,
                    'qty'   => $quantity,
                    'image' => $prodImg
                ];
                $adminOrderDetails[$billId]['item_count'] += $quantity;
            }
            $processedBillIds[$billId]['products_check'][$productKey] = true;
        }
    }
}

// Chuyển mảng chi tiết sang JSON để JS dùng cho Modal
$jsAdminOrderDetails = json_encode($adminOrderDetails, JSON_UNESCAPED_UNICODE);

// Danh sách trạng thái chuẩn
$statusList = [
    'PENDING'   => 'Chờ xác nhận',
    'CONFIRMED' => 'Đã xác nhận',
    'SHIPPING'  => 'Đang giao hàng',
    'COMPLETED' => 'Hoàn thành',
    'CANCELLED' => 'Đã hủy'
];
?>

<main class="flex-1 p-6 lg:p-8">
    <div class="w-full max-w-7xl mx-auto">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <p class="text-gray-900 dark:text-white text-3xl font-black tracking-[-0.03em]">Quản lý đơn hàng</p>
        </div>

        <div class="bg-white dark:bg-black/20 rounded-xl p-4 mb-6 border border-gray-200 dark:border-white/10 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-center">

                <div class="lg:col-span-5">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                            <span class="material-symbols-outlined">search</span>
                        </div>
                        <input type="text" id="searchInput" onkeyup="filterOrders()"
                            class="block w-full pl-10 pr-3 py-2.5 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:ring-2 focus:ring-primary/50 focus:border-primary focus:outline-none transition-colors dark:bg-white/5 dark:border-white/10 dark:text-white"
                            placeholder="Tìm SĐT, Tên khách, Mã đơn..." />
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <div class="relative">
                        <select id="filterStatus" onchange="filterOrders()"
                            class="appearance-none block w-full pl-3 pr-10 py-2.5 rounded-lg border border-gray-300 bg-gray-50 text-gray-900 focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none cursor-pointer dark:bg-white/5 dark:border-white/10 dark:text-white">
                            <option value="ALL">📦 Tất cả trạng thái</option>
                            <?php foreach($statusList as $key => $label): ?>
                                <option value="<?= $key ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-gray-500">
                            <span class="material-symbols-outlined">expand_more</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3 flex justify-end">
                    <button class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary/10 text-primary hover:bg-primary hover:text-white transition-all font-bold text-sm">
                        <span class="material-symbols-outlined text-[20px]">download</span>
                        Xuất Excel
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-black/20 rounded-xl overflow-hidden border border-gray-200 dark:border-white/10 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-white/5 font-bold">
                        <tr>
                            <th class="px-6 py-4">Mã đơn</th>
                            <th class="px-6 py-4">Khách hàng</th>
                            <th class="px-6 py-4">Ngày đặt</th>
                            <th class="px-6 py-4">Tổng tiền</th>
                            <th class="px-6 py-4 text-center">Trạng thái (Sửa nhanh)</th>
                            <th class="px-6 py-4 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        <?php if (empty($adminOrders)): ?>
                            <tr class="text-center text-gray-500 dark:text-gray-400">
                                <td colspan="6" class="py-12 text-lg">Không có dữ liệu đơn hàng.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($adminOrders as $order): ?>
                                <tr class="border-b dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 text-gray-900 dark:text-white transition-colors order-row"
                                    data-status="<?= $order['status'] ?>"
                                    data-search="<?= strtolower($order['customer_name'] . ' ' . $order['customer_phone'] . ' TN-' . $order['id']) ?>">

                                    <td class="px-6 py-4 font-bold text-primary">#TN-<?= htmlspecialchars($order['id']) ?></td>

                                    <td class="px-6 py-4">
                                        <div class="font-bold"><?= htmlspecialchars($order['customer_name']) ?></div>
                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($order['customer_phone']) ?></div>
                                    </td>

                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                        <?= $order['date'] ?>
                                        <br><span class="text-xs"><?= $order['time'] ?></span>
                                    </td>

                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white"><?= formatCurrency($order['total']) ?></td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="relative inline-block w-40">
                                            <select onchange="updateStatusQuick(<?= $order['id'] ?>, this)"
                                                    class="appearance-none cursor-pointer w-full text-xs font-bold px-3 py-1.5 rounded-full border focus:ring-2 focus:ring-primary/50 outline-none transition-all shadow-sm <?= getStatusColorClass($order['status']) ?>">
                                                <?php foreach($statusList as $key => $label): ?>
                                                    <option value="<?= $key ?>" <?= $order['status'] == $key ? 'selected' : '' ?> class="bg-white text-gray-800 py-1">
                                                        <?= $label ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 opacity-60">
                                                <span class="material-symbols-outlined text-[16px]">expand_more</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <button onclick="showAdminDetailModal(<?= $order['id'] ?>)"
                                                class="text-gray-500 hover:text-primary p-2 rounded-full hover:bg-gray-100 transition-colors" title="Xem chi tiết">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50 dark:bg-white/5 px-6 py-4 border-t border-gray-200 dark:border-white/10 flex justify-between items-center">
                <span class="text-sm text-gray-500">Đang hiển thị: <b id="visibleCount" class="text-gray-900 dark:text-white"><?= count($adminOrders) ?></b> đơn hàng</span>
            </div>
        </div>
    </div>
</main>

<div id="adminDetailModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-60 backdrop-blur-sm justify-center items-center p-4 transition-all">
    <div class="bg-white dark:bg-[#1e1e1e] w-full max-w-3xl rounded-2xl shadow-2xl transform scale-95 opacity-0 transition-all duration-300" id="adminModalContent">
        <div class="flex justify-between items-center p-5 border-b border-gray-100 dark:border-white/10">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Chi tiết Đơn hàng #<span id="adminModalOrderId"></span></h3>
            <button onclick="hideAdminModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-white/10 text-gray-500 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[75vh]" id="adminModalBodyData">
            </div>
        <div class="p-5 border-t border-gray-100 dark:border-white/10 flex justify-end gap-3 bg-gray-50 dark:bg-white/5 rounded-b-2xl">
            <button onclick="hideAdminModal()" class="px-5 py-2.5 rounded-lg bg-white border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition-colors">
                Đóng
            </button>
        </div>
    </div>
</div>

<script>
    // 1. DATA TỪ PHP (Chuyển sang JS)
    const aggregatedData = <?php echo $jsAdminOrderDetails ?: '{}'; ?>;

    // 2. HÀM LỌC VÀ TÌM KIẾM
    function filterOrders() {
        const statusFilter = document.getElementById('filterStatus').value;
        const searchText = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.order-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const status = row.getAttribute('data-status');
            const searchData = row.getAttribute('data-search');

            const matchStatus = (statusFilter === 'ALL' || status === statusFilter);
            const matchSearch = (searchData.includes(searchText));

            if (matchStatus && matchSearch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('visibleCount').innerText = visibleCount;
    }

    // 3. HÀM CẬP NHẬT TRẠNG THÁI (AJAX)
    function updateStatusQuick(billId, selectElement) {
        const newStatus = selectElement.value;
        const statusText = selectElement.options[selectElement.selectedIndex].text;

        if(!confirm(`Xác nhận đổi đơn #${billId} sang trạng thái: "${statusText}"?`)) {
            location.reload(); 
            return;
        }

        const formData = new FormData();
        formData.append('bill_id', billId);
        formData.append('new_status', newStatus);

        fetch('admin.php?page=update_bill_status', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                alert('Cập nhật thành công!');
                updateSelectColor(selectElement, newStatus);
                const row = selectElement.closest('tr');
                if(row) row.setAttribute('data-status', newStatus);
            } else {
                alert('Lỗi: ' + data.message);
                location.reload();
            }
        })
        .catch(err => {
            console.error(err);
            alert('Lỗi kết nối server.');
        });
    }

    // Helper đổi màu select
    function updateSelectColor(element, status) {
        element.className = element.className.replace(/bg-\w+-100 text-\w+-800 border-\w+-200/g, '');
        let newClass = 'bg-gray-100 text-gray-800';
        
        if(status === 'PENDING') newClass = 'bg-yellow-100 text-yellow-800 border-yellow-200';
        if(status === 'CONFIRMED') newClass = 'bg-indigo-100 text-indigo-800 border-indigo-200';
        if(status === 'SHIPPING') newClass = 'bg-blue-100 text-blue-800 border-blue-200';
        if(status === 'COMPLETED') newClass = 'bg-green-100 text-green-800 border-green-200';
        if(status === 'CANCELLED') newClass = 'bg-red-100 text-red-800 border-red-200';

        element.className += ` ${newClass}`;
    }

    // 4. LOGIC MODAL CHI TIẾT
    const modal = document.getElementById('adminDetailModal');
    const modalContent = document.getElementById('adminModalContent');
    const modalBody = document.getElementById('adminModalBodyData');
    const modalTitleId = document.getElementById('adminModalOrderId');

    window.showAdminDetailModal = function(orderId) {
        const data = aggregatedData[orderId];

        if(!data) { 
            alert("Không tìm thấy dữ liệu chi tiết cho đơn hàng #" + orderId); 
            return; 
        }

        modalTitleId.innerText = orderId;

        // Render HTML danh sách sản phẩm
        const productsHtml = data.products.map(p => `
            <div class="flex justify-between items-center py-3 border-b border-dashed border-gray-200 last:border-0">
                <div class="flex items-center gap-3">
                    ${p.image ? `<img src="upload/sp/${p.image}" class="w-10 h-10 object-cover rounded border bg-gray-100">` : ''}
                    <div>
                        <p class="font-bold text-gray-800 text-sm line-clamp-1">${p.name}</p>
                        <p class="text-xs text-gray-500">SL: ${p.qty} x ${Number(p.price).toLocaleString()}đ</p>
                    </div>
                </div>
                <div class="font-bold text-gray-900">${Number(p.price * p.qty).toLocaleString()}đ</div>
            </div>
        `).join('');

        const statusMap = { 
            'PENDING': 'Chờ xác nhận', 
            'CONFIRMED': 'Đã xác nhận', 
            'SHIPPING': 'Đang giao hàng', 
            'COMPLETED': 'Hoàn thành', 
            'CANCELLED': 'Đã hủy' 
        };

        // Render nội dung chính Modal
        modalBody.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <h4 class="font-bold text-gray-500 text-xs uppercase mb-3 border-b pb-2">Thông tin khách hàng</h4>
                    <p class="font-bold text-gray-800 text-lg">${data.customer.name}</p>
                    <p class="text-sm text-gray-600 mt-1 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">call</span> ${data.customer.phone}
                    </p>
                    <p class="text-sm text-gray-600 mt-1 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">mail</span> ${data.customer.email}
                    </p>
                    <div class="text-sm text-gray-600 mt-3 bg-white p-3 rounded-lg border border-gray-200 flex gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary flex-shrink-0">location_on</span>
                        <span>${data.customer.address}</span>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-gray-500 text-xs uppercase mb-3 border-b pb-2">Thông tin đơn hàng</h4>
                        <div class="flex justify-between mb-2 text-sm">
                            <span class="text-gray-500">Ngày đặt:</span> 
                            <span class="font-medium">${data.date}</span>
                        </div>
                        <div class="flex justify-between mb-2 text-sm">
                            <span class="text-gray-500">Thanh toán:</span> 
                            <span class="font-bold uppercase text-blue-600 bg-blue-50 px-2 py-0.5 rounded">${data.payment}</span>
                        </div>
                        <div class="flex justify-between text-sm items-center">
                            <span class="text-gray-500">Trạng thái:</span> 
                            <span class="font-bold badge-status ${data.status}">${statusMap[data.status] || data.status}</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                         <p class="text-sm text-gray-500 mb-1">Ghi chú:</p>
                         <p class="text-sm italic text-gray-800 bg-white p-2 rounded border border-gray-200 min-h-[40px]">${data.note || 'Không có ghi chú'}</p>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">shopping_bag</span>
                    Danh sách sản phẩm (${data.products.length})
                </h4>
                <div class="border border-gray-200 rounded-xl p-4 bg-white max-h-60 overflow-y-auto custom-scrollbar">
                    ${productsHtml}
                </div>
            </div>

            <div class="flex flex-col gap-2 border-t border-gray-100 pt-4">
                <div class="flex justify-between items-end mt-2">
                    <span class="font-bold text-gray-800 text-lg">Tổng tiền thanh toán:</span>
                    <span class="text-3xl font-black text-red-600">${Number(data.total).toLocaleString()} đ</span>
                </div>
            </div>
        `;

        // Hiệu ứng hiện Modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    window.hideAdminModal = function() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300);
    }
</script>