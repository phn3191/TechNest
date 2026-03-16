<main class="flex-1 p-8">
    <div class="flex flex-col max-w-4xl mx-auto gap-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="?page=quanlyuser" 
                   class="flex items-center justify-center w-10 h-10 rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-light-primary dark:text-text-dark-primary hover:bg-primary/10 transition-colors">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <p class="text-text-light-primary dark:text-text-dark-primary text-3xl font-black leading-tight tracking-tight">
                    Chỉnh sửa thông tin: <?= htmlspecialchars($user['name']) ?>
                </p>
            </div>
        </div>

        <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 md:p-8">
           
           <form id="edit-user-form" action="?page=editUser&id=<?= $user['id'] ?>" method="POST" enctype="multipart/form-data" class="flex flex-col gap-8">
                
                <div class="flex flex-col items-center gap-4">
                    <div class="relative group">
                        <div class="w-32 h-32 rounded-full border-4 border-border-light dark:border-border-dark overflow-hidden bg-background-light dark:bg-background-dark flex items-center justify-center relative">
                            
                            <?php 
                                $avatarDisplay = !empty($user['avatar']) ? $user['avatar'] : 'https://via.placeholder.com/150?text=Avatar';
                                $opacityClass = !empty($user['avatar']) ? '' : 'opacity-50'; 
                            ?>
                            
                            <img id="avatar-preview" src="<?= $avatarDisplay ?>" class="w-full h-full object-cover <?= $opacityClass ?>" />
                            
                            <div id="avatar-placeholder" class="absolute inset-0 flex items-center justify-center text-text-light-secondary dark:text-text-dark-secondary <?= !empty($user['avatar']) ? 'hidden group-hover:flex bg-black/30 text-white' : '' ?>">
                                <span class="material-symbols-outlined text-4xl">add_a_photo</span>
                            </div>
                        </div>
                        
                        <input type="file" name="avatar" id="avatar" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        
                        <input type="hidden" name="old_avatar" value="<?= $user['avatar'] ?>">
                    </div>
                    <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">Nhấn vào ảnh để thay đổi (Bỏ qua nếu không đổi)</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Họ và tên <span class="text-danger">*</span></span>
                        <input id="name" type="text" name="name" required
                            value="<?= htmlspecialchars($user['name']) ?>"
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Email <span class="text-danger">*</span></span>
                        <input id="email" type="email" name="email" required
                            value="<?= htmlspecialchars($user['email']) ?>"
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Mật khẩu mới</span>
                        <input id="password" type="password" name="password"
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50"
                            placeholder="Để trống nếu giữ nguyên mật khẩu cũ" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Xác nhận mật khẩu mới</span>
                        <input id="confirm-password" type="password" name="confirm_password"
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50"
                            placeholder="••••••••" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Vai trò</span>
                        <div class="relative">
                            <select name="role" class="form-select w-full h-12 appearance-none rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50 cursor-pointer">
                                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>Khách hàng</option>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Quản trị viên (Admin)</option>
                            </select>
                            
                        </div>
                    </label>

                    <div class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Trạng thái</span>
                        <div class="h-12 flex items-center">
                            <label class="flex items-center cursor-pointer">
                                <div class="relative">
                                    <input type="checkbox" name="status" class="sr-only toggle-checkbox"  />
                                    <div class="block bg-border-light dark:bg-border-dark w-12 h-6 rounded-full toggle-label transition-colors"></div>
                                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform"></div>
                                </div>
                                <span class="ml-3 text-sm font-medium text-text-light-primary dark:text-text-dark-primary">Hoạt động</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="h-px w-full bg-border-light dark:bg-border-dark"></div>

                <div class="flex items-center justify-end gap-4">
                    <a href="?page=users" class="flex items-center justify-center h-10 px-6 rounded-lg border border-border-light dark:border-border-dark text-text-light-primary dark:text-text-dark-primary font-bold hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                        Hủy bỏ
                    </a>
                    <button type="submit" class="flex items-center justify-center gap-2 h-10 px-6 rounded-lg bg-primary text-text-light-primary font-bold hover:brightness-95 transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">save</span>
                        Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<style>
    .toggle-checkbox:checked + .toggle-label { background-color: #FFD700; }
    .toggle-checkbox:checked + .toggle-label + .dot { transform: translateX(1.5rem); }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('edit-user-form');
    if (!form) return;

    // Xem trước ảnh khi user chọn ảnh mới
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatar-preview');
    
    if(avatarInput) {
        avatarInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.remove('opacity-50');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Xử lý Submit Form
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm-password').value;

        // Validate mật khẩu (chỉ check nếu user có nhập pass mới)
        if (password !== "" && password !== confirm) {
            alert("Mật khẩu xác nhận không khớp!");
            return;
        }

        const formData = new FormData(form);
        const url = form.action; // Lấy action từ form (có chứa id)

        fetch(url, { 
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.includes('success')) {
                alert("Cập nhật thành công!");
                window.location.href = '?page=quanlyuser';
            } else {
                console.log(data);
                alert("Lỗi cập nhật hoặc không có thay đổi nào.");
            }
        })
        .catch(error => {
            console.error('Lỗi:', error);
            alert("Lỗi kết nối server.");
        });
    });
});
</script>