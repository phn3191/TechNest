<?php
// 1. Khởi động Session
if (session_status() === PHP_SESSION_NONE) session_start();

// ==================================================================
// [PHẦN MỚI THÊM]: XỬ LÝ KHI BẤM NÚT "THÊM VÀO GIỎ" TỪ TRANG CHI TIẾT
// ==================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    
    // Lấy dữ liệu từ Form gửi sang
    $id = intval($_POST['id']);
    $quantity = intval($_POST['quantity']);
    $name = $_POST['name'] ?? 'Sản phẩm';
    $price = floatval($_POST['price']);
    $image = $_POST['image'] ?? '';
    // Xử lý variant_id (nếu có chọn màu)
    $variant_id = isset($_POST['variant_id']) && $_POST['variant_id'] !== '' ? intval($_POST['variant_id']) : null;

    // Tạo Key duy nhất cho sản phẩm trong giỏ (ID + Variant)
    // Ví dụ: Sản phẩm 10 màu đỏ (id=2) => Key = "10_2"
    $key = $id . ($variant_id ? '_' . $variant_id : '');

    // Khởi tạo giỏ nếu chưa có
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Logic thêm vào giỏ
    if (isset($_SESSION['cart'][$key])) {
        // Nếu đã có -> Cộng dồn số lượng
        $_SESSION['cart'][$key]['quantity'] += $quantity;
    } else {
        // Nếu chưa có -> Thêm mới
        $_SESSION['cart'][$key] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity,
            'variant_id' => $variant_id
        ];
    }

    // Chuyển hướng lại chính trang này để cập nhật hiển thị (Tránh gửi lại form khi F5)
    header("Location: ?page=Cart");
    exit();
}
// ==================================================================


// 2. Chuẩn bị dữ liệu hiển thị (CODE CŨ CỦA BẠN)
$cart = $_SESSION['cart'] ?? [];
$currentUser = $_SESSION['user'] ?? null;
$totalPrice = 0;

// Logic User/Guest
$isLoggedIn = isset($currentUser) && !empty($currentUser);
$nameValue = $currentUser['name'] ?? '';
$phoneValue = $currentUser['phone'] ?? '';
$addressValue = $currentUser['address'] ?? ''; 

$nameReadonlyAttr = $isLoggedIn ? 'readonly' : ''; 
$phoneReadonlyAttr = ($isLoggedIn && !empty($phoneValue)) ? 'readonly' : '';

// Tính tổng tiền
foreach ($cart as $item) {
    $totalPrice += $item['price'] * $item['quantity'];
}
?>

<main class="bg-gray-50 min-h-screen py-8 relative">
    <div class="container mx-auto px-4 md:px-10 lg:px-20 max-w-7xl">

        <div class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a class="hover:text-primary transition-colors" href="?page=home">Trang chủ</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-gray-900 font-medium">Giỏ hàng & Thanh toán</span>
        </div>

        <div id="cart-section">
            <div class="flex items-end justify-between mb-6">
                <h2 class="text-3xl font-black text-gray-800">Giỏ hàng <span class="text-lg font-medium text-gray-500">(<?= count($cart) ?> sản phẩm)</span></h2>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <div class="w-full lg:w-2/3">
                    <?php if (empty($cart)): ?>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center flex flex-col items-center justify-center min-h-[400px]">
                            <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png"
                                 alt="Empty Cart" class="w-48 h-48 object-contain mb-6 opacity-80">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Giỏ hàng của bạn đang trống!</h3>
                            <a href="?page=home"
                               class="bg-primary text-gray-900 px-8 py-3 rounded-full font-bold hover:bg-yellow-400 hover:shadow-lg transition-all duration-300 mt-4 flex items-center gap-2">
                                <span class="material-symbols-outlined">storefront</span> Tiếp tục mua sắm
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($cart as $key => $item): // Lưu ý lấy $key để dùng cho AJAX update
                                $itemTotal = $item['price'] * $item['quantity'];
                                $prodId = $item['id'];
                                // Để tránh lỗi JS updateQty, ta dùng ID sản phẩm làm định danh, 
                                // tuy nhiên nếu có biến thể thì nên dùng $key sẽ chuẩn hơn.
                                // Ở đây mình giữ nguyên $prodId theo code cũ của bạn.
                            ?>
                            <div id="row_<?= $prodId ?>" class="group flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
                                <div class="w-24 h-24 flex-shrink-0 overflow-hidden rounded-lg border border-gray-100">
                                    <img class="w-full h-full object-cover" src="upload/sp/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                </div>
                                <div class="flex-grow flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div class="flex-grow">
                                        <h3 class="font-bold text-lg text-gray-800 mb-1 line-clamp-2"><?= htmlspecialchars($item['name']) ?></h3>
                                        <p class="text-sm text-gray-500 mb-2">Đơn giá: <?= number_format($item['price'], 0, ',', '.') ?> đ</p>
                                        <div class="flex items-center border border-gray-200 rounded-lg h-9 w-fit">
                                            <button onclick="updateQty(<?= $prodId ?>, -1)" class="w-8 h-full flex items-center justify-center text-gray-500 hover:bg-gray-100 hover:text-primary transition-colors rounded-l-lg font-bold">-</button>
                                            <input type="number" id="qty_<?= $prodId ?>" value="<?= $item['quantity'] ?>" onchange="inputQty(<?= $prodId ?>)" class="w-10 h-full text-center text-sm font-bold border-x border-gray-200 focus:outline-none appearance-none m-0 p-0">
                                            <button onclick="updateQty(<?= $prodId ?>, 1)" class="w-8 h-full flex items-center justify-center text-gray-500 hover:bg-gray-100 hover:text-primary transition-colors rounded-r-lg font-bold">+</button>
                                        </div>
                                    </div>
                                    <div class="text-right min-w-[100px]">
                                        <div class="font-black text-primary text-lg" id="subtotal_<?= $prodId ?>"><?= number_format($itemTotal, 0, ',', '.') ?> đ</div>
                                        <a href="?page=deletecart&id=<?= $prodId ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?')" class="inline-flex items-center gap-1 text-xs text-red-500 hover:text-red-700 font-medium mt-2 hover:underline cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">delete</span> Xóa
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="w-full lg:w-1/3 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-800 pb-4 border-b border-gray-100 mb-4">Tóm tắt đơn hàng</h2>
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Tạm tính</span>
                                <span class="font-medium" id="cart_total_sub"><?= number_format($totalPrice, 0, ',', '.') ?> đ</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Phí vận chuyển</span>
                                <span class="text-green-600 font-medium">Miễn phí</span>
                            </div>
                        </div>
                        <div class="border-t border-dashed border-gray-200 my-4"></div>
                        <div class="flex justify-between items-end mb-6">
                            <span class="font-bold text-gray-800 text-lg">Tổng cộng</span>
                            <div>
                                <span class="block text-2xl font-black text-primary text-right" id="cart_total"><?= number_format($totalPrice, 0, ',', '.') ?> đ</span>
                                <span class="text-xs text-gray-400 block text-right">(Đã bao gồm VAT)</span>
                            </div>
                        </div>

                        <?php if (!empty($cart)): ?>
                            <button onclick="handleCheckoutClick()"
                                class="w-full bg-gray-900 text-white font-bold text-lg py-4 rounded-xl hover:bg-primary hover:text-gray-900 hover:shadow-lg transition-all duration-300 transform active:scale-95 flex justify-center items-center gap-2">
                                <span>Tiến hành thanh toán</span>
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </button>
                            <?php if (!$isLoggedIn): ?>
                                <p class="text-xs text-center text-gray-500 mt-2">
                                    Bạn có thể thanh toán ngay mà không cần đăng nhập.
                                </p>
                            <?php endif; ?>
                        <?php else: ?>
                            <button disabled class="w-full bg-gray-200 text-gray-400 font-bold text-lg py-4 rounded-xl cursor-not-allowed">
                                Giỏ hàng trống
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div id="checkout-section" class="hidden">
            <button onclick="backToCart()" class="mb-6 flex items-center gap-2 text-gray-500 hover:text-primary font-medium transition-colors">
                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined">arrow_back</span>
                </div>
                Quay lại giỏ hàng
            </button>

            <h2 class="text-3xl font-black pb-2">Thông Tin Giao Hàng</h2>
            
            <div class="mb-6">
                <?php if ($isLoggedIn): ?>
                    <p class="text-sm text-green-600 bg-green-50 px-4 py-2 rounded-lg inline-block border border-green-200">
                        <span class="font-bold">Xin chào, <?= htmlspecialchars($nameValue) ?>!</span> Thông tin của bạn đã được điền tự động.
                    </p>
                <?php else: ?>
                    <p class="text-sm text-gray-600 bg-gray-100 px-4 py-2 rounded-lg inline-block border border-gray-200">
                        Bạn đang thanh toán với tư cách <strong>Khách</strong>. 
                        <a href="?page=login" class="text-blue-600 font-bold hover:underline ml-1">Đăng nhập</a> để xem lịch sử đơn hàng
                    </p>
                <?php endif; ?>
            </div>

            <form action="?page=process_payment" method="POST" id="payment-form" onsubmit="return handleFormSubmit(event)">
                <input type="hidden" name="user_id" value="<?= $currentUser['id'] ?? 0 ?>">

                <div class="flex flex-col lg:flex-row gap-8">
                    <div class="w-full lg:w-2/3 bg-white dark:bg-white/5 p-6 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-bold mb-2">Họ và tên <span class="text-red-500">*</span></label>
                                <input type="text" name="fullname"
                                    class="w-full rounded-lg border-gray-300 dark:bg-white/10 p-3 <?= !empty($nameReadonlyAttr) ? 'bg-gray-100 cursor-not-allowed' : 'bg-white' ?>" 
                                    required
                                    value="<?= htmlspecialchars($nameValue) ?>"
                                    placeholder="Nhập họ tên người nhận"
                                    <?= $nameReadonlyAttr ?>>
                            </div>
                            <div>
                                <label class="block text-sm font-bold mb-2">Số điện thoại <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone" id="phone_input"
                                    class="w-full rounded-lg border-gray-300 dark:bg-white/10 p-3 <?= !empty($phoneReadonlyAttr) ? 'bg-gray-100 cursor-not-allowed' : 'bg-white' ?>" 
                                    required
                                    value="<?= htmlspecialchars($phoneValue) ?>"
                                    placeholder="Nhập số điện thoại"
                                    <?= $phoneReadonlyAttr ?>>
                            </div>
                        </div>

                     <div class="mb-4">
    <label class="block text-sm font-bold mb-2">Địa chỉ nhận hàng <span class="text-red-500">*</span></label>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
        <select id="tinh" class="w-full rounded-lg border-gray-300 dark:bg-white/10 p-3" title="Chọn Tỉnh Thành">
            <option value="0">-- Chọn Tỉnh Thành --</option>
        </select>

        <select id="quan" class="w-full rounded-lg border-gray-300 dark:bg-white/10 p-3" title="Chọn Phường Xã">
            <option value="0">-- Chọn Phường Xã --</option>
        </select>
    </div>

    <input type="text" id="sonha" class="w-full rounded-lg border-gray-300 dark:bg-white/10 p-3" 
           placeholder="Số nhà, tên đường cụ thể..." oninput="updateAddressString()">

    <input type="hidden" name="address" id="full_address" required>
</div>
                        <div class="mb-6">
                            <label class="block text-sm font-bold mb-2">Ghi chú (Tùy chọn)</label>
                            <textarea name="note" class="w-full rounded-lg border-gray-300 dark:bg-white/10 h-24 p-3" placeholder="Ví dụ: Giao hàng giờ hành chính..."></textarea>
                        </div>

                        <h3 class="text-xl font-bold mb-4 border-t pt-4">Phương thức thanh toán</h3>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                                <input type="radio" name="payment_method" value="cod" checked class="text-primary focus:ring-primary w-5 h-5">
                                <span class="material-symbols-outlined text-green-600 text-3xl">payments</span>
                                <div>
                                    <p class="font-bold">Thanh toán khi nhận hàng (COD)</p>
                                    <p class="text-sm text-gray-500">Nhận hàng rồi mới trả tiền</p>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                                <input type="radio" name="payment_method" value="vnpay" class="text-primary focus:ring-primary w-5 h-5">
                                <img src="upload/0oxhzjmxbksr1686814746087.png" class="w-8 h-8 object-contain rounded" alt="VNPAY">
                                <div>
                                    <p class="font-bold text-[#006A7C]">Thanh toán qua cổng VNPAY</p>
                                    <p class="text-sm text-gray-500">Thẻ ATM / QR Code / Ví điện tử</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="w-full lg:w-1/3">
                        <div class="bg-white dark:bg-background-dark rounded-xl border p-6 sticky top-10 shadow-sm">
                            <h3 class="font-bold text-lg mb-4">Đơn hàng của bạn</h3>
                            <div class="space-y-2 max-h-60 overflow-y-auto mb-4 border-b pb-4">
                                <?php foreach($cart as $item): ?>
                                <div class="flex justify-between text-sm py-1 border-b border-gray-100 last:border-0">
                                    <span><?= $item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?></span>
                                    <span class="font-medium"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="flex justify-between font-bold text-xl mb-6">
                                <span>Tổng thanh toán:</span>
                                <span class="text-red-600"><?= number_format($totalPrice, 0, ',', '.') ?> đ</span>
                            </div>
                            <button type="submit"
                                class="w-full bg-primary text-gray-900 font-bold py-3 rounded-lg hover:bg-yellow-400 transition-all flex justify-center items-center gap-2 cursor-pointer shadow-md">
                                <span>Xác nhận đặt hàng</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div id="confirm-modal" class="fixed inset-0 z-50 hidden" style="background-color: rgba(0,0,0,0.5);">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 transform transition-all scale-100">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4">
                        <span class="material-symbols-outlined text-blue-600 text-2xl">person_search</span>
                    </div>
                    <h3 class="text-lg leading-6 font-bold text-gray-900 mb-2">Số điện thoại đã tồn tại</h3>
                    <p class="text-sm text-gray-500 mb-6">
                        Số <strong id="modal-phone" class="text-gray-800"></strong> 
                        đã thuộc về tài khoản <strong id="modal-name" class="text-blue-600"></strong>.
                        <br>Đây có phải là bạn không?
                    </p>
                </div>
                <div class="flex flex-col gap-3">
                    <button type="button" onclick="redirectToLogin()" class="w-full inline-flex justify-center rounded-lg border border-transparent px-4 py-3 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 focus:outline-none shadow-lg hover:shadow-xl transition-all">
                        Đúng, Đăng nhập ngay
                    </button>
                    <button type="button" onclick="closeModalAndSubmit()" class="w-full inline-flex justify-center rounded-lg border border-gray-300 px-4 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none transition-all">
                        Không phải tôi (Mua tiếp)
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="https://esgoo.net/scripts/jquery.js"></script>
<script>
      $(document).ready(function() {
        // 1. Lấy danh sách Tỉnh Thành (API NEW)
        $.getJSON('https://esgoo.net/api-tinhthanh-new/1/0.htm', function(data_tinh) {
            if (data_tinh.error == 0) {
                $.each(data_tinh.data, function(key_tinh, val_tinh) {
                    // Lưu tên vào data-fullname để lát nối chuỗi
                    $("#tinh").append('<option value="' + val_tinh.id + '" data-fullname="' + val_tinh.full_name + '">' + val_tinh.full_name + '</option>');
                });
            }
        });

        // 2. Khi thay đổi Tỉnh -> Lấy danh sách Phường Xã (API NEW - Cấp 2)
        $("#tinh").change(function(e) {
            var idtinh = $(this).val();
            
            // Reset dropdown Phường Xã
            $("#quan").html('<option value="0">-- Chọn Phường Xã --</option>');
            
            if (idtinh != "0") {
                $.getJSON('https://esgoo.net/api-tinhthanh-new/2/' + idtinh + '.htm', function(data_quan) {
                    if (data_quan.error == 0) {
                        $.each(data_quan.data, function(key_quan, val_quan) {
                            $("#quan").append('<option value="' + val_quan.id + '" data-fullname="' + val_quan.full_name + '">' + val_quan.full_name + '</option>');
                        });
                    }
                });
            }
            // Cập nhật chuỗi ngay khi chọn tỉnh
            updateAddressString();
        });

        // 3. Khi thay đổi Phường Xã -> Cập nhật chuỗi
        $("#quan").change(function(e) {
            updateAddressString();
        });
    });

    // 4. HÀM NỐI CHUỖI ĐỊA CHỈ (QUAN TRỌNG NHẤT)
    function updateAddressString() {
        // Lấy tên hiển thị (full_name) từ attribute data-fullname
        var tenTinh = $("#tinh option:selected").data("fullname") || "";
        var tenPhuongXa = $("#quan option:selected").data("fullname") || "";
        var soNha = $("#sonha").val();

        // Logic nối chuỗi: Số nhà, Phường Xã, Tỉnh
        var parts = [];
        if (soNha) parts.push(soNha);
        if (tenPhuongXa && tenPhuongXa !== "-- Chọn Phường Xã --") parts.push(tenPhuongXa);
        if (tenTinh && tenTinh !== "-- Chọn Tỉnh Thành --") parts.push(tenTinh);

        // Nối lại thành 1 chuỗi duy nhất
        var finalAddress = parts.join(", ");

        // Gán vào input ẩn để gửi đi
        $("#full_address").val(finalAddress);
        
        // Log kiểm tra
        // console.log(finalAddress);
    }
    // Hàm JS để update giỏ hàng (Giữ nguyên)
    function updateQty(id, delta) {
        let input = document.getElementById('qty_' + id);
        if(!input) return;
        let newQty = parseInt(input.value) + delta;
        if (newQty < 1) return;
        input.value = newQty;
        sendAjax(id, newQty);
    }
    function inputQty(id) {
        let input = document.getElementById('qty_' + id);
        let newQty = parseInt(input.value);
        if (isNaN(newQty) || newQty < 1) { newQty = 1; input.value = 1; }
        sendAjax(id, newQty);
    }
    function sendAjax(id, qty) {
        fetch('?page=ajax_update_cart', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, qty: qty })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const subEl = document.getElementById('subtotal_' + id);
                const totalEl = document.getElementById('cart_total');
                const totalSubEl = document.getElementById('cart_total_sub');
                if(subEl) subEl.innerText = data.subtotal;
                if(totalEl) totalEl.innerText = data.total_cart;
                if(totalSubEl) totalSubEl.innerText = data.total_cart;
            } else { alert(data.message || 'Lỗi cập nhật'); }
        })
        .catch(err => console.log(err));
    }

    function showCheckoutForm() {
        const cartSec = document.getElementById('cart-section');
        const checkoutSec = document.getElementById('checkout-section');
        cartSec.style.opacity = '0';
        setTimeout(() => {
            cartSec.classList.add('hidden');
            checkoutSec.classList.remove('hidden');
            checkoutSec.style.opacity = '0';
            setTimeout(() => {
                checkoutSec.style.transition = 'opacity 0.5s ease';
                checkoutSec.style.opacity = '1';
            }, 50);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }, 200);
    }
    function backToCart() {
        const cartSec = document.getElementById('cart-section');
        const checkoutSec = document.getElementById('checkout-section');
        checkoutSec.style.opacity = '0';
        setTimeout(() => {
            checkoutSec.classList.add('hidden');
            cartSec.classList.remove('hidden');
            setTimeout(() => {
                cartSec.style.transition = 'opacity 0.5s ease';
                cartSec.style.opacity = '1';
            }, 50);
        }, 200);
    }
    function handleCheckoutClick() {
        showCheckoutForm();
    }

    // JS Check SĐT (Giữ nguyên)
    let isPhoneChecked = false;

function handleFormSubmit(event) {
    // 1. Cập nhật địa chỉ Full trước khi làm bất cứ điều gì
    updateAddressString(); 

    // 2. Nếu địa chỉ trống (người dùng chưa chọn tỉnh/huyện), chặn lại và báo lỗi
    let fullAddr = document.getElementById('full_address').value;
    if (!fullAddr || fullAddr.trim() === "") {
        alert("Vui lòng chọn đầy đủ Tỉnh/Thành, Quận/Huyện và nhập địa chỉ.");
        event.preventDefault();
        return false;
    }

    // 3. Logic cũ (Check Login, Check SĐT...)
    <?php if ($isLoggedIn) echo 'return true;'; ?>

    if (isPhoneChecked) {
        return true;
    }

    event.preventDefault();

    let phone = document.getElementById('phone_input').value.trim();
    let phoneRegex = /(84|0[3|5|7|8|9])+([0-9]{8})\b/;

    if (phone.length >= 10 && phoneRegex.test(phone)) {
        fetch('?page=ajax_check_phone', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: phone })
        })
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                showConfirmModal(phone, data.name);
            } else {
                isPhoneChecked = true;
                document.getElementById('payment-form').submit();
            }
        })
        .catch(err => {
            isPhoneChecked = true;
            document.getElementById('payment-form').submit();
        });
    } else {
        // SĐT sai định dạng -> cứ để submit cho HTML5 validate (hoặc alert lỗi)
        isPhoneChecked = true; 
        document.getElementById('payment-form').submit();
    }
}
    function showConfirmModal(phone, name) {
        document.getElementById('modal-phone').innerText = phone;
        document.getElementById('modal-name').innerText = name;
        document.getElementById('confirm-modal').classList.remove('hidden');
    }

    function redirectToLogin() {
        window.location.href = '?page=login'; 
    }

    function closeModalAndSubmit() {
        document.getElementById('confirm-modal').classList.add('hidden');
        isPhoneChecked = true;
        document.getElementById('payment-form').submit();
    }
</script>
<style>
    #cart-section, #checkout-section { transition: opacity 0.3s ease-in-out; }
</style>