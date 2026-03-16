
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

// 3. XỬ LÝ AVATAR (Nếu không có ảnh thì dùng ảnh mặc định theo tên)
$user = $_SESSION['user'];
$dbAvatar = $user['avatar']; // Lấy chuỗi trong database ra

// --- LOGIC PHÂN LOẠI 3 TRƯỜNG HỢP ---

if (empty($dbAvatar)) {
    // TRƯỜNG HỢP 1: Không có ảnh -> Dùng ảnh tạo theo tên
    $finalAvatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=random&color=fff";

} elseif (strpos($dbAvatar, 'http') === 0) {
    // TRƯỜNG HỢP 2: Ảnh Google (Bắt đầu bằng chữ 'http') -> Dùng nguyên link
    $finalAvatar = $dbAvatar;

} else {
    // TRƯỜNG HỢP 3: Ảnh Upload (Chỉ có tên file) -> Nối thêm thư mục vào
    $finalAvatar = "upload/users/" . $dbAvatar;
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
                                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-gray-900 dark:text-white" href="?page=profile">
                                        <span class="material-symbols-outlined fill">person</span>
                                        <p class="text-sm font-medium leading-normal">Hồ sơ</p>
                                    </a>
                                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/10 transition-colors duration-200" href="?page=orders">
                                        <span class="material-symbols-outlined">package_2</span>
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
                                    Tài khoản của bạn
                                </p>
                            </div>

                            <div class="bg-white dark:bg-[#23200f] p-6 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                                <div class="flex w-full flex-col gap-6 @container @[520px]:flex-row @[520px]:justify-between @[520px]:items-center">
                                    <div class="flex gap-4 items-center">
                                        <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full min-h-24 w-24 md:min-h-32 md:w-32 border-4 border-white dark:border-gray-800 shadow-md" 
                                             style='background-image: url("<?php echo $finalAvatar; ?>");'>
                                        </div>
                                        
                                        <div class="flex flex-col justify-center">
                                            <p class="text-gray-900 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em]">
                                                <?php echo htmlspecialchars($user['name']); ?>
                                            </p>
                                            <p class="text-gray-500 dark:text-gray-400 text-base font-normal leading-normal">
                                                <?php echo htmlspecialchars($user['email']); ?>
                                            </p>
                                           
                                        </div>
                                    </div>
                                    
                                    <button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-black text-sm font-bold leading-normal tracking-[0.015em] w-full max-w-[480px] @[520px]:w-auto hover:brightness-90 transition-all duration-200 shadow-sm">
                                        <span class="truncate">Cập nhật thông tin</span>
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-white dark:bg-[#23200f] p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <h3 class="font-bold text-lg mb-4">Thông tin cá nhân</h3>
                                    <div class="space-y-3">
                                        <div>
                                            <p class="text-sm text-gray-500">Họ và tên</p>
                                            <p class="font-medium"><?php echo htmlspecialchars($user['name']); ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Email</p>
                                            <p class="font-medium"><?php echo htmlspecialchars($user['email']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>
</div>
