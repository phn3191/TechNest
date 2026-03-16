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
    const emailInput = document.getElementById('email');
    const passInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm-password');
    const errorBox = document.getElementById('error-message');

    if (form) {
        form.addEventListener('submit', function (e) {
            // 1. Luôn chặn load lại trang ngay lập tức
            e.preventDefault();

            // 2. Lấy giá trị
            const name = nameInput.value.trim();
            const email = emailInput.value.trim();
            const password = passInput.value;
            const confirm = confirmInput.value;
            
            let message = ""; 

            // 3. Reset giao diện lỗi cũ
            resetErrors();

            // 4. Validate phía Client (Trình duyệt)
          if (!email.includes('@')) {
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

            // 5. XỬ LÝ KẾT QUẢ
            if (message !== "") {
                // A. Nếu Validate Client bị LỖI -> Hiện lỗi ngay
                errorBox.innerText = message;
                errorBox.classList.remove('hidden');
                errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                // B. Nếu Validate Client OK -> Gửi ngầm sang PHP (AJAX)
                
                const formData = new FormData(form);

                // Lưu ý: 'index.php?page=register' phải đúng là đường dẫn đến Controller của bạn
                fetch('index.php?page=register', { 
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text()) // PHP trả về text
                .then(data => {
                    console.log("Phản hồi từ PHP:", data); // Debug

                    // --- THAY THẾ ALERT BẰNG SWEETALERT2 TẠI ĐÂY ---
                    
                    // Dùng includes để tránh lỗi do mã HTML thừa
                    if (data.includes('exist')) {
                        // Trường hợp trùng Email
                        Swal.fire({
                            icon: 'error',
                            title: 'Thất bại',
                            text: 'Email này đã được sử dụng! Vui lòng chọn email khác.',
                        });
                        highlightError(emailInput);
                        
                    } else if (data.includes('success')) {
                        // Trường hợp thành công
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            text: 'Đăng ký tài khoản hoàn tất.',
                            showConfirmButton: false,
                            timer: 1500 // Tự tắt sau 1.5 giây
                        }).then(() => {
                            // Chuyển hướng sau khi thông báo tắt
                            window.location.href = 'index.php?page=login';
                        });
                        
                    } else {
                        // Trường hợp lỗi lạ
                        console.error("Lỗi chi tiết:", data); 
                        Swal.fire({
                            icon: 'warning',
                            title: 'Có lỗi xảy ra',
                            text: 'Vui lòng kiểm tra lại thông tin hoặc thử lại sau.',
                        });
                    }
                })
                .catch(error => {
                    console.error('Lỗi hệ thống:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi kết nối',
                        text: 'Không thể kết nối đến máy chủ.',
                    });
                });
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
        [nameInput, emailInput, passInput, confirmInput].forEach(input => {
            input.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
        });
    }
});