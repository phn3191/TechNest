<?php
// 1. XỬ LÝ LOGIC PHP
$reviewModel = new Review();


if(isset($_SESSION['user'])) {
// 2. LẤY THÔNG TIN TỪ SESSION
$user = $_SESSION['user'];

// 3. XỬ LÝ AVATAR (Nếu không có ảnh thì dùng ảnh mặc định theo tên)
$user = $_SESSION['user'];
$dbAvatar = $user['avatar']; // Lấy chuỗi trong database ra

// --- LOGIC PHÂN LOẠI 3 TRƯỜNG HỢP ---


}
// Lấy danh sách hiển thị
$reviews = $reviewModel->getAllReviewsForAdmin();
?>

<main class="flex-1 p-6 lg:p-8 bg-gray-50 dark:bg-black/10">
    <div class="w-full max-w-7xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight">Quản lý đánh giá</h1>
                <p class="text-sm text-gray-500 mt-1">Kiểm duyệt ý kiến khách hàng (Ẩn các đánh giá spam/vi phạm).</p>
            </div>
            
            <div class="bg-white dark:bg-white/5 px-4 py-2 rounded-lg border border-gray-200 dark:border-white/10 shadow-sm">
                <span class="block text-xs text-gray-500 uppercase font-bold">Tổng số</span>
                <span class="text-xl font-black text-primary"><?= count($reviews) ?></span>
            </div>
        </div>

        <div class="bg-white dark:bg-[#1e1e1e] rounded-xl border border-gray-200 dark:border-white/10 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 dark:bg-white/5 border-b border-gray-100 dark:border-white/10">
                        <tr>
                            <th class="px-6 py-4 font-bold w-[30%]">Sản phẩm</th>
                            <th class="px-6 py-4 font-bold w-[20%]">Khách hàng</th>
                            <th class="px-6 py-4 font-bold w-[40%]">Nội dung đánh giá</th>
                            <th class="px-6 py-4 font-bold text-center w-[10%]">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                        <?php if (empty($reviews)): ?>
                            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Chưa có đánh giá nào.</td></tr>
                        <?php else: ?>
                            <?php foreach ($reviews as $rv): ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                                    
                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-start gap-3">
                                            <div class="w-12 h-12 rounded-lg border border-gray-200 overflow-hidden flex-shrink-0">
                                                <img src="upload/sp/<?= $rv['product_img'] ?>" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800 dark:text-white line-clamp-2 text-xs leading-5">
                                                    <?= htmlspecialchars($rv['product_name']) ?>
                                                </p>
                                                <span class="text-[10px] text-gray-400">ID SP: #<?= $rv['product_id'] ?></span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-center gap-2">
                                            <?php if(!empty($rv['user_avatar'])): 
                                                $dbAvatar=$rv['user_avatar'];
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
                                                <img src="<?=$finalAvatar?> " class="w-8 h-8 rounded-full object-cover border border-gray-100">
                                            <?php else: ?>
                                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                                    <?= strtoupper(substr($rv['user_name'], 0, 1)) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <p class="font-bold text-gray-700 dark:text-gray-200 text-sm"><?= htmlspecialchars($rv['user_name']) ?></p>
                                                <p class="text-[10px] text-gray-400"><?= date('d/m/Y H:i', strtotime($rv['create_at'])) ?></p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        <div class="flex text-yellow-400 mb-1.5 items-center">
                                            <?php for($i=1; $i<=5; $i++) echo ($i <= $rv['rating']) ? '★' : '☆'; ?>
                                            <span class="ml-2 text-xs text-gray-400 font-medium text-black">(<?= $rv['rating'] ?> sao)</span>
                                        </div>
                                        <div class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed bg-gray-50 dark:bg-white/5 p-3 rounded-lg border border-gray-100 dark:border-white/5">
                                            <?= nl2br(htmlspecialchars($rv['comment'])) ?>
                                        </div>
                                    </td>
<td class="px-6 py-4 align-top text-center">
    <div class="flex flex-col items-center justify-center h-full">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" class="sr-only peer" 
                onchange="updateReviewStatus(<?= $rv['id'] ?>, this)" 
                <?= $rv['status'] == 1 ? 'checked' : '' ?>>
            
            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer 
                        dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full 
                        peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] 
                        after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full 
                        after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-500">
            </div>
        </label>
        
        <span class="mt-1 text-[10px] font-bold uppercase status-label <?= $rv['status'] == 1 ? 'text-green-600' : 'text-gray-400' ?>">
            <?= $rv['status'] == 1 ? 'Hiển thị' : 'Đã ẩn' ?>
        </span>
    </div>
</td>

                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    function updateReviewStatus(reviewId, checkbox) {
        // 1. Lấy trạng thái MỚI dựa trên việc checkbox có được tick hay không
        // Nếu checked -> status = 1 (Hiện), ngược lại = 0 (Ẩn)
        const newStatus = checkbox.checked ? 1 : 0;
        
        // Lấy thẻ span chứa chữ "Hiển thị/Đã ẩn" nằm ngay sau cái label
        const statusLabel = checkbox.closest('div').querySelector('.status-label');

        // 2. Gửi AJAX
        const formData = new FormData();
        formData.append('action', 'update_status'); // Tên action khớp với PHP ở trên
        formData.append('review_id', reviewId);
        formData.append('status', newStatus);

        fetch('?page=update_statusreview', { // Gửi về chính trang hiện tại
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // 3. Cập nhật giao diện MƯỢT MÀ (Không reload)
                if(newStatus == 1) {
                    statusLabel.innerText = 'Hiển thị';
                    statusLabel.classList.remove('text-gray-400');
                    statusLabel.classList.add('text-green-600');
                } else {
                    statusLabel.innerText = 'Đã ẩn';
                    statusLabel.classList.remove('text-green-600');
                    statusLabel.classList.add('text-gray-400');
                }
                // Có thể thêm Toast thông báo nhỏ ở đây nếu thích
                console.log('Đã cập nhật trạng thái: ' + newStatus);
            } else {
                // Nếu lỗi server -> Bật ngược lại nút gạt về cũ
                checkbox.checked = !checkbox.checked;
                alert('Lỗi cập nhật dữ liệu!');
            }
        })
        .catch(err => {
            console.error(err);
            // Nếu lỗi mạng -> Bật ngược lại nút gạt
            checkbox.checked = !checkbox.checked;
            alert('Lỗi kết nối server!');
        });
    }
</script>