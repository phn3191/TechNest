<main class="flex-1 p-8">
    <div class="flex flex-col max-w-7xl mx-auto gap-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-text-light-primary dark:text-text-dark-primary text-4xl font-black leading-tight tracking-tight">
                Quản lý người dùng
            </p>
            <a href="?page=addUser"
                class="flex items-center justify-center gap-2 overflow-hidden rounded-lg h-10 px-4 bg-primary text-text-light-primary text-sm font-bold leading-normal tracking-[0.015em]">
                <span class="material-symbols-outlined">add</span>
                <span class="truncate">Thêm khách hàng mới</span>
            </a>
        </div>

        <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark">
            <div class="p-4 flex flex-wrap items-center justify-between gap-4 border-b border-border-light dark:border-border-dark">
                <label class="flex flex-col h-12 w-full max-w-md">
                    <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                        <div class="text-text-light-secondary dark:text-text-dark-secondary flex bg-background-light dark:bg-background-dark items-center justify-center pl-4 rounded-l-lg border border-border-light dark:border-border-dark border-r-0">
                            <span class="material-symbols-outlined">search</span>
                        </div>
                        <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50 bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark h-full placeholder:text-text-light-secondary dark:placeholder:text-text-dark-secondary px-4 rounded-l-none border-l-0 text-base font-normal leading-normal"
                            placeholder="Tìm kiếm theo tên hoặc email" value="" />
                    </div>
                </label>
            </div>

            <div class="@container overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-background-light dark:bg-background-dark">
                        <tr class="border-b border-border-light dark:border-border-dark">
                            <th class="px-4 py-3 text-left text-text-light-secondary dark:text-text-dark-secondary text-sm font-medium leading-normal w-20">Ảnh</th>
                            <th class="px-4 py-3 text-left text-text-light-secondary dark:text-text-dark-secondary text-sm font-medium leading-normal">Người dùng</th>
                            <th class="px-4 py-3 text-left text-text-light-secondary dark:text-text-dark-secondary text-sm font-medium leading-normal">Email</th>
                            <th class="px-4 py-3 text-left text-text-light-secondary dark:text-text-dark-secondary text-sm font-medium leading-normal whitespace-nowrap">Số điện thoại</th>
                            <th class="px-4 py-3 text-left text-text-light-secondary dark:text-text-dark-secondary text-sm font-medium leading-normal">Vai trò</th>
                            <th class="px-4 py-3 text-left text-text-light-secondary dark:text-text-dark-secondary text-sm font-medium leading-normal">Trạng thái</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach($allUser as $row): ?>
                            <?php
                                if($row['role'] == 'admin') continue;
                                $dbAvatar = $row['avatar'];
                                $finalAvatar = empty($dbAvatar) ? "https://ui-avatars.com/api/?name=" . urlencode($row['name']) . "&background=random&color=fff" : (strpos($dbAvatar, 'http') === 0 ? $dbAvatar : "upload/users/" . $dbAvatar);
                            ?>

                            <tr class="border-b border-border-light dark:border-border-dark hover:bg-primary/10 transition-colors">
                                <td class="h-[72px] px-4 py-2">
                                    <div class="w-10 h-10 rounded-full border border-border-light dark:border-border-dark shadow-sm overflow-hidden">
                                        <img src="<?php echo $finalAvatar; ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                </td>

                                <td class="h-[72px] px-4 py-2 text-text-light-primary dark:text-text-dark-primary text-sm font-bold leading-normal">
                                    <?= htmlspecialchars($row['name']) ?>
                                </td>

                                <td class="h-[72px] px-4 py-2 text-text-light-secondary dark:text-text-dark-secondary text-sm font-normal leading-normal">
                                    <?= htmlspecialchars($row['email']) ?>
                                </td>

                                <td class="h-[72px] px-4 py-2 text-text-light-secondary dark:text-text-dark-secondary text-sm font-normal leading-normal whitespace-nowrap">
                                    <?= htmlspecialchars($row['phone'] ?? 'N/A') ?>
                                </td>

                                <td class="h-[72px] px-4 py-2">
                                    <span class="inline-flex items-center justify-center rounded-full h-8 px-4 bg-[#E5E7EB] dark:bg-white/10 text-text-light-primary dark:text-text-dark-primary text-sm font-medium">
                                        <?= $row['role'] == 'admin' ? 'Quản lý' : 'Khách hàng' ?>
                                    </span>
                                </td>

                                <td class="h-[72px] px-4 py-2">
                                    <label class="flex items-center cursor-pointer select-none relative w-12 h-6" for="toggle-<?= $row['id'] ?>">
                                        <input
                                            type="checkbox"
                                            id="toggle-<?= $row['id'] ?>"
                                            class="sr-only toggle-checkbox"
                                            data-id="<?= $row['id'] ?>"
                                            <?= ($row['status'] == 1) ? 'checked' : '' ?>
                                        />
                                        <div class="block bg-gray-300 w-12 h-6 rounded-full toggle-label absolute top-0 left-0"></div>
                                        <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full shadow-sm z-10"></div>
                                    </label>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-4 flex flex-wrap items-center justify-between gap-4">
                <p class="text-text-light-secondary dark:text-text-dark-secondary text-sm font-normal leading-normal">
                    Hiển thị danh sách
                </p>
                <div class="flex items-center gap-2">
                    <button class="flex items-center justify-center rounded-lg h-10 px-4 border border-border-light dark:border-border-dark text-text-light-primary dark:text-text-dark-primary text-sm font-medium">Trước</button>
                    <button class="flex items-center justify-center rounded-lg h-10 px-4 border border-border-light dark:border-border-dark text-text-light-primary dark:text-text-dark-primary text-sm font-medium">Sau</button>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .toggle-checkbox:checked + .toggle-label { background-color: #FFD700 !important; }
    .toggle-checkbox:checked ~ .dot { left: 1.75rem !important; background-color: #ffffff; }
    .toggle-label, .dot { transition: all 0.3s ease-in-out; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll('.toggle-checkbox');

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const userId = checkbox.getAttribute('data-id');
            const status = checkbox.checked ? '1' : '2';

            console.log("Đang gửi: ID=" + userId + ", Status=" + status);

            let formData = new FormData();
            formData.append('id', userId);
            formData.append('status', status);

            // [QUAN TRỌNG] Tên page phải trùng với function trong AdminController
            fetch('admin.php?page=ajax_update_user_status', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Mạng lỗi');
                return response.json();
            })
            .then(data => {
                if(data.success) {
                    console.log('Update thành công!');
                } else {
                    alert('Lỗi: ' + data.message);
                    this.checked = !this.checked;
                }
            })
            .catch(error => {
                console.error('Lỗi hệ thống:', error);
                this.checked = !this.checked;
            });
        });
    });
});
</script>