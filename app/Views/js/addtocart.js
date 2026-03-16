
function addToCart(id, name, price, image) {
    // 1. Lấy giỏ hàng từ LocalStorage (nếu chưa có thì tạo mảng rỗng)
    let cart = JSON.parse(localStorage.getItem('giohang_technest')) || [];
    
    // 2. Kiểm tra sản phẩm đã có trong giỏ chưa
    let existingProduct = cart.find(item => item.id === id);
    
    if (existingProduct) {
        // Nếu có rồi thì tăng số lượng
        existingProduct.quantity += 1;
    } else {
        // Nếu chưa có thì thêm mới
        cart.push({
            id: id,
            name: name,
            price: price,
            image: image,
            quantity: 1
        });
    }

    // 3. Lưu ngược lại vào LocalStorage
    localStorage.setItem('giohang_technest', JSON.stringify(cart));
    
    // 4. Thông báo
    alert("Đã thêm sản phẩm: " + name + " vào giỏ hàng!");
    
    // (Tùy chọn) Cập nhật số lượng trên icon giỏ hàng nếu có
    updateCartCount(); 
}

function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('giohang_technest')) || [];
    let total = cart.reduce((sum, item) => sum + item.quantity, 0);
    // Giả sử bạn có thẻ <span id="cart-count"> trên menu
    let countElement = document.getElementById('cart-count');
    if(countElement) countElement.innerText = total;
}
