<?php

// 1. Cấu hình phân trang
$limit = 9; // Số sản phẩm hiển thị trên 1 trang
$page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
if ($page < 1) $page = 1;

// 2. Xử lý mảng sản phẩm ($dssp được truyền từ Controller)
// Nếu không có sản phẩm nào, khởi tạo mảng rỗng để tránh lỗi
if (!isset($dssp)) $dssp = [];

$total_products = count($dssp); // Tổng số sản phẩm sau khi lọc
$totalPages = ceil($total_products / $limit); // Tổng số trang

// Đảm bảo trang hiện tại không vượt quá tổng số trang
if ($page > $totalPages && $totalPages > 0) $page = $totalPages;

// Cắt mảng $dssp để chỉ lấy sản phẩm cho trang hiện tại
// (Giả lập LIMIT offset, limit của SQL bằng PHP)
$display_products = array_slice($dssp, ($page - 1) * $limit, $limit);

// 3. Xử lý Giá lớn nhất (Max Price)
// Kiểm tra nếu biến $maxPrice chưa có thì gán mặc định
$maxPrice = isset($maxPrice) ? $maxPrice : 10000000;
if (isset($this->sanpham) && method_exists($this->sanpham, 'getMaxPrice')) {
    $maxPrice = $this->sanpham->getMaxPrice();
}
// Lấy giá đang lọc từ URL (nếu có), nếu không thì lấy giá max mặc định
$currentFilterMaxPrice = isset($_GET["maxprice"]) ? intval($_GET["maxprice"]) : $maxPrice;

// 4. Hàm Helper: Tạo URL phân trang nhưng VẪN GIỮ NGUYÊN bộ lọc (Brand, Price...)
function getPageUrl($pageNum) {
    $params = $_GET; // Lấy tất cả tham số hiện tại trên URL
    $params['page_num'] = $pageNum; // Chỉ thay đổi số trang
    return '?' . http_build_query($params); // Tạo lại chuỗi URL query
}
?>

<main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="flex flex-col lg:flex-row gap-8">

    <aside class="w-full lg:w-1/4 xl:w-1/5 space-y-6">

      <div class="flex justify-between items-center">
        <h3 class="text-xl font-bold">Lọc sản phẩm</h3>
        <button class="text-sm font-medium text-gray-500 hover:text-primary"
          onclick="window.location.href='?page=category'">
          Đặt lại
        </button>
      </div>

      <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
        <h4 class="font-semibold mb-3">Phạm vi giá</h4>

        <div class="relative h-2 w-full rounded-full bg-gray-200 dark:bg-gray-700" id="priceRangeBar">
          <div class="absolute h-2 rounded-full bg-primary" id="priceRangeSelected"
            style="left: 0%; right: <?= 100 - ($currentFilterMaxPrice / $maxPrice * 100) ?>%;"></div>

          <div id="maxThumb"
            class="absolute -top-1.5 h-5 w-5 rounded-full bg-white dark:bg-gray-300 border-2 border-primary cursor-pointer"
            style="left: <?= ($currentFilterMaxPrice / $maxPrice * 100) ?>%;"></div>
        </div>

        <div class="flex justify-between mt-3 text-sm text-gray-500">
          <span>0₫</span>
          <span id="maxPriceLabel"><?= number_format($currentFilterMaxPrice) ?>₫</span>
        </div>
      </div>

      <div class="border-t border-gray-200 dark:border-gray-700 pt-4 space-y-2">
        <h4 class="font-semibold">Thương hiệu</h4>

        <?php if (!empty($firstBrands)): ?>
            <?php foreach ($firstBrands as $brand): ?>
            <label class="flex items-center space-x-2 cursor-pointer">
                <input class="brand-checkbox form-checkbox rounded text-primary focus:ring-primary/50"
                type="checkbox" value="<?= htmlspecialchars($brand['brand']) ?>"
                <?= (isset($_GET['brand']) && in_array($brand['brand'], $_GET['brand'])) ? "checked" : "" ?>>
                <span><?= htmlspecialchars($brand['brand']) ?></span>
            </label>
            <?php endforeach; ?>
        <?php endif; ?>

        <div id="moreBrands" class="<?= (empty($moreBrands)) ? 'hidden' : ((count($moreBrands) > 0) ? 'hidden' : '') ?> space-y-2">
          <?php if (!empty($moreBrands)): ?>
              <?php foreach ($moreBrands as $brand): ?>
                <label class="flex items-center space-x-2 cursor-pointer">
                <input class="brand-checkbox form-checkbox rounded text-primary focus:ring-primary/50"
                    type="checkbox" value="<?= htmlspecialchars($brand['brand']) ?>"
                    <?= (isset($_GET['brand']) && in_array($brand['brand'], $_GET['brand'])) ? "checked" : "" ?>>
                <span><?= htmlspecialchars($brand['brand']) ?></span>
                </label>
              <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <?php if (!empty($moreBrands)): ?>
          <button id="toggleBrandsBtn" class="text-primary hover:underline text-sm font-medium mt-2">Xem thêm</button>
        <?php endif; ?>
      </div>

      <div class="border-t border-gray-200 dark:border-gray-700 pt-4 space-y-2">
        <h4 class="font-semibold mb-2">Danh mục</h4>
        <div class="flex flex-col space-y-2">
          <?php if (!empty($firstCategories)): ?>
              <?php foreach ($firstCategories as $category): ?>
                <div class="p-2 border rounded cursor-pointer category-item transition-colors hover:border-primary
                <?= (isset($_GET['category_id']) && $_GET['category_id'] == $category['id']) ? 'bg-primary text-white border-primary' : 'bg-white dark:bg-transparent border-gray-200' ?>"
                data-id="<?= $category['id'] ?>" onclick="selectCategory(this)">
                <?= htmlspecialchars($category['name']) ?>
                </div>
              <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <?php if (!empty($moreCategories)): ?>
          <div id="moreCategories" class="flex flex-col space-y-2 mt-2 hidden">
            <?php foreach ($moreCategories as $category): ?>
              <div class="p-2 border rounded cursor-pointer category-item transition-colors hover:border-primary
                <?= (isset($_GET['category_id']) && $_GET['category_id'] == $category['id']) ? 'bg-primary text-white border-primary' : 'bg-white dark:bg-transparent border-gray-200' ?>"
                data-id="<?= $category['id'] ?>" onclick="selectCategory(this)">
                <?= htmlspecialchars($category['name']) ?>
              </div>
            <?php endforeach; ?>
          </div>
          <button id="showMoreCategories" class="text-primary text-sm mt-2 hover:underline">Xem thêm</button>
        <?php endif; ?>
      </div>

      <button id="applyFilterBtn" class="w-full flex items-center justify-center h-11 px-6 rounded-lg bg-primary text-black font-bold text-sm tracking-wide hover:brightness-90 transition mt-6 shadow-md">
        Áp dụng bộ lọc
      </button>
    </aside>

    <div class="w-full lg:w-3/4 xl:w-4/5 flex flex-col justify-between">

      <div>
        <?php if (empty($display_products)): ?>
            <div class="w-full text-center py-20 bg-gray-50 dark:bg-white/5 rounded-xl border border-dashed border-gray-300">
                <span class="material-symbols-outlined text-4xl text-gray-400 mb-2">sentiment_dissatisfied</span>
                <p class="text-xl text-gray-500">Không tìm thấy sản phẩm nào phù hợp với bộ lọc.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php foreach ($display_products as $sp): ?>
                <div class="group flex flex-col rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="relative w-full overflow-hidden">
                    <div class="w-full bg-center bg-cover aspect-square rounded-t-lg transition-transform duration-500 group-hover:scale-105"
                        style='background-image: url("<?= 'upload/sp/'.$sp['main_image'] ?>")'></div>
                    </a>
                    <div class="p-4 flex flex-col flex-grow">
                    <p class="text-base font-semibold line-clamp-2 text-[#181710] dark:text-white"><?= $sp['name'] ?></p>
                    <p class="text-lg font-bold text-primary my-2"><?= number_format($sp['price']) ?> đ</p>
                    <a href="?page=productdetail&id=<?= $sp['id'] ?>"
                        class="mt-auto w-full h-10 flex items-center justify-center rounded bg-primary text-black font-bold hover:brightness-90 transition">
                        Xem chi tiết
                    </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
      </div>

      <?php if ($totalPages > 1): ?>
      <div class="mt-10 flex justify-center items-center gap-2">

        <?php if ($page > 1): ?>
            <a href="<?= getPageUrl($page - 1) ?>"
               class="px-4 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-600 dark:text-white transition">
               &laquo; Trước
            </a>
        <?php else: ?>
            <span class="px-4 py-2 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed dark:bg-white/5 dark:border-gray-700">
               &laquo; Trước
            </span>
        <?php endif; ?>

        <div class="flex gap-1">
            <?php
            $range = 2; // Hiển thị 2 trang xung quanh trang hiện tại
            for ($i = max(1, $page - $range); $i <= min($totalPages, $page + $range); $i++) {
                $activeClass = ($i == $page)
                    ? 'bg-primary text-black font-bold border-primary'
                    : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-white/10 dark:text-white';

                echo '<a href="'.getPageUrl($i).'" class="w-10 h-10 flex items-center justify-center rounded-lg border transition '.$activeClass.'">'.$i.'</a>';
            }
            ?>
        </div>

        <?php if ($page < $totalPages): ?>
            <a href="<?= getPageUrl($page + 1) ?>"
               class="px-4 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-600 dark:text-white transition">
               Sau &raquo;
            </a>
        <?php else: ?>
            <span class="px-4 py-2 rounded-lg border border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed dark:bg-white/5 dark:border-gray-700">
               Sau &raquo;
            </span>
        <?php endif; ?>

      </div>
      <?php endif; ?>

    </div>
  </div>
</main>

<script>
  /* ================================================================
     CHÚ THÍCH PHP INJECTION (Dữ liệu từ Server -> Client)
     ================================================================
  */

  // 1. Lấy giá lớn nhất từ Database để JS biết giới hạn của thanh trượt
  // PHP sẽ in số (ví dụ: 15000000) vào đây.
  let maxPrice = <?= $maxPrice ?>;

  // 2. Lấy giá trị người dùng đang lọc (nếu có) từ URL
  // Để JS biết đặt nút kéo ở vị trí nào khi trang vừa tải xong.
  let currentPrice = <?= $currentFilterMaxPrice ?>;

  // 3. Lấy ID danh mục đang chọn (Nếu có)
  // - isset($_GET...): Kiểm tra xem người dùng có chọn danh mục nào chưa.
  // - json_encode(...): Chuyển ID thành chuỗi an toàn cho JS (ví dụ: "5" hoặc "dell").
  // - "null": Nếu không chọn gì, gán giá trị null cho JS.
  let selectedCategory = <?= isset($_GET['category_id']) && $_GET['category_id'] != '' ? json_encode($_GET['category_id']) : "null" ?>;

  /* ================================================================ */

  // UI Elements của Slider
  const maxThumb = document.getElementById("maxThumb");
  const selectedBar = document.getElementById("priceRangeSelected");
  const maxPriceLabel = document.getElementById("maxPriceLabel");

  // Hàm cập nhật giao diện Slider
  function updateSlider(percent) {
    maxThumb.style.left = percent + "%";
    selectedBar.style.right = (100 - percent) + "%";
    maxPriceLabel.textContent = currentPrice.toLocaleString() + "₫";
  }

  // Khởi tạo slider ngay khi trang load
  if(maxPrice > 0) {
      updateSlider((currentPrice / maxPrice) * 100);
  }

  // Sự kiện kéo thả (Drag & Drop) Slider
  if (maxThumb) {
      maxThumb.addEventListener("mousedown", function(e) {
        e.preventDefault();
        document.onmousemove = function(event) {
          const bar = document.getElementById("priceRangeBar");
          const rect = bar.getBoundingClientRect();
          let percent = ((event.clientX - rect.left) / rect.width) * 100;

          // Giới hạn 0% - 100%
          if (percent < 0) percent = 0;
          if (percent > 100) percent = 100;

          // Tính toán giá tiền tương ứng
          currentPrice = Math.round((percent / 100) * maxPrice);
          updateSlider(percent);
        };
        document.onmouseup = function() {
          document.onmousemove = null;
          document.onmouseup = null;
        };
      });
  }

  // Hàm chọn danh mục (có chức năng Toggle - Bỏ chọn)
  function selectCategory(el) {
    const clickedId = el.getAttribute("data-id");

    // Nếu bấm vào cái đang chọn -> Hủy chọn (về null)
    if (selectedCategory == clickedId) {
        selectedCategory = null;
        el.classList.remove('bg-primary', 'text-white', 'border-primary');
        el.classList.add('bg-white', 'dark:bg-transparent', 'border-gray-200');
    }
    // Nếu bấm vào cái mới -> Chọn cái đó
    else {
        document.querySelectorAll('.category-item').forEach(item => {
            item.classList.remove('bg-primary', 'text-white', 'border-primary');
            item.classList.add('bg-white', 'dark:bg-transparent', 'border-gray-200');
        });
        selectedCategory = clickedId;
        el.classList.remove('bg-white', 'dark:bg-transparent', 'border-gray-200');
        el.classList.add('bg-primary', 'text-white', 'border-primary');
    }
  }

  // Sự kiện click nút "Áp dụng bộ lọc"
  document.getElementById("applyFilterBtn").addEventListener("click", function() {
    const url = new URL(window.location.href);

    // 1. Reset về trang 1 (Quan trọng để tránh lỗi khi đang ở trang xa mà lọc ra ít kết quả)
    url.searchParams.delete("page_num");

    // 2. Xử lý Brand: Xóa params cũ và thêm các brand đang check
    url.searchParams.delete("brand[]");
    // Loop xóa triệt để
    const keys = Array.from(url.searchParams.keys());
    for (const key of keys) {
        if (key === 'brand[]' || key === 'brand') url.searchParams.delete(key);
    }
    const brands = Array.from(document.querySelectorAll(".brand-checkbox:checked")).map(cb => cb.value);
    brands.forEach(b => url.searchParams.append("brand[]", b));

    // 3. Xử lý Category: Nếu có chọn thì thêm, không thì xóa
    if (selectedCategory) {
        url.searchParams.set("category_id", selectedCategory);
    } else {
        url.searchParams.delete("category_id");
    }

    // 4. Xử lý Giá: Thêm giá max hiện tại vào URL
    url.searchParams.set("maxprice", currentPrice);

    // Reload trang với URL mới
    window.location.href = url.toString();
  });

  // UI Helpers: Nút xem thêm Brand/Category
  const toggleBrandsBtn = document.getElementById("toggleBrandsBtn");
  const moreBrandsDiv = document.getElementById("moreBrands");
  if (toggleBrandsBtn && moreBrandsDiv) {
    toggleBrandsBtn.addEventListener("click", () => {
      moreBrandsDiv.classList.toggle("hidden");
      toggleBrandsBtn.textContent = moreBrandsDiv.classList.contains("hidden") ? "Xem thêm" : "Thu gọn";
    });
  }
  const showMoreCategories = document.getElementById("showMoreCategories");
  const moreCategoriesDiv = document.getElementById("moreCategories");
  if (showMoreCategories && moreCategoriesDiv) {
    showMoreCategories.addEventListener("click", () => {
      moreCategoriesDiv.classList.toggle("hidden");
      showMoreCategories.textContent = moreCategoriesDiv.classList.contains("hidden") ? "Xem thêm" : "Thu gọn";
    });
  }
</script>