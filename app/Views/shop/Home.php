<?php
// =================================================================================
// 1. XỬ LÝ LOGIC PHP (LỌC & SẮP XẾP DỮ LIỆU TỪ BẢNG REVIEW)
// =================================================================================
  $dsdm = $this->danhmuc->layDanhMucHienThi();

    // 2. Gọi hàm lấy sản phẩm trang chủ (đã lọc theo danh mục ẩn)
    $dssp = $this->sanpham->laySanPhamTrangChu();
 $newProducts = $this->sanpham->laySanPhamTrangChu();
  $flashSaleProducts = $this->sanpham->getFlashSaleProducts();
   $latestBlogs = [];
        try {
            $blogModel = new Blog();
            $latestBlogs = $blogModel->getAll();
            if (!empty($latestBlogs)) $latestBlogs = array_slice($latestBlogs, 0, 3);
        } catch (Exception $e) {
            $latestBlogs = [];
        }

// Khởi tạo model Review
$reviewModel = new Review();

// Lấy thống kê từ bảng review (Điểm TB + Tổng lượt đánh giá)
$sqlStats = "SELECT product_id, AVG(rating) as avg_rating, COUNT(*) as total_reviews 
             FROM review 
             GROUP BY product_id";
$rawStats = $reviewModel->db->getall($sqlStats);

// Map dữ liệu vào mảng [id => data]
$reviewMap = [];
if (is_array($rawStats)) {
    foreach ($rawStats as $stat) {
        $reviewMap[$stat['product_id']] = [
            'rating' => round($stat['avg_rating'], 1),
            'count'  => $stat['total_reviews']
        ];
    }
}

// Gán dữ liệu review vào danh sách sản phẩm gốc ($dssp)
foreach ($dssp as &$sp) {
    if (isset($reviewMap[$sp['id']])) {
        $sp['real_rating'] = $reviewMap[$sp['id']]['rating'];
        $sp['real_count']  = $reviewMap[$sp['id']]['count'];
    } else {
        $sp['real_rating'] = 0;
        $sp['real_count']  = 0;
    }
}
unset($sp);


// ... (Đoạn code xử lý $dssp và $newProducts của bạn giữ nguyên) ...

// ===> BỔ SUNG: XỬ LÝ CHO FLASH SALE ($flashSaleProducts) <===
if (!empty($flashSaleProducts)) {
    foreach ($flashSaleProducts as &$fs) {
        if (isset($reviewMap[$fs['id']])) {
            $fs['real_rating'] = $reviewMap[$fs['id']]['rating'];
            $fs['real_count']  = $reviewMap[$fs['id']]['count'];
        } else {
            $fs['real_rating'] = 0;
            $fs['real_count']  = 0;
        }
    }
    unset($fs);
}

// ===> THÊM ĐOẠN NÀY ĐỂ XỬ LÝ CHO SẢN PHẨM MỚI ($newProducts) <===
if (!empty($newProducts)) {
    foreach ($newProducts as &$np) {
        if (isset($reviewMap[$np['id']])) {
            $np['real_rating'] = $reviewMap[$np['id']]['rating'];
            $np['real_count']  = $reviewMap[$np['id']]['count'];
        } else {
            $np['real_rating'] = 0;
            $np['real_count']  = 0;
        }
    }
    unset($np); // Hủy tham chiếu
}
// --- LỌC RA 2 DANH SÁCH ---

// A. DANH SÁCH 1: 4 SẢN PHẨM MỚI NHẤT (Sắp xếp theo ID giảm dần)


// B. DANH SÁCH 2: 4 SẢN PHẨM NỔI BẬT (Rating cao nhất -> Nhiều đánh giá nhất)
$featuredProducts = $dssp;
usort($featuredProducts, function($a, $b) {
    if ($a['real_rating'] != $b['real_rating']) {
        return ($a['real_rating'] < $b['real_rating']) ? 1 : -1;
    }
    return $b['real_count'] - $a['real_count'];
});
$featuredProducts = array_slice($featuredProducts, 0, 8);
?>
<main class="flex flex-col items-center">
    <div class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 py-5">

        <section class="@container mb-8">
            <div class="@[480px]:p-0">
                <div class="relative flex min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 @[480px]:rounded-xl items-start justify-end px-4 pb-10 @[480px]:px-10"
                    style='background-image: linear-gradient(rgba(0, 0, 0, 0.1) 0%, rgba(0, 0, 0, 0.6) 100%), url("upload/banner2.png");'>
                    <div class="flex flex-col gap-2 text-left z-10">
                        <h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl">
                           
                        </h1>
                        <a href="?page=category"><button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 @[480px]:h-12 @[480px]:px-5 bg-primary text-[#181710] text-sm font-bold leading-normal hover:brightness-90 transition-all z-10">
                            <span class="truncate">Mua ngay</span>
                        </button></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 relative group">
            <h2 class="text-[#181710] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-0 pb-5">
                Danh mục sản phẩm
            </h2>
            <div class="relative w-full">
                <button onclick="scrollContainer('category-slider', 'left')" class="absolute -left-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <div id="category-slider" class="flex overflow-x-auto gap-4 scroll-smooth scrollbar-hide snap-x snap-mandatory px-1">
                    <?php if (!empty($dsdm) && is_array($dsdm)): foreach ($dsdm as $danhmuc): ?>
                            <div class="flex-none w-[40%] sm:w-[30%] md:w-[19%] snap-start">
                                <a href="?page=category&id=<?= $danhmuc['id'] ?>" class="flex flex-col gap-3 pb-3 text-center items-center p-4 bg-white dark:bg-white/5 rounded-xl hover:shadow-lg transition-all cursor-pointer h-full border border-transparent hover:border-primary/50">
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-center bg-no-repeat bg-cover rounded-full shadow-sm"
                                        style="background-image: url('upload/dmsp/<?= htmlspecialchars($danhmuc['image']) ?>')">
                                    </div>
                                    <p class="text-[#181710] dark:text-neutral text-sm font-medium leading-normal line-clamp-1">
                                        <?= htmlspecialchars($danhmuc['name']) ?>
                                    </p>
                                </a>
                            </div>
                    <?php endforeach;
                    endif; ?>
                </div>
                <button onclick="scrollContainer('category-slider', 'right')" class="absolute -right-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </section>

        <section class="py-10 relative group">
            <h2 class="text-[#181710] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-0 pb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-yellow-500">star</span> Sản phẩm nổi bật
            </h2>

            <div class="relative w-full">
                <button onclick="scrollContainer('featured-slider', 'left')" class="absolute -left-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>

                <div id="featured-slider" class="flex overflow-x-auto gap-6 scroll-smooth scrollbar-hide snap-x snap-mandatory px-1 py-4">
                    <?php if (!empty($featuredProducts)): foreach ($featuredProducts as $sp):
                            $imgUrl = !empty($sp['main_image']) ? 'upload/sp/' . $sp['main_image'] : 'https://placehold.co/400';
                            $finalPrice = $sp['price'] * (1 - ($sp['sale'] / 100));
                    ?>
                            <div class="flex-none w-[80%] sm:w-[45%] md:w-[30%] lg:w-[23%] snap-start bg-white dark:bg-white/5 rounded-xl p-4 overflow-hidden group hover:shadow-xl transition-shadow border border-transparent hover:border-primary/30">
                                <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="block w-full cursor-pointer relative rounded-lg overflow-hidden">
                                    <?php if ($sp['sale'] > 0): ?>
                                        <span class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-md z-10 shadow-sm">-<?= $sp['sale'] ?>%</span>
                                    <?php endif; ?>
                                    <div class="w-full bg-center bg-no-repeat aspect-square bg-cover transform group-hover:scale-105 transition-transform duration-300"
                                        style="background-image: url('<?= $imgUrl ?>')">
                                    </div>
                                </a>

                                <div class="flex flex-col gap-2 flex-grow mt-3">
                                    <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="hover:text-primary transition-colors">
                                        <h3 class="text-[#181710] dark:text-neutral text-base font-bold leading-normal line-clamp-2 h-[3rem]">
                                            <?= htmlspecialchars($sp['name']) ?>
                                        </h3>
                                    </a>

                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm text-yellow-400">star</span>
                                        <span class="text-sm font-bold text-[#181710] dark:text-neutral"><?= $sp['real_rating'] ?? 0 ?></span>
                                        <span class="text-xs text-[#8d855e] ml-1">(<?= $sp['real_count'] ?? 0 ?> đánh giá)</span>
                                    </div>

                                    <div class="flex items-baseline gap-2">
                                        <p class="text-xl font-black text-[#1A1A1A] dark:text-white">
                                            <?= number_format($finalPrice, 0, ',', '.') ?> đ
                                        </p>
                                        <?php if ($sp['sale'] > 0): ?>
                                            <p class="text-sm text-[#8d855e] line-through"><?= number_format($sp['price'], 0, ',', '.') ?> đ</p>
                                        <?php endif; ?>
                                    </div>
                                    <button type="button"
                                        onclick="addToCartAjax('<?= $sp['id'] ?>', '<?= htmlspecialchars($sp['name'], ENT_QUOTES) ?>', <?= $finalPrice ?>, '<?= $sp['main_image'] ?? '' ?>')"
                                        class="w-full flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/20 dark:bg-primary/20 text-primary text-sm font-bold leading-normal hover:bg-primary hover:text-[#181710] transition-colors">
                                        Thêm vào giỏ hàng
                                    </button>
                                </div>
                            </div>
                    <?php endforeach;
                    endif; ?>
                </div>

                <button onclick="scrollContainer('featured-slider', 'right')" class="absolute -right-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </section>

        <section class="py-10">
            <h2 class="text-[#181710] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-0 pb-3 pt-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-500">new_releases</span> Sản phẩm mới về
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php if (!empty($newProducts)): foreach ($newProducts as $sp):
                        $imgUrl = !empty($sp['main_image']) ? 'upload/sp/' . $sp['main_image'] : 'https://placehold.co/400';
                        $finalPrice = $sp['price'] * (1 - ($sp['sale'] / 100));
                ?>
                        <div class="flex flex-col gap-4 bg-white dark:bg-white/5 rounded-xl p-4 overflow-hidden group hover:shadow-xl transition-shadow">
                            <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="block w-full cursor-pointer relative rounded-lg overflow-hidden">
                                <?php if ($sp['sale'] > 0): ?>
                                    <span class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-md z-10 shadow-sm">-<?= $sp['sale'] ?>%</span>
                                <?php endif; ?>
                                <div class="w-full bg-center bg-no-repeat aspect-square bg-cover transform group-hover:scale-105 transition-transform duration-300"
                                    style="background-image: url('<?= $imgUrl ?>')">
                                </div>
                            </a>

                            <div class="flex flex-col gap-2 flex-grow">
                                <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="hover:text-primary transition-colors">
                                    <h3 class="text-[#181710] dark:text-neutral text-base font-bold leading-normal line-clamp-2 h-[3rem]">
                                        <?= htmlspecialchars($sp['name']) ?>
                                    </h3>
                                </a>

                                <div class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm text-yellow-400">star</span>
                                    <span class="text-sm font-bold text-[#181710] dark:text-neutral"><?= $sp['real_rating'] ?? 0 ?></span>
                                    <span class="text-xs text-[#8d855e] ml-1">(<?= $sp['real_count'] ?? 0 ?>)</span>
                                </div>

                                <div class="flex items-baseline gap-2">
                                    <p class="text-xl font-black text-[#1A1A1A] dark:text-white">
                                        <?= number_format($finalPrice, 0, ',', '.') ?> đ
                                    </p>
                                    <?php if ($sp['sale'] > 0): ?>
                                        <p class="text-sm text-[#8d855e] line-through"><?= number_format($sp['price'], 0, ',', '.') ?> đ</p>
                                    <?php endif; ?>
                                </div>
                                <button type="button"
                                    onclick="addToCartAjax('<?= $sp['id'] ?>', '<?= htmlspecialchars($sp['name'], ENT_QUOTES) ?>', <?= $finalPrice ?>, '<?= $sp['main_image'] ?? '' ?>')"
                                    class="w-full flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary/20 dark:bg-primary/20 text-primary text-sm font-bold leading-normal hover:bg-primary hover:text-[#181710] transition-colors">
                                    Thêm vào giỏ hàng
                                </button>
                            </div>
                        </div>
                <?php endforeach;
                endif; ?>
            </div>
        </section>

    </div>

    <section class="py-10 bg-white dark:bg-white/5 w-full">
        <div class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-5">
                <div>
                    <h2 class="text-[#181710] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em]">
                        Flash Sale <span class="text-red-500 material-symbols-outlined animate-pulse">bolt</span>
                    </h2>
                    <p class="text-[#8d855e] text-sm">Giảm giá cực sâu - Số lượng có hạn!</p>
                </div>
                <div class="flex items-center gap-4">
                    <p class="text-sm font-medium text-[#1A1A1A] dark:text-neutral">Kết thúc trong:</p>
                    <div class="flex gap-2 text-center">
                        <div class="bg-primary text-[#181710] rounded-lg px-3 py-1.5 min-w-[60px]">
                            <div class="text-xl font-bold" id="fs-hours">00</div>
                            <div class="text-xs">GIỜ</div>
                        </div>
                        <div class="bg-primary text-[#181710] rounded-lg px-3 py-1.5 min-w-[60px]">
                            <div class="text-xl font-bold" id="fs-minutes">00</div>
                            <div class="text-xs">PHÚT</div>
                        </div>
                        <div class="bg-primary text-[#181710] rounded-lg px-3 py-1.5 min-w-[60px]">
                            <div class="text-xl font-bold" id="fs-seconds">00</div>
                            <div class="text-xs">GIÂY</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative w-full">
                <button onclick="scrollContainer('flash-sale-slider', 'left')" class="absolute -left-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>

                <div id="flash-sale-slider" class="flex overflow-x-auto gap-6 scroll-smooth scrollbar-hide snap-x snap-mandatory px-1 py-4">
                    <?php if (!empty($flashSaleProducts)): foreach ($flashSaleProducts as $sp):
                            $imgUrl = !empty($sp['main_image']) ? 'upload/sp/' . $sp['main_image'] : 'https://placehold.co/400';
                            $finalPrice = $sp['price'] * (1 - ($sp['sale'] / 100));
                    ?>
                            <div class="flex-none w-[80%] sm:w-[45%] md:w-[30%] lg:w-[23%] snap-start flex flex-col gap-4 bg-background-light dark:bg-background-dark rounded-xl p-4 overflow-hidden group hover:shadow-xl transition-shadow border border-red-500/20">
                                <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="block relative w-full rounded-lg overflow-hidden">
                                    <div class="absolute top-2 right-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-md animate-bounce z-10 shadow-sm">
                                        -<?= $sp['sale'] ?>%
                                    </div>
                                    <div class="w-full bg-center bg-no-repeat aspect-square bg-cover transform group-hover:scale-105 transition-transform duration-300"
                                        style='background-image: url("<?= $imgUrl ?>");'></div>
                                </a>

                                <div class="flex flex-col gap-2 flex-grow">
                                    <a href="?page=productdetail&id=<?= $sp['id'] ?>">
                                        <h3 class="text-[#181710] dark:text-neutral text-base font-bold leading-normal line-clamp-2 h-[3rem]">
                                            <?= htmlspecialchars($sp['name']) ?>
                                        </h3>
                                    </a>
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm text-yellow-400">star</span>
                                        <span class="text-sm font-bold text-[#181710] dark:text-neutral"><?= $sp['real_rating'] ?? 0 ?></span>
                                        <span class="text-xs text-[#8d855e] ml-1">(<?= $sp['real_count'] ?? 0 ?>)</span>
                                    </div>
                                    <div class="flex items-baseline gap-2">
                                        <p class="text-xl font-black text-red-600">
                                            <?= number_format($finalPrice, 0, ',', '.') ?>đ
                                        </p>
                                        <p class="text-sm text-[#8d855e] line-through">
                                            <?= number_format($sp['price'], 0, ',', '.') ?>đ
                                        </p>
                                    </div>
                                    <!-- <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700 mt-2">
                                        <div class="bg-red-600 h-2.5 rounded-full" style="width: <?= rand(40, 90) ?>%"></div>
                                    </div> -->
                                    <p class="text-xs text-red-500 font-bold mt-1">Đã bán <?= rand(10, 100) ?></p>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <p class="w-full text-center text-gray-500 py-4">Hiện không có chương trình Flash Sale.</p>
                    <?php endif; ?>
                </div>

                <button onclick="scrollContainer('flash-sale-slider', 'right')" class="absolute -right-4 top-1/2 -translate-y-1/2 z-10 p-2 bg-white dark:bg-gray-800 text-[#181710] dark:text-white rounded-full shadow-lg border border-gray-100 dark:border-gray-700 hover:bg-primary hover:text-black transition-colors hidden sm:flex">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>

        </div>
    </section>
     <div class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 pt-10 pb-5">
        <h2 class="text-[#181710] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-0 pb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-green-500">thumb_up</span> Đánh giá từ khách hàng
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex items-center gap-1 text-yellow-400 mb-3">
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                    </div>
                    <p class="text-[#181710] dark:text-gray-300 text-sm italic mb-4">"Tôi đã build bộ PC gaming ở đây, nhân viên tư vấn rất nhiệt tình và lắp ráp cực kỳ cẩn thận. Giao hàng nhanh, đóng gói chắc chắn. Sẽ ủng hộ shop dài dài!"</p>
                </div>
                <div class="flex items-center gap-3 border-t border-gray-100 dark:border-gray-700 pt-4">
                    <img src="https://ui-avatars.com/api/?name=Huy+Hoang&background=random" class="w-10 h-10 rounded-full" alt="User">
                    <div>
                        <h4 class="font-bold text-sm text-[#181710] dark:text-white">Nguyễn Huy Hoàng</h4>
                        <p class="text-xs text-[#8d855e]">Đã mua PC Gaming RTX 4070</p>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex items-center gap-1 text-yellow-400 mb-3">
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                    </div>
                    <p class="text-[#181710] dark:text-gray-300 text-sm italic mb-4">"Giá cả cạnh tranh so với mặt bằng chung. Bảo hành điện tử rất tiện lợi. Mình mua màn hình bị lỗi điểm chết được đổi mới ngay lập tức. 10 điểm dịch vụ!"</p>
                </div>
                <div class="flex items-center gap-3 border-t border-gray-100 dark:border-gray-700 pt-4">
                    <img src="https://ui-avatars.com/api/?name=Thuy+Linh&background=random" class="w-10 h-10 rounded-full" alt="User">
                    <div>
                        <h4 class="font-bold text-sm text-[#181710] dark:text-white">Trần Thùy Linh</h4>
                        <p class="text-xs text-[#8d855e]">Đã mua Màn hình LG 27"</p>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex items-center gap-1 text-yellow-400 mb-3">
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                        <span class="material-symbols-outlined fill-current text-sm">star</span>
                    </div>
                    <p class="text-[#181710] dark:text-gray-300 text-sm italic mb-4">"Shop làm việc rất chuyên nghiệp. Đặt hàng online mà 2 tiếng sau đã nhận được hàng nội thành. Sản phẩm chính hãng nguyên seal, rất yên tâm."</p>
                </div>
                <div class="flex items-center gap-3 border-t border-gray-100 dark:border-gray-700 pt-4">
                    <img src="https://ui-avatars.com/api/?name=Minh+Tuan&background=random" class="w-10 h-10 rounded-full" alt="User">
                    <div>
                        <h4 class="font-bold text-sm text-[#181710] dark:text-white">Lê Minh Tuấn</h4>
                        <p class="text-xs text-[#8d855e]">Đã mua Laptop Gaming</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 pb-10">
        <h2 class="text-[#181710] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-0 pb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-purple-500">article</span> Tin tức công nghệ
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (!empty($latestBlogs) && is_array($latestBlogs)) {
                foreach ($latestBlogs as $b) {
                    // Kiểm tra xem image đã có đường dẫn đầy đủ chưa
                    if (!empty($b['image'])) {
                        // Nếu image đã có "upload/" thì không thêm nữa
                        if (strpos($b['image'], 'upload/') === 0) {
                            $img = $b['image']; // Đường dẫn tuyệt đối từ gốc
                        } else {
                            // Reuse images from dmsp folder
                            $img = 'upload/dmsp/' . $b['image']; // Đường dẫn từ gốc project
                        }
                    } else {
                        $img = null;
                    }

                    $title = htmlspecialchars($b['title']);
                    $id = intval($b['id']);
            ?>
                    <article class="bg-white dark:bg-white/5 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 dark:border-gray-700 group">
                        <div class="h-48 overflow-hidden">
                            <?php if ($img): ?>
                                <img src="<?= $img ?>" alt="<?= $title ?>" class="w-full h-48 object-cover" loading="lazy">
                            <?php else: ?>
                                <div class="w-full h-48 bg-gradient-to-br from-gray-300 to-gray-400 dark:from-gray-600 dark:to-gray-700 flex items-center justify-center">
                                    <span class="text-gray-500 text-sm">No Image</span>
                                </div>
                            <?php endif; ?>
                            <class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" alt="News">
                        </div>
                        <div class="p-5 flex flex-col gap-2">
                            <div class="flex items-center gap-2 text-xs text-[#8d855e]">
                                <span class="bg-primary/20 text-primary px-2 py-0.5 rounded">TIPS & TRICKS</span>
                                <span>• <?= isset($b['created_at']) ? date('d/m/Y', strtotime($b['created_at'])) : '' ?></span>
                            </div>
                            <h3 class="text-[#181710] dark:text-white font-bold text-lg leading-snug hover:text-primary cursor-pointer line-clamp-2">
                                <?= $title ?>
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">
                                <!-- Bụi bẩn là kẻ thù số một của linh kiện điện tử. Bài viết này sẽ hướng dẫn bạn các bước chi tiết... -->
                            </p>
                            <a href="?page=newsDetail&id=<?= $id ?>" class="text-primary font-bold text-sm mt-2 hover:underline inline-flex items-center gap-1">
                                Đọc thêm <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </article>




                <?php }
            } else { ?>
                <p class="text-sm text-[#8d855e]">Chưa có bài viết nào.</p>
            <?php } ?>
        </div>
        <div class="mt-6 text-right">
            <a class="text-primary font-bold" href="?page=newsList">Xem tất cả tin →</a>
        </div>
        </section>

     
    </div>
    </main>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    // 1. FLASH SALE TIMER
    function startFlashSaleTimer() {
        const now = new Date();
        const endTime = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 23, 59, 59).getTime();

        const x = setInterval(function() {
            const currentTime = new Date().getTime();
            const distance = endTime - currentTime;
            if (distance < 0) {
                clearInterval(x);
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            if (document.getElementById("fs-hours")) {
                document.getElementById("fs-hours").innerText = hours < 10 ? "0" + hours : hours;
                document.getElementById("fs-minutes").innerText = minutes < 10 ? "0" + minutes : minutes;
                document.getElementById("fs-seconds").innerText = seconds < 10 ? "0" + seconds : seconds;
            }
        }, 1000);
    }
    startFlashSaleTimer();

    // 2. UNIVERSAL SLIDER SCROLL FUNCTION
    function scrollContainer(id, direction) {
        const container = document.getElementById(id);
        if (container) {
            const scrollAmount = container.clientWidth / 1.5;
            if (direction === 'left') {
                container.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            } else {
                container.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }
        }
    }

    // 3. ADD TO CART AJAX
    function addToCartAjax(id, name, price, image) {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('name', name);
        formData.append('price', price);
        formData.append('image', image);

        fetch('?page=addtocart_ajax', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const cartCountEl = document.getElementById('cart-count');
                    if (cartCountEl) {
                        cartCountEl.innerText = data.new_count;
                        cartCountEl.classList.remove('hidden');
                        cartCountEl.style.display = 'block';
                    }
                    alert('Đã thêm sản phẩm vào giỏ hàng');
                }
            })
            .catch(error => console.error('Error:', error));
    }
</script>