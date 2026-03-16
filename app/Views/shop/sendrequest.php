<div class="w-full p-8 sm:p-12 md:w-1/2 flex flex-col justify-center">
    
    <h1 id="step-title" class="text-2xl font-bold mb-4">Quên mật khẩu</h1>

    <form id="step1-form" class="flex flex-col gap-4">
        <label class="flex flex-col">
            <span class="mb-1">Email đăng ký</span>
            <input id="email-input" type="email" required class="form-input h-14 border rounded-lg p-3" placeholder="vidu@gmail.com" />
        </label>
        <button type="submit" class="bg-primary h-14 rounded-lg font-bold">Gửi mã xác nhận</button>
    </form>

    <form id="step2-form" class="hidden flex flex-col gap-4">
        <p class="text-sm text-gray-500">Mã code 6 số đã được gửi vào email của bạn.</p>
        <label class="flex flex-col">
            <span class="mb-1">Nhập mã Code</span>
            <input id="otp-input" type="text" name="otp" maxlength="6" required class="form-input h-14 border rounded-lg p-3 text-center text-2xl tracking-widest" placeholder="######" />
        </label>
        <button type="submit" class="bg-primary h-14 rounded-lg font-bold">Xác thực</button>
    </form>

    <form id="step3-form" class="hidden flex flex-col gap-4">
        <label class="flex flex-col">
            <span class="mb-1">Mật khẩu mới</span>
            <input id="new-pass-input" type="password" required class="form-input h-14 border rounded-lg p-3" placeholder="Nhập mật khẩu mới" />
        </label>
        <button type="submit" class="bg-primary h-14 rounded-lg font-bold">Đổi mật khẩu</button>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Định nghĩa URL API (Bạn sửa lại cho đúng đường dẫn Router của bạn)
    const API_URL = 'index.php?page='; // Ví dụ: index.php?page=send_reset_code

    // BƯỚC 1: GỬI EMAIL
    document.getElementById('step1-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('email-input').value;
        
        Swal.showLoading(); // Hiện loading

        fetch(API_URL + 'send_reset_code', { // Gọi function send_reset_code
            method: 'POST', body: JSON.stringify({ email: email })
        })
        .then(res => res.json())
        .then(data => {
            Swal.close();
            if (data.status === 'success') {
                // Chuyển sang bước 2
                document.getElementById('step1-form').classList.add('hidden');
                document.getElementById('step2-form').classList.remove('hidden');
                document.getElementById('step-title').innerText = "Nhập mã xác nhận";
            } else {
                Swal.fire('Lỗi', data.message, 'error');
            }
        });
    });

    // BƯỚC 2: XÁC THỰC OTP
    document.getElementById('step2-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const otp = document.getElementById('otp-input').value;

        fetch(API_URL + 'verify_code', { // Gọi function verify_code
            method: 'POST', body: JSON.stringify({ otp: otp })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                // Chuyển sang bước 3
                document.getElementById('step2-form').classList.add('hidden');
                document.getElementById('step3-form').classList.remove('hidden');
                document.getElementById('step-title').innerText = "Đặt lại mật khẩu";
            } else {
                Swal.fire('Sai mã', data.message, 'error');
            }
        });
    });

    // BƯỚC 3: ĐỔI MẬT KHẨU
    document.getElementById('step3-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const newPass = document.getElementById('new-pass-input').value;

        fetch(API_URL + 'save_new_password', { // Gọi function save_new_password
            method: 'POST', body: JSON.stringify({ new_password: newPass })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire('Thành công', 'Đổi mật khẩu thành công! Vui lòng đăng nhập lại.', 'success')
                .then(() => {
                    window.location.href = 'index.php?page=login';
                });
            } else {
                Swal.fire('Lỗi', data.message, 'error');
            }
        });
    });
</script>