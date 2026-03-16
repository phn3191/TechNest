<body class="font-display bg-background-light dark:bg-background-dark text-[#1A1A1A] dark:text-neutral">
    <div class="relative flex min-h-screen w-full flex-col group/design-root">
        <div class="layout-container flex h-full grow flex-col">
            <div class="flex flex-1 items-stretch justify-center">
                <div class="layout-content-container flex w-full max-w-6xl flex-1 flex-col p-4 md:p-8">
                    <div class="flex w-full grow items-center justify-center">
                        <div class="flex w-full max-w-4xl overflow-hidden rounded-xl bg-white dark:bg-background-dark shadow-lg">
                            
                            <div class="hidden md:flex md:w-1/2">
                                <div class="w-full bg-cover bg-center bg-no-repeat aspect-auto"
                                     style='background-image: url("https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=1000&auto=format&fit=crop");'>
                                </div>
                            </div>

                            <div class="w-full p-8 sm:p-12 md:w-1/2 flex flex-col justify-center">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="material-symbols-outlined text-primary text-4xl">memory</span>
                                    <h1 class="text-2xl font-bold text-text-primary-light dark:text-text-primary-dark">TechNest</h1>
                                </div>
                                <div class="flex flex-wrap justify-between gap-3 mb-6">
                                    <p class="text-text-primary-light dark:text-text-primary-dark text-4xl font-black leading-tight tracking-[-0.033em] min-w-72">
                                        Chào mừng trở lại!
                                    </p>
                                </div>

                                <form id="login-form"  action="index.php?page=login" method="POST" class="flex flex-col gap-4">
                                    
                                    <label class="flex flex-col flex-1">
                                        <p class="text-text-primary-light dark:text-text-primary-dark text-base font-medium leading-normal pb-2">
                                            Tài khoản
                                        </p>
                                        <input id="email" name="email" type="text" required 
    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-primary-light dark:text-text-primary-dark focus:outline-0 focus:ring-0 border border-gray-300 bg-white dark:bg-white/5 focus:border-primary h-14 placeholder:text-gray-400 p-[15px] text-base font-normal leading-normal"
    placeholder="Nhập email hoặc số điện thoại của bạn" />
                                    </label>

                                    <label class="flex flex-col flex-1">
                                        <p class="text-text-primary-light dark:text-text-primary-dark text-base font-medium leading-normal pb-2">
                                            Mật khẩu
                                        </p>
                                        <div class="flex w-full flex-1 items-stretch rounded-lg">
                                            <input id="password" name="password" type="password" required
                                                class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-primary-light dark:text-text-primary-dark focus:outline-0 focus:ring-0 border border-gray-300 bg-white dark:bg-white/5 focus:border-primary h-14 placeholder:text-gray-400 p-[15px] rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal"
                                                placeholder="Nhập mật khẩu" />
                                            
                                            <div id="togglePassword"
                                                class="text-gray-500 flex border border-gray-300 bg-white dark:bg-white/5 items-center justify-center pr-[15px] rounded-r-lg border-l-0 cursor-pointer hover:bg-gray-50">
                                                <span class="material-symbols-outlined text-2xl">visibility</span>
                                            </div>
                                        </div>
                                    </label>

                                    <a href="?page=forgot_password" class="text-gray-500 text-sm font-normal leading-normal pb-3 pt-1 text-right underline cursor-pointer hover:text-primary">
                                        Quên mật khẩu?
</a>

                                    <button type="submit"
                                        class="flex items-center justify-center text-center font-bold text-black bg-primary h-14 w-full rounded-lg text-base leading-6 transition-colors hover:bg-yellow-400 shadow-md">
                                        Đăng nhập
                                    </button>
                                </form>

                                <div class= "relative flex items-center py-5">
                                    <div class="flex-grow border-t border-gray-300"></div>
                                    <span class="mx-4 flex-shrink text-sm text-gray-500">Hoặc đăng nhập bằng</span>
                                    <div class="flex-grow border-t border-gray-300"></div>
                                </div>

<div class="flex gap-4  w-full">
    <a href="index.php?page=login_google" class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white p-3 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4" />
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853" />
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05" />
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335" />
        </svg>
        <span>Google</span>
</a>

    
</div>  
                                <p class="text-gray-500 text-sm font-normal text-center mt-8">
                                    Bạn chưa có tài khoản? 
                                    <a class="font-bold text-primary hover:underline" href="?page=register">Đăng ký ngay</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Ẩn hiện mật khẩu
    const togglePass = document.getElementById('togglePassword');
    const passInput = document.getElementById('password');
    const icon = togglePass ? togglePass.querySelector('span') : null; // Kiểm tra null

    if (togglePass && passInput) {
        togglePass.addEventListener('click', function() {
            if (passInput.type === 'password') {
                passInput.type = 'text';
                if(icon) icon.innerText = 'visibility_off';
            } else {
                passInput.type = 'password';
                if(icon) icon.innerText = 'visibility';
            }
        });
    }

    // 2. Xử lý Đăng nhập (AJAX)
    const form = document.getElementById('login-form');
    // Khai báo biến input để lấy giá trị
    const emailInput = document.getElementById('email'); 
    const passwordInput = document.getElementById('password'); 
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Lấy giá trị
            const email = emailInput ? emailInput.value.trim() : ''; 
            const password = passwordInput ? passwordInput.value.trim() : '';

            // === BỔ SUNG LOGIC VALIDATION CLIENT SIDE ===
            if (!email || !password) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Thiếu thông tin!',
                    text: 'Vui lòng nhập đầy đủ Email và Mật khẩu.'
                });
                return; 
            }
          if(password.includes('0')){
    password = parseInt(password, 10);
    // Lưu ý: Nếu password là "a10b", nó sẽ chuyển thành NaN (Not a Number)
    // hoặc có thể là 10 (tùy vào cách trình duyệt/môi trường xử lý).
}
            // ===========================================
            
            const formData = new FormData(form);

            fetch('index.php?page=login', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (error) {
                    console.error("Server trả về lỗi không phải JSON:", text);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi Phản Hồi Server',
                        text: 'Server trả về dữ liệu không đúng định dạng. Vui lòng thử lại sau.'
                    });
                    throw new Error("Lỗi dữ liệu từ server (Xem Console để biết chi tiết)");
                }
            }))
            .then(data => {
                console.log("Server response:", data);
                
                // TRƯỜNG HỢP 1: Tài khoản bị khóa (statusUser == '2') - Ưu tiên kiểm tra trước
                if (data.statusUser == '2') { 
                    Swal.fire({
                        icon: 'error',
                        title: 'Tài khoản đã bị khóa!',
                        text: 'Vui lòng liên hệ Admin để mở khóa.'
                    });

                // TRƯỜNG HỢP 2: Đăng nhập thành công (status == 'success' và statusUser != '2')
                } else if (data.status === 'success' && data.statusUser != '2') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Chào mừng trở lại!',
                        text: 'Đăng nhập thành công.',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        if (data.role === 'admin') {
                            window.location.href = 'admin.php';
                        } else {
                            // Logic tự quay lại trang trước hoặc trang user profile
                            window.location.href = data.redirect ? data.redirect : 'index.php?page=Home';
                        }
                    });

                // TRƯỜNG HỢP 3: Đăng nhập thất bại (status == 'error')
                } else if (data.status === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Đăng nhập thất bại',
                        text: data.message || 'Sai Email,số điện thoại hoặc Mật khẩu!', // Cập nhật lỗi
                    });
                } else {
                     // Trường hợp phản hồi không xác định (nên hiếm xảy ra)
                    Swal.fire({
                        icon: 'warning',
                        title: 'Phản hồi không xác định',
                        text: 'Vui lòng kiểm tra lại thông tin đăng nhập.'
                    });
                }
            })
            .catch(err => {
                // Xử lý lỗi fetch network hoặc lỗi JSON parsing
                if (err.message !== "Lỗi dữ liệu từ server (Xem Console để biết chi tiết)") {
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi mạng/hệ thống',
                        text: 'Không thể kết nối đến server. Vui lòng thử lại.',
                    });
                }
            });
        });
    }
});
</script>
</body>
