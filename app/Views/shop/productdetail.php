<?php
// Khởi tạo model Review
$reviewModel = new Review();

// --- 1. XỬ LÝ GỬI ĐÁNH GIÁ (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_review') {
    if (isset($_SESSION['user'])) {
        $product_id_post = $_POST['product_id'];
        $user_id = $_SESSION['user']['id']; 
        $rating = intval($_POST['rating']);
        $comment = htmlspecialchars($_POST['comment']);
        $reviewModel->addReview($product_id_post, $user_id, $rating, $comment);
        
        $currentUrl = strtok($_SERVER["REQUEST_URI"], '?');
        $queryParams = $_GET;
        unset($queryParams['review_page']);
        $redirectUrl = '?' . http_build_query($queryParams);
        
        echo "<script>window.location.href = '$redirectUrl';</script>";
        exit();
    } else {
        echo "<script>alert('Vui lòng đăng nhập để đánh giá!');</script>";
    }
}

// --- 2. XỬ LÝ PHÂN TRANG & LẤY DỮ LIỆU ---
$stats = $reviewModel->getRatingStats($product['id']);
$avgRating = $stats['avg'];
$totalReviews = $stats['total'];

// --- CẬP NHẬT: CHỈ HIỂN THỊ 4 BÌNH LUẬN ---
$reviewsPerPage = 4; 
$currentPage = isset($_GET['review_page']) ? (int)$_GET['review_page'] : 1;
if ($currentPage < 1) $currentPage = 1;
$offset = ($currentPage - 1) * $reviewsPerPage;
$totalPages = ceil($totalReviews / $reviewsPerPage);

$reviews = $reviewModel->getReviewsByProduct($product['id'], $reviewsPerPage, $offset);

// Dữ liệu cho Progress Bar
$allReviewsForCount = $reviewModel->getReviewsByProduct($product['id'], 1000, 0); 

$starCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
foreach ($allReviewsForCount as $rv) {
    if (isset($starCounts[$rv['rating']])) $starCounts[$rv['rating']]++;
}
if(isset($_SESSION['user'])) {
$user = $_SESSION['user'];

// 3. XỬ LÝ AVATAR (Nếu không có ảnh thì dùng ảnh mặc định theo tên)
$user = $_SESSION['user'];
$dbAvatar = $user['avatar']; // Lấy chuỗi trong database ra

// --- LOGIC PHÂN LOẠI 3 TRƯỜNG HỢP ---

if (empty($dbAvatar)) {
    // TRƯỜNG HỢP 1: Không có ảnh -> Dùng ảnh tạo theo tên
    $finalAvatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=random&color=fff";

} elseif (strpos($dbAvatar, 'http') === 0) {
    // TRƯỜNG HỢP 2: Ảnh Google (Bắt đầu bằng chữ 'http') -> Dùng nguyên link
    $finalAvatar = $dbAvatar;

} else {
    // TRƯỜNG HỢP 3: Ảnh Upload (Chỉ có tên file) -> Nối thêm thư mục vào
    $finalAvatar = "upload/users/" . $dbAvatar;
}
}
?>
<main class="flex flex-col items-center bg-gray-50 dark:bg-[#121212] min-h-screen">

    <div class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 py-4">
        <nav class="flex text-sm text-gray-500">
            <a href="index.php" class="hover:text-primary transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="index.php?page=product" class="hover:text-primary transition-colors">Sản phẩm</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 dark:text-gray-200 font-medium truncate"><?= htmlspecialchars($product['name']) ?></span>
        </nav>
    </div>

    <div class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 py-5">
        <div class="bg-white dark:bg-white/5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 lg:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

                <div class="flex flex-col gap-4">
                    <div class="relative w-full aspect-square rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 group">
                        <?php if(isset($product['sale']) && $product['sale'] > 0): ?>
                            <span class="absolute top-4 right-4 bg-red-600 text-white text-sm font-bold px-3 py-1 rounded-full z-10 shadow-md">
                                -<?= $product['sale'] ?>%
                            </span>
                        <?php endif; ?>
                        <img id="main-image" src="upload/sp/<?= htmlspecialchars($product['current_img_url'] ?? $product['main_image']) ?>"
                             class="w-full h-full object-contain object-center transition-transform duration-500 group-hover:scale-105"
                             alt="<?= htmlspecialchars($product['name']) ?>">
                    </div>

                    <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-hide">
                        <div onclick="changeImage('upload/sp/<?= htmlspecialchars($product['base_img_url']) ?>')"
                             class="w-20 h-20 flex-shrink-0 cursor-pointer rounded-lg border-2 border-transparent hover:border-primary overflow-hidden bg-gray-100">
                            <img src="upload/sp/<?= htmlspecialchars($product['base_img_url']) ?>" class="w-full h-full object-cover">
                        </div>
                        <?php if (!empty($variant_options)): foreach($variant_options as $vid => $opt):
                            if(!empty($opt['img_url'])): ?>
                            <div onclick="changeImage('upload/sp/<?= htmlspecialchars($opt['img_url']) ?>')"
                                 class="w-20 h-20 flex-shrink-0 cursor-pointer rounded-lg border-2 border-transparent hover:border-primary overflow-hidden bg-gray-100">
                                <img src="upload/sp/<?= htmlspecialchars($opt['img_url']) ?>" class="w-full h-full object-cover">
                            </div>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>

                <div class="flex flex-col gap-6">
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-black text-[#181710] dark:text-white leading-tight mb-2">
                            <?= htmlspecialchars($product['name']) ?>
                        </h1>

                        <div class="flex items-center flex-wrap gap-4 mb-4">
                           <div class="flex items-center text-yellow-400 gap-0.5">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <span class="material-symbols-outlined text-lg fill-current">
                                        <?= ($i <= ($reviews['rating'] ?? 5)) ? 'star' : 'star_border' ?>
                                    </span>
                                <?php endfor; ?>
                            </div>
                            <span class="text-sm text-gray-500 border-l pl-4 border-gray-300">
                                <?= $reviews['rating_count'] ?? 0 ?> Đánh giá
                            </span>
                            <span class="text-sm font-bold border-l pl-4 border-gray-300 <?= ($product['status'] == 'còn hàng' || $product['status'] == 1) ? 'text-green-600' : 'text-red-600' ?>">
                                <?= ($product['status'] == 'còn hàng' || $product['status'] == 1) ? 'Còn hàng' : 'Hết hàng' ?>
                            </span>
                        </div>

                        <div class="flex items-baseline gap-3 bg-gray-50 dark:bg-white/5 p-4 rounded-xl">
                            <?php
                                $price = $product['price'];
                                $sale = $product['sale'] ?? 0;
                                $finalPrice = $price * (1 - ($sale / 100));
                            ?>
                            <p class="text-3xl font-black text-red-600">
                                <?= number_format($finalPrice, 0, ',', '.') ?> đ
                            </p>
                            <?php if($sale > 0): ?>
                                <p class="text-lg text-gray-400 line-through">
                                    <?= number_format($price, 0, ',', '.') ?> đ
                                </p>
                                <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded">
                                    Giảm <?= $sale ?>%
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed text-sm">
                        <?= htmlspecialchars_decode(substr($product['mota'] ?? $product['description'] ?? 'Sản phẩm chất lượng cao.', 0, 200)) ?>...
                    </p>

                    <?php if (!empty($variant_options)): ?>
                        <div class="flex flex-col gap-3">
                            <span class="text-sm font-bold text-gray-900 dark:text-white">Phân loại:</span>
                            <div class="flex flex-wrap gap-3">
                                <a href="?page=productdetail&id=<?= $product['id'] ?>"
                                   class="px-4 py-2 rounded-lg text-sm font-medium border transition-all <?= ($product['current_variant_id'] === null) ? 'border-primary bg-primary/10 text-primary' : 'border-gray-200 dark:border-gray-600 hover:border-primary' ?>">
                                    Mặc định
                                </a>
                                <?php foreach($variant_options as $vid => $opt): ?>
                                    <a href="?page=productdetail&id=<?= $product['id'] ?>&variant_id=<?= $vid ?>"
                                       class="px-4 py-2 rounded-lg text-sm font-medium border transition-all <?= ($product['current_variant_id'] == $vid) ? 'border-primary bg-primary/10 text-primary' : 'border-gray-200 dark:border-gray-600 hover:border-primary' ?>">
                                        <?= htmlspecialchars($opt['option']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg h-12 w-fit">
                            <button onclick="updateQty(-1)" class="w-10 h-full flex items-center justify-center text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700 rounded-l-lg">-</button>
                            <input type="number" id="qty" value="1" min="1" max="<?= $product['current_quantity'] > 0 ? $product['current_quantity'] : 1 ?>" class="w-12 h-full text-center border-none focus:ring-0 bg-transparent text-[#181710] dark:text-white font-bold" readonly>
                            <button onclick="updateQty(1)" class="w-10 h-full flex items-center justify-center text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700 rounded-r-lg">+</button>
                        </div>

                        <div class="flex gap-3 flex-grow">
                            <button onclick="addToCart(<?= $product['id'] ?>)"
                                    class="flex-1 h-12 flex items-center justify-center gap-2 rounded-lg bg-primary/20 text-primary border border-primary font-bold hover:bg-primary hover:text-white transition-all">
                                <span class="material-symbols-outlined">add_shopping_cart</span>
                                Thêm vào giỏ
                            </button>
                            <button onclick="addToCart(<?= $product['id'] ?>)" class="flex-1 h-12 flex items-center justify-center gap-2 rounded-lg bg-red-600 text-white font-bold hover:bg-red-700 shadow-lg shadow-red-600/30 transition-all">
                                Mua ngay
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-xs text-gray-500 dark:text-gray-400 mt-2">
                        <div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">verified_user</span> Bảo hành chính hãng 24T</div>
                        <div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">sync</span> Đổi trả trong 30 ngày</div>
                        <div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">local_shipping</span> Miễn phí vận chuyển</div>
                        <div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary">support_agent</span> Hỗ trợ 24/7</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="review-section" class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden mb-12">
            
            <div class="p-8 border-b border-gray-100 bg-gradient-to-b from-white to-gray-50">
                <h3 class="text-2xl font-bold text-gray-800 mb-8">Đánh giá & Nhận xét</h3>
                <div class="flex flex-col lg:flex-row gap-10 items-center">
                    <div class="flex flex-col items-center justify-center min-w-[200px]">
                        <div class="relative w-32 h-32 flex items-center justify-center bg-yellow-50 rounded-full border-4 border-yellow-400 mb-4">
                            <span class="text-5xl font-black text-yellow-500"><?= $avgRating ?></span>
                            <span class="absolute -bottom-2 bg-yellow-400 text-white text-xs font-bold px-2 py-0.5 rounded">trên 5</span>
                        </div>
                        <div class="flex text-yellow-400 gap-1 mb-1">
                             <?php for($i=1; $i<=5; $i++): ?>
                                <span class="material-symbols-outlined text-2xl fill-current">
                                    <?= $i <= $avgRating ? 'star' : ($i - 0.5 <= $avgRating ? 'star_half' : 'star_border') ?>
                                </span>
                            <?php endfor; ?>
                        </div>
                        <p class="text-gray-500 font-medium"><?= $totalReviews ?> nhận xét</p>
                    </div>

                    <div class="flex-1 w-full flex flex-col gap-4">
                        <?php for($star=5; $star>=1; $star--): 
                            $count = $starCounts[$star];
                            $percent = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                        ?>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-gray-600 w-6 text-right"><?= $star ?> <span class="font-normal text-gray-400 text-xs">sao</span></span>
                                <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 rounded-full" style="width: <?= $percent ?>%"></div>
                                </div>
                                <span class="text-sm text-gray-400 w-10 text-right"><?= $count ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-gray-100">
                
                <div class="p-8 lg:col-span-4 bg-white">
                    <h4 class="font-bold text-lg text-gray-800 mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600">rate_review</span> 
                        Gửi đánh giá
                    </h4>

                    <?php if(isset($_SESSION['user'])): ?>
                        <form action="" method="POST" onsubmit="return validateReview()" class="flex flex-col gap-5">
                            <input type="hidden" name="action" value="submit_review">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                            <div class="bg-gray-50 p-4 rounded-xl text-center border border-gray-100">
                                <p class="text-sm text-gray-500 mb-3">Bạn chấm sản phẩm này bao nhiêu sao?</p>
                                <div class="star-rating flex flex-row-reverse justify-center gap-2">
                                    <?php foreach([5=>'Tuyệt vời', 4=>'Hài lòng', 3=>'Bình thường', 2=>'Không hài lòng', 1=>'Tệ'] as $s => $txt): ?>
                                        <input type="radio" id="star<?= $s ?>" name="rating" value="<?= $s ?>" onclick="setRatingText('<?= $txt ?>')" />
                                        <label for="star<?= $s ?>" class="material-symbols-outlined text-3xl">star</label>
                                    <?php endforeach; ?>
                                </div>
                                <p id="rating-text" class="text-yellow-600 font-bold text-sm mt-2 h-5 transition-opacity duration-300"></p>
                            </div>

                            <div>
                                <textarea name="comment" rows="4" 
                                    class="w-full bg-white border border-gray-300 rounded-xl p-4 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all resize-none shadow-sm placeholder:text-gray-400" 
                                    placeholder="Chia sẻ trải nghiệm..." required></textarea>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-500 text-white font-bold py-3.5 rounded-xl hover:shadow-lg hover:to-blue-600 transition-all active:scale-[0.98]">
                                GỬI ĐÁNH GIÁ
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center h-64 bg-gray-50 rounded-xl border border-dashed border-gray-300 px-6 text-center">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4">
                                <span class="material-symbols-outlined text-3xl text-gray-400">lock</span>
                            </div>
                            <h5 class="font-bold text-gray-700 mb-1">Đăng nhập để đánh giá</h5>
                            <a href="?page=login" class="mt-4 px-6 py-2 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-50 hover:text-primary transition-all shadow-sm text-sm">
                                Đăng nhập ngay
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-8 lg:col-span-8 bg-white flex flex-col justify-between max-h-[700px] overflow-y-auto custom-scrollbar">
                    <div>
                        <h4 class="font-bold text-lg text-gray-800 mb-6 border-b pb-2 sticky top-0 bg-white z-10">
                            Mới nhất (Trang <?= $currentPage ?>/<?= $totalPages > 0 ? $totalPages : 1 ?>)
                        </h4>
                        
                        <div class="flex flex-col gap-4">
                            <?php if(count($reviews) > 0): ?>
                                <?php foreach($reviews as $rv): ?>
                                    <div class="flex gap-4 items-start pb-5 border-b border-gray-50 last:border-0 last:pb-0">
                                        <div class="flex-shrink-0 pt-1">
                                            <?php if (!empty($rv['avatar'])): ?>
                                                <img src=" <?=$dbAvatar?>" class="w-10 h-10 rounded-full object-cover shadow-sm border border-gray-100">
                                            <?php else: ?>
                                                <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm border border-gray-100">
                                                    <?= strtoupper(substr($rv['name'], 0, 1)) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="flex-grow">
                                            <div class="flex justify-between items-start mb-1">
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-bold text-gray-800 text-sm"><?= $rv['name'] ?></span>
                                                        
                                                    </div>
                                                    <div class="flex text-yellow-400 text-xs mt-0.5">
                                                        <?php for($k=1; $k<=5; $k++): ?>
                                                            <span class="material-symbols-outlined text-[14px] <?= $k <= $rv['rating'] ? 'text-yellow-400' : 'text-gray-200' ?>">star</span>
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                                <span class="text-[11px] text-gray-400"><?= date('d/m/Y', strtotime($rv['create_at'])) ?></span>
                                            </div>
                                            <p class="text-gray-600 text-sm leading-relaxed mt-1.5 bg-gray-50 p-2.5 rounded-lg rounded-tl-none"><?= nl2br($rv['comment']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="flex flex-col items-center justify-center py-10 opacity-60">
                                    <span class="material-symbols-outlined text-5xl text-gray-300">rate_review</span>
                                    <p class="text-gray-500 mt-2 text-sm">Chưa có đánh giá nào.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if($totalPages > 1): ?>
                    <div class="flex justify-center mt-6 pt-4 border-t border-gray-100">
                        <div class="flex gap-2">
                            <?php if($currentPage > 1): ?>
                                <a href="?page=productdetail&id=<?= $product['id'] ?>&review_page=<?= $currentPage - 1 ?>#review-section" 
                                   class="px-3 py-1.5 rounded-md border border-gray-200 text-gray-600 hover:bg-gray-50 hover:text-primary transition-colors flex items-center">
                                    <span class="material-symbols-outlined text-xs">arrow_back_ios</span>
                                </a>
                            <?php endif; ?>

                            <?php for($p=1; $p<=$totalPages; $p++): ?>
                                <a href="?page=productdetail&id=<?= $product['id'] ?>&review_page=<?= $p ?>#review-section" 
                                   class="px-3 py-1.5 rounded-md border text-sm font-bold transition-all <?= ($p == $currentPage) ? 'bg-primary text-[#212529] border-primary' : 'border-gray-200 text-gray-600 hover:bg-gray-50' ?>">
                                    <?= $p ?>
                                </a>
                            <?php endfor; ?>

                            <?php if($currentPage < $totalPages): ?>
                                <a href="?page=productdetail&id=<?= $product['id'] ?>&review_page=<?= $currentPage + 1 ?>#review-section" 
                                   class="px-3 py-1.5 rounded-md border border-gray-200 text-gray-600 hover:bg-gray-50 hover:text-primary transition-colors flex items-center">
                                    <span class="material-symbols-outlined text-xs">arrow_forward_ios</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="mt-12 relative group">
            <h2 class="text-[#181710] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-0 pb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-purple-500">grid_view</span> Sản phẩm liên quan
            </h2>
            <div class="relative w-full">
                <button onclick="scrollContainer('related-slider', 'left')" class="absolute -left-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex"><span class="material-symbols-outlined">chevron_left</span></button>

                <div id="related-slider" class="flex overflow-x-auto gap-6 scroll-smooth scrollbar-hide snap-x snap-mandatory px-1 py-4">
                    <?php if (!empty($relatedProducts)): foreach ($relatedProducts as $sp):
                        $imgUrl = !empty($sp['main_image']) ? 'upload/sp/' . $sp['main_image'] : 'https://placehold.co/400';
                        $sale = $sp['sale'] ?? 0;
                        $finalPrice2  = $sp['price'] * (1 - ($sale / 100));
                    ?>
                        <div class="flex-none w-[80%] sm:w-[45%] md:w-[30%] lg:w-[23%] snap-start bg-white dark:bg-white/5 rounded-xl p-4 overflow-hidden group hover:shadow-xl transition-shadow border border-transparent hover:border-primary/30">
                            <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="block w-full cursor-pointer relative rounded-lg overflow-hidden">
                                <?php if($sale > 0): ?>
                                    <span class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-md z-10 shadow-sm">-<?= $sale ?>%</span>
                                <?php endif; ?>
                                <div class="w-full bg-center bg-no-repeat aspect-square bg-cover transform group-hover:scale-105 transition-transform duration-300" style="background-image: url('<?= $imgUrl ?>')"></div>
                            </a>
                            <div class="flex flex-col gap-2 flex-grow mt-3">
                                <a href="?page=productdetail&id=<?= $sp['id']?>" class="hover:text-primary transition-colors">
                                    <h3 class="text-[#181710] dark:text-neutral text-base font-bold leading-normal line-clamp-2 h-[3rem]"><?= htmlspecialchars($sp['name']) ?></h3>
                                </a>
                                <div class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm text-yellow-400">star</span>
                                    <span class="text-sm font-bold text-[#181710] dark:text-neutral"><?= $sp['rating'] ?? 5 ?></span>
                                    <span class="text-xs text-[#8d855e] ml-1">(<?= $sp['rating_count'] ?? 0 ?>)</span>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <p class="text-xl font-black text-[#1A1A1A] dark:text-white"><?= number_format($finalPrice2, 0, ',', '.') ?> đ</p>
                                    <?php if($sale > 0): ?><p class="text-sm text-[#8d855e] line-through"><?= number_format($sp['price'], 0, ',', '.') ?> đ</p><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <p class="w-full text-center text-gray-500">Chưa có sản phẩm liên quan.</p>
                    <?php endif; ?>
                </div>
                <button onclick="scrollContainer('related-slider', 'right')" class="absolute -right-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex"><span class="material-symbols-outlined">chevron_right</span></button>
            </div>
        </div>
    </div>
</main>


<input type="hidden" id="product_id" value="<?= $product['id'] ?>">
<input type="hidden" id="product_name" value="<?= htmlspecialchars($product['name']) ?>">
<input type="hidden" id="product_price" value="<?= $finalPrice ?>">
<input type="hidden" id="product_image" value="<?= htmlspecialchars($product['current_img_url'] ?? $product['main_image']) ?>">

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

    

    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

    .star-rating input { display: none; }
    .star-rating label { color: #D1D5DB; cursor: pointer; transition: color 0.2s; }
    .star-rating input:checked ~ label { color: #FBBF24; }
    .star-rating label:hover, .star-rating label:hover ~ label { color: #FBBF24; }
    
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }


</style>

<script>
    function changeImage(src) { document.getElementById('main-image').src = src; }
    function updateQty(change) {
        const input = document.getElementById('qty');
        let newVal = parseInt(input.value) + change;
        if (newVal < 1) newVal = 1;
        input.value = newVal;
    }
    function addToCart(id) {
        const name = document.getElementById('product_name').value;
        const price = document.getElementById('product_price').value;
        const image = document.getElementById('product_image').value;
        const qty = parseInt(document.getElementById('qty').value);

        // Gọi AJAX thêm vào giỏ. Chú ý: Backend hiện tại của bạn trong addToCartAjax chưa nhận 'quantity'
        // Để nó hoạt động chính xác số lượng, bạn cần vòng lặp hoặc sửa backend.
        // Dưới đây là cách gọi cơ bản tương thích với backend hiện tại của bạn:
        const formData = new FormData();
        formData.append('id', id); formData.append('name', name); formData.append('price', price); formData.append('image', image);

        // Gọi API
        fetch('?page=addtocart_ajax', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const cartCountEl = document.getElementById('cart-count');
                if (cartCountEl) {
                    // Nếu backend chưa hỗ trợ +số lượng nhiều, số count sẽ chỉ tăng 1.
                    // Để đúng logic, bạn nên cập nhật backend `addToCartAjax` nhận thêm $_POST['quantity']
                    cartCountEl.innerText = data.new_count;
                    cartCountEl.classList.remove('hidden');
                    cartCountEl.style.display = 'block';
                }
                alert('Đã thêm sản phẩm vào giỏ hàng!');
            }
        })
        .catch(error => console.error('Error:', error));
    }
    function scrollContainer(id, direction) {
        const container = document.getElementById(id);
        if(container){
            const scrollAmount = container.clientWidth / 1.5;
            if (direction === 'left') { container.scrollBy({ left: -scrollAmount, behavior: 'smooth' }); }
            else { container.scrollBy({ left: scrollAmount, behavior: 'smooth' }); }
        }
    }
</script>