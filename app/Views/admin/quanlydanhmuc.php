<main class="flex-1 p-8">
    <div class="w-full max-w-7xl mx-auto">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <h1 class="text-3xl font-bold dark:text-white">Quản lý Danh mục</h1>
            <a href="?page=addcategory" class="bg-primary px-4 py-2 rounded font-bold flex items-center gap-2 hover:opacity-90">
                <span class="material-symbols-outlined">add</span> Thêm mới
            </a>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left dark:text-gray-300">
                    <thead class="bg-gray-100 dark:bg-zinc-800 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Tên danh mục</th>
                            <th class="px-6 py-3">Hình ảnh</th>
                            <th class="px-6 py-3">Trạng thái</th>
                            <th class="px-6 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dsdm as $dm):
                            // Nếu DB cũ chưa có status thì mặc định là 1
                            $status = isset($dm['status']) ? $dm['status'] : 1;
                        ?>
                        <tr class="border-b dark:border-zinc-800 hover:bg-gray-50 dark:hover:bg-zinc-800/50 transition">
                            <td class="px-6 py-4"><?= $dm['id'] ?></td>
                            <td class="px-6 py-4 font-bold"><?= htmlspecialchars($dm['name']) ?></td>
                            <td class="px-6 py-4">
                                <img src="upload/dmsp/<?= $dm['image'] ?>" class="w-12 h-12 object-cover rounded border">
                            </td>

                            <td class="px-6 py-4">
                                <select onchange="updateStatus(<?= $dm['id'] ?>, this.value)"
                                        class="cursor-pointer text-xs font-bold py-1 px-3 rounded-full border-none focus:ring-2 focus:ring-primary
                                        <?= $status == 1 ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-800' ?>">
                                    <option value="1" <?= $status == 1 ? 'selected' : '' ?>>Đang hoạt động</option>
                                    <option value="0" <?= $status == 0 ? 'selected' : '' ?>>Đã ẩn</option>
                                </select>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a href="?page=updatedanhmuc&idedit=<?= $dm['id'] ?>" class="text-blue-500 hover:text-blue-700 mr-3" title="Sửa">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>

                                <?php if($status == 1): ?>
                                    <button onclick="updateStatus(<?= $dm['id'] ?>, 0)" class="text-gray-400 hover:text-red-500" title="Ẩn danh mục">
                                        <span class="material-symbols-outlined">visibility_off</span>
                                    </button>
                                <?php else: ?>
                                    <button onclick="updateStatus(<?= $dm['id'] ?>, 1)" class="text-gray-400 hover:text-green-500" title="Hiện danh mục">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-4 flex justify-between items-center border-t dark:border-zinc-800">
                <span class="text-sm text-gray-500">Trang <?= $page ?> / <?= $total_pages ?></span>
                <div class="flex gap-1">
                    <?php if ($page > 1): ?>
                        <a href="?page=quanlydanhmuc&p=<?= $page - 1 ?>" class="px-3 py-1 border rounded hover:bg-gray-100 dark:border-zinc-700 dark:hover:bg-zinc-800">Prev</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=quanlydanhmuc&p=<?= $i ?>"
                           class="px-3 py-1 border rounded <?= $i == $page ? 'bg-primary text-white font-bold' : 'hover:bg-gray-100 dark:border-zinc-700 dark:hover:bg-zinc-800' ?>">
                           <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=quanlydanhmuc&p=<?= $page + 1 ?>" class="px-3 py-1 border rounded hover:bg-gray-100 dark:border-zinc-700 dark:hover:bg-zinc-800">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Hàm gọi AJAX cập nhật
function updateStatus(id, newStatus) {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('status', newStatus);

    fetch('admin.php?page=ajax_update_category_status', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Reload trang để cập nhật giao diện (màu sắc, icon)
            location.reload();
        } else {
            alert('Lỗi: ' + (data.message || 'Không xác định'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Lỗi kết nối server');
    });
}
</script>