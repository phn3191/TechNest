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
                                    <p id="step-title" class="text-text-primary-light dark:text-text-primary-dark text-4xl font-black leading-tight tracking-[-0.033em] min-w-72">
                                        Quên mật khẩu?
                                    </p>
                                </div>

                                <form id="step1-form" class="flex flex-col gap-4" >
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-normal mb-2">
                                        Nhập email đã đăng ký để nhận mã xác thực.
                                    </p>
                                    <label class="flex flex-col flex-1">
                                        <p class="text-text-primary-light dark:text-text-primary-dark text-base font-medium leading-normal pb-2">Email</p>
                                        <input id="email-input" type="email" required
                                            class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-primary-light dark:text-text-primary-dark focus:outline-0 focus:ring-0 border border-gray-300 bg-white dark:bg-white/5 focus:border-primary h-14 placeholder:text-gray-400 p-[15px] text-base font-normal leading-normal"
                                            placeholder="vidu@gmail.com" />
                                    </label>
                                    <button type="submit" class="flex items-center justify-center text-center font-bold text-black bg-primary h-14 w-full rounded-lg text-base leading-6 transition-colors hover:bg-yellow-400 shadow-md mt-2">
                                        Gửi mã xác nhận
                                    </button>
                                </form>

                                <form id="step2-form" class="hidden flex flex-col gap-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-normal mb-2">
                                        Mã code 6 số đã được gửi vào email của bạn.
                                    </p>
                                    <label class="flex flex-col flex-1">
                                        <p class="text-text-primary-light dark:text-text-primary-dark text-base font-medium leading-normal pb-2">Mã xác nhận (OTP)</p>
                                        <input id="otp-input" type="text" maxlength="6" required
                                            class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-primary-light dark:text-text-primary-dark focus:outline-0 focus:ring-0 border border-gray-300 bg-white dark:bg-white/5 focus:border-primary h-14 placeholder:text-gray-400 p-[15px] text-center text-2xl tracking-[10px] font-bold"
                                            placeholder="------" />
                                    </label>
                                    <button type="submit" class="flex items-center justify-center text-center font-bold text-black bg-primary h-14 w-full rounded-lg text-base leading-6 transition-colors hover:bg-yellow-400 shadow-md mt-2">
                                        Xác thực
                                    </button>
                                </form>

                                <form id="step3-form" class="hidden flex flex-col gap-4">
                                    <p class="text-gray-500 dark:text-gray-400 text-sm font-normal mb-2">
                                        Vui lòng nhập mật khẩu mới cho tài khoản của bạn.
                                    </p>
                                    <label class="flex flex-col flex-1">
                                        <p class="text-text-primary-light dark:text-text-primary-dark text-base font-medium leading-normal pb-2">Mật khẩu mới</p>
                                        <input id="new-pass-input" type="password" required
                                            class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-primary-light dark:text-text-primary-dark focus:outline-0 focus:ring-0 border border-gray-300 bg-white dark:bg-white/5 focus:border-primary h-14 placeholder:text-gray-400 p-[15px] text-base font-normal leading-normal"
                                            placeholder="Nhập mật khẩu mới" />
                                    </label>
                                    <button type="submit" class="flex items-center justify-center text-center font-bold text-black bg-primary h-14 w-full rounded-lg text-base leading-6 transition-colors hover:bg-yellow-400 shadow-md mt-2">
                                        Đổi mật khẩu
                                    </button>
                                </form>

                                <div class="relative flex items-center py-5">
                                    <div class="flex-grow border-t border-gray-300"></div>
                                </div>
                                <p class="text-gray-500 text-sm font-normal text-center">
                                    Bạn đã nhớ ra mật khẩu? 
                                    <a class="font-bold text-primary hover:underline" href="index.php?page=login">Quay lại đăng nhập</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Định nghĩa URL API
  

    // BƯỚC 1: GỬI EMAIL
    document.getElementById('step1-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('email-input').value;
        const btn = this.querySelector('button');
        
        // UI Loading
        btn.disabled = true;
        btn.innerText = "Đang gửi...";
        Swal.showLoading();

        fetch('?page=send_reset_code', { 
            method: 'POST', body: JSON.stringify({ email: email })
        })
        .then(res => res.json())
        .then(data => {
            Swal.close();
            btn.disabled = false;
            btn.innerText = "Gửi mã xác nhận";

            if (data.status === 'success') {
                // Chuyển sang bước 2
                document.getElementById('step1-form').classList.add('hidden');
                document.getElementById('step2-form').classList.remove('hidden');
                document.getElementById('step-title').innerText = "Nhập mã xác nhận";
                // Focus vào ô nhập OTP cho tiện
                document.getElementById('otp-input').focus();
            } else {
                Swal.fire({ icon: 'error', title: 'Lỗi', text: data.message });
            }
        })
        .catch(err => {
            Swal.fire({ icon: 'error', title: 'Lỗi hệ thống', text: 'Không thể kết nối đến server.' });
            btn.disabled = false;
            btn.innerText = "Gửi mã xác nhận";
        });
    });

    // BƯỚC 2: XÁC THỰC OTP
    document.getElementById('step2-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const otp = document.getElementById('otp-input').value;
        const btn = this.querySelector('button');

        btn.disabled = true;
        btn.innerText = "Đang kiểm tra...";

        fetch('?page=verify_code', { 
            method: 'POST', body: JSON.stringify({ otp: otp })
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerText = "Xác thực";

            if (data.status === 'success') {
                // Chuyển sang bước 3
                document.getElementById('step2-form').classList.add('hidden');
                document.getElementById('step3-form').classList.remove('hidden');
                document.getElementById('step-title').innerText = "Đặt lại mật khẩu";
            } else {
                Swal.fire({ icon: 'error', title: 'Sai mã', text: data.message || 'Mã xác nhận không đúng.' });
            }
        });
    });

    // BƯỚC 3: ĐỔI MẬT KHẨU
    document.getElementById('step3-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const newPass = document.getElementById('new-pass-input').value;
        const btn = this.querySelector('button');

        btn.disabled = true;
        btn.innerText = "Đang cập nhật...";

        fetch('?page=save_new_password', { 
            method: 'POST', body: JSON.stringify({ new_password: newPass })
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerText = "Đổi mật khẩu";

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: 'Đổi mật khẩu thành công! Vui lòng đăng nhập lại.',
                    confirmButtonText: 'Đến trang đăng nhập'
                }).then(() => {
                    window.location.href = 'index.php?page=login';
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Lỗi', text: data.message });
            }
        });
    });
</script>
</body>