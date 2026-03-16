
<main class="flex-1 p-8">
    <div class="flex flex-col max-w-4xl mx-auto gap-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="?page=quanlyuser" 
                   class="flex items-center justify-center w-10 h-10 rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-light-primary dark:text-text-dark-primary hover:bg-primary/10 transition-colors">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <p class="text-text-light-primary dark:text-text-dark-primary text-3xl font-black leading-tight tracking-tight">
                    Thêm người dùng mới
                </p>
            </div>
        </div>

        <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark p-6 md:p-8">
           
           <form id="add-user-form" action="?page=addUser" method="POST" enctype="multipart/form-data" class="flex flex-col gap-8">
                
                <div class="flex flex-col items-center gap-4">
                    <div class="relative group">
                        <div class="w-32 h-32 rounded-full border-4 border-border-light dark:border-border-dark overflow-hidden bg-background-light dark:bg-background-dark flex items-center justify-center relative">
                            <img src="https://via.placeholder.com/150?text=Avatar" alt="Avatar" class="w-full h-full object-cover opacity-50" />
                            <div class="absolute inset-0 flex items-center justify-center text-text-light-secondary dark:text-text-dark-secondary">
                                <span class="material-symbols-outlined text-4xl">add_a_photo</span>
                            </div>
                        </div>
                        <input type="file" name="avatar" id="avatar" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                    <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">Tải ảnh đại diện (Tùy chọn)</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Họ và tên <span class="text-danger">*</span></span>
                        <input id="name" type="text" name="name" required
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50"
                            placeholder="Nhập họ và tên" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Email <span class="text-danger">*</span></span>
                        <input id="email" type="email" name="email" required
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50"
                            placeholder="example@email.com" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Mật khẩu <span class="text-danger">*</span></span>
                        <input id="password" type="password" name="password" required
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50"
                            placeholder="••••••••" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Xác nhận mật khẩu <span class="text-danger">*</span></span>
                        <input id="confirm-password" type="password" name="confirm_password" required
                            class="form-input h-12 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50"
                            placeholder="••••••••" />
                    </label>

                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Vai trò</span>
                        <div class="relative">
                            <select name="role" class="form-select w-full h-12 appearance-none rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-4 text-text-light-primary dark:text-text-dark-primary focus:outline-none focus:ring-2 focus:ring-primary/50 cursor-pointer">
                                <option value="user">Khách hàng</option>
                                <option value="admin">Quản trị viên (Admin)</option>
                            </select>
                          
                        </div>
                    </label>

                    <div class="flex flex-col gap-2">
                        <span class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Trạng thái</span>
                        <div class="h-12 flex items-center">
                            <label class="flex items-center cursor-pointer">
                                <div class="relative">
                                    <input type="checkbox" name="status" class="sr-only toggle-checkbox" checked />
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
                        Lưu người dùng
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
<style>
    .toggle-checkbox:checked + .toggle-label {
        background-color: #FFD700; /* Primary Color */
    }
    .toggle-checkbox:checked + .toggle-label + .dot {
        transform: translateX(1.5rem);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    // 1. Tìm form
    const form = document.getElementById('add-user-form');
    
    // Nếu không tìm thấy form thì dừng ngay (tránh lỗi console)
    if (!form) {
        console.error("Không tìm thấy form có id='add-user-form'");
        return;
    }

    // 2. Lấy các ô input
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm-password');

    // 3. Bắt sự kiện Submit
    form.addEventListener('submit', function (e) {
        // --- QUAN TRỌNG: CHẶN RELOAD TRANG ---
        e.preventDefault(); 

        console.log("Đã chặn form submit thành công!"); // Dòng này để debug

        // Validate sơ bộ
        const name = nameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passInput.value;
        const confirm = confirmInput.value;
        
        // Xóa viền đỏ cũ
        [nameInput, emailInput, passInput, confirmInput].forEach(input => {
            if(input) input.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
        });

        let error = "";
        
        if (name.length < 2) error = "Tên quá ngắn!";
        else if (!email.includes('@')) error = "Email sai định dạng!";
        else if (password.length < 6) error = "Mật khẩu phải > 6 ký tự!";
        else if (password !== confirm) error = "Mật khẩu nhập lại không khớp!";

        if (error !== "") {
            alert(error);
        } else {
            // Gửi AJAX
            const formData = new FormData(form);

            fetch('?page=addUser', { 
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log("Server trả về:", data); // Xem server trả về gì

                // Xử lý kết quả từ PHP (exist / success)
                if (data.includes('exist')) {
                    alert("Email này đã tồn tại!");
                    emailInput.classList.add('border-red-500', 'ring-1', 'ring-red-500');
                    emailInput.focus();
                } else if (data.includes('success')) {
                    alert("Thêm thành công!");
                    window.location.href = '?page=quanlyuser';
                } else {
                    // Trường hợp lỗi khác
                    alert("Lỗi: " + data);
                }
            })
            .catch(err => {
                console.error(err);
                alert("Lỗi kết nối!");
            });
        }
    });
});
    function previewImage(input) {
        const preview = document.getElementById('avatar-preview');
        const placeholder = document.getElementById('avatar-placeholder');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('opacity-50');
                placeholder.style.display = 'none';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Thay đổi chữ trạng thái khi toggle
    const statusToggle = document.getElementById('status-toggle');
    const statusText = document.getElementById('status-text');
    
    statusToggle.addEventListener('change', function() {
        if(this.checked) {
            statusText.innerText = "Đang hoạt động";
            statusText.classList.remove('text-text-light-secondary');
        } else {
            statusText.innerText = "Bị khóa";
            statusText.classList.add('text-text-light-secondary');
        }
    });
   
</script>