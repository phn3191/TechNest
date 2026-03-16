<body class="bg-background-light dark:bg-background-dark font-display text-[#181710] dark:text-gray-200">

  <div class="relative flex min-h-screen w-full flex-col items-center justify-center p-4">
    
    <header class="absolute top-0 left-0 right-0 flex items-center justify-between whitespace-nowrap p-6 lg:px-10 lg:py-5">
      <div class="flex items-center gap-3 text-[#181710] dark:text-white">
        <div class="size-6 text-primary">
          <svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 42.4379C4 42.4379 14.0962 36.0744 24 41.1692C35.0664 46.8624 44 42.2078 44 42.2078L44 7.01134C44 7.01134 35.068 11.6577 24.0031 5.96913C14.0971 0.876274 4 7.27094 4 7.27094L4 42.4379Z" fill="currentColor"></path>
          </svg>
        </div>
        <h2 class="text-xl font-bold leading-tight tracking-[-0.015em]">TechNest</h2>
      </div>
    </header>
    <main class="w-full max-w-md space-y-8 py-16">
      <div class="text-center">
        <h1 class="text-4xl font-black leading-tight tracking-[-0.033em] text-[#181710] dark:text-white">Tạo tài khoản của bạn</h1>
      </div>

      <div class="space-y-6">
        
        <div id="error-message" class="hidden p-3 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 text-center font-bold border border-red-200">
        </div>

        <form id="register-form" action="index.php?page=register" method="POST" class="space-y-6">
            
            <div class="flex flex-col">
                <label class="pb-2 text-base font-medium text-[#181710] dark:text-gray-200" for="full-name">Tên</label>
                <input name="username"
                    class="form-input flex h-14 w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-[#e7e4da] bg-white p-[15px] text-base font-normal leading-normal text-[#181710] placeholder:text-[#8d855e] focus:border-primary focus:outline-0 focus:ring-2 focus:ring-primary/40 dark:border-gray-600 dark:bg-background-dark dark:text-white dark:placeholder-gray-400"
                    id="full-name" placeholder="Nhập họ và tên của bạn" type="text" />
            </div>
<div class="flex flex-col">
                <label class="pb-2 text-base font-medium text-[#181710] dark:text-gray-200" for="phone">Số điện thoại</label>
                <input name="phone"
                    class="form-input flex h-14 w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-[#e7e4da] bg-white p-[15px] text-base font-normal leading-normal text-[#181710] placeholder:text-[#8d855e] focus:border-primary focus:outline-0 focus:ring-2 focus:ring-primary/40 dark:border-gray-600 dark:bg-background-dark dark:text-white dark:placeholder-gray-400"
                    id="phone" placeholder="Nhập số điện thoại" type="tel" />
            </div>
            <div class="flex flex-col">
                <label class="pb-2 text-base font-medium text-[#181710] dark:text-gray-200" for="email"> Địa chỉ Email</label>
                <input name="email"
                    class="form-input flex h-14 w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-[#e7e4da] bg-white p-[15px] text-base font-normal leading-normal text-[#181710] placeholder:text-[#8d855e] focus:border-primary focus:outline-0 focus:ring-2 focus:ring-primary/40 dark:border-gray-600 dark:bg-background-dark dark:text-white dark:placeholder-gray-400"
                    id="email" placeholder="Nhập địa chỉ email" type="text" />
            </div>

            <div class="flex flex-col">
                <label class="pb-2 text-base font-medium text-[#181710] dark:text-gray-200" for="password">Mật khẩu</label>
                <div class="relative flex w-full flex-1 items-stretch">
                    <input name="password"
                        class="form-input flex h-14 w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-[#e7e4da] bg-white p-[15px] pr-12 text-base font-normal leading-normal text-[#181710] placeholder:text-[#8d855e] focus:border-primary focus:outline-0 focus:ring-2 focus:ring-primary/40 dark:border-gray-600 dark:bg-background-dark dark:text-white dark:placeholder-gray-400"
                        id="password" placeholder="Ít nhất 6 ký tự" type="password" />
                    
                    <button type="button" class="absolute inset-y-0 right-0 flex cursor-pointer items-center justify-center px-4 text-[#8d855e] dark:text-gray-400 hover:text-primary">
                        <span class="material-symbols-outlined" data-icon="Eye">visibility</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-col">
                <label class="pb-2 text-base font-medium text-[#181710] dark:text-gray-200" for="confirm-password">
                    Nhập lại mật khẩu</label>
                <div class="relative flex w-full flex-1 items-stretch">
                    <input name="confirm_password"
                        class="form-input flex h-14 w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-[#e7e4da] bg-white p-[15px] pr-12 text-base font-normal leading-normal text-[#181710] placeholder:text-[#8d855e] focus:border-primary focus:outline-0 focus:ring-2 focus:ring-primary/40 dark:border-gray-600 dark:bg-background-dark dark:text-white dark:placeholder-gray-400"
                        id="confirm-password" placeholder="Xác nhận mật khẩu" type="password" />
                    
                    <button type="button" class="absolute inset-y-0 right-0 flex cursor-pointer items-center justify-center px-4 text-[#8d855e] dark:text-gray-400 hover:text-primary">
                        <span class="material-symbols-outlined" data-icon="Eye">visibility</span>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="flex h-14 min-w-[84px] w-full cursor-pointer items-center justify-center overflow-hidden rounded-lg bg-primary px-4 text-base font-bold leading-normal tracking-[0.015em] text-white transition-transform hover:scale-[1.02] active:scale-[0.98]">
                <span class="truncate">Tạo tài khoản</span>
            </button>
        
        </form>
      </div>

      <div class="flex items-center justify-center gap-4">
        <hr class="w-full border-t border-[#e7e4da] dark:border-gray-600" />
        <span class="whitespace-nowrap text-sm text-[#8d855e] dark:text-gray-400">hoặc đăng kí bằng</span>
        <hr class="w-full border-t border-[#e7e4da] dark:border-gray-600" />
      </div>
      
      <div class="text-center">
        <p class="text-base text-[#8d855e] dark:text-gray-400">
          Bạn đã đã có tài khoản?
          <a class="font-medium text-[#181710] underline decoration-primary/50 decoration-2 underline-offset-2 transition-colors hover:decoration-primary dark:text-white"
            href="?page=login">Đăng nhập</a>
        </p>
      </div>
    </main>
  </div>
</body>
<script>
  document.addEventListener('DOMContentLoaded', function () {

    // --- PHẦN 1: ẨN/HIỆN MẬT KHẨU (Giữ nguyên) ---
    const toggleButtons = document.querySelectorAll('button span[data-icon="Eye"]');
    toggleButtons.forEach(icon => {
        const button = icon.parentElement;
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const input = button.previousElementSibling;
            if (input && input.tagName === 'INPUT') {
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.innerText = 'visibility_off';
                } else {
                    input.type = 'password';
                    icon.innerText = 'visibility';
                }
            }
        });
    });

    // --- PHẦN 2: XỬ LÝ FORM (VALIDATE + GỬI AJAX) ---
    const form = document.getElementById('register-form');
    const nameInput = document.getElementById('full-name');
    
    // 1. KHAI BÁO THÊM BIẾN PHONE
    const phoneInput = document.getElementById('phone'); 
    
    const emailInput = document.getElementById('email');
    const passInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm-password');
    const errorBox = document.getElementById('error-message');

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const name = nameInput.value.trim();
            
            // 2. LẤY GIÁ TRỊ PHONE
            const phone = phoneInput.value.trim();
            
            const email = emailInput.value.trim();
            const password = passInput.value;
            const confirm = confirmInput.value;
            
            let message = ""; 

            resetErrors();

            // 3. THÊM LOGIC CHECK SỐ ĐIỆN THOẠI (Regex VN: bắt đầu bằng 0, 10-11 số)
            const phoneRegex = /(0[3|5|7|8|9])+([0-9]{8})\b/g;

            if (name === "") {
                message = "Vui lòng nhập họ tên.";
                highlightError(nameInput);
            }
            else if (phone === "") {
                 message = "Vui lòng nhập số điện thoại.";
                 highlightError(phoneInput);
            }
            else if (!/^\d+$/.test(phone) || phone.length < 10 || phone.length > 11 || !phone.startsWith('0')) {
                // Check đơn giản: Phải là số, dài 10-11 ký tự, bắt đầu bằng 0
                message = "Số điện thoại không hợp lệ (10 số, bắt đầu bằng 0).";
                highlightError(phoneInput);
            }
            else if (!email.includes('@')) {
                message = "Email không hợp lệ.";
                highlightError(emailInput);
            } 
            else if (password.length < 6) {
                message = "Mật khẩu phải có ít nhất 6 ký tự.";
                highlightError(passInput);
            } 
            else if (password !== confirm) {
                message = "Mật khẩu nhập lại không khớp.";
                highlightError(confirmInput);
            }

            if (message !== "") {
                errorBox.innerText = message;
                errorBox.classList.remove('hidden');
                errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                
                const formData = new FormData(form);

                fetch('index.php?page=register', { 
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text()) 
            .then(data => {
    console.log("Phản hồi từ PHP:", data); 

    if (data.includes('exist')) {
        Swal.fire({
            icon: 'error',
            title: 'Thất bại',
            text: 'Email hoặc Số điện thoại này đã được sử dụng!',
        });
        highlightError(emailInput);
         highlightError(phoneInput);
        
    } else if (data.includes('success')) {
        // --- ĐÃ SỬA: TĂNG THỜI GIAN TIMER TỪ 3000ms LÊN 5000ms ---
        Swal.fire({
            icon: 'success',
            title: 'Thành công!',
            text: 'Đăng ký tài khoản hoàn tất.',
            showConfirmButton: false,
            timer: 3000 // Thay đổi ở đây: 5 giây
        }).then(() => {
            // Chuyển hướng sau khi thông báo tắt (sau 5 giây)
            window.location.href = 'index.php?page=login';
        });
        
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Có lỗi xảy ra',
            text: 'Vui lòng kiểm tra lại thông tin hoặc thử lại sau.',
        });
    }
})
            }
        });
    }

    // --- CÁC HÀM HỖ TRỢ ---
    function highlightError(inputElement) {
        inputElement.classList.add('border-red-500', 'ring-1', 'ring-red-500');
        inputElement.focus();
    }

    function resetErrors() {
        errorBox.classList.add('hidden');
        errorBox.innerText = "";
        // 4. THÊM PHONE VÀO DANH SÁCH RESET
        [nameInput, phoneInput, emailInput, passInput, confirmInput].forEach(input => {
            if(input) input.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
        });
    }
});
</script>