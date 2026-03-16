<main class="flex-1 p-8 overflow-x-hidden">
  <div class="w-full max-w-7xl mx-auto">
    <header class="flex flex-wrap justify-between items-center gap-4 mb-6">
      <h1 class="text-text-light-primary dark:text-text-dark-primary text-4xl font-black">
        Quản lý sản phẩm
      </h1>
      <a href="admin.php?page=addproduct">
        <button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-text-light-primary text-sm font-bold hover:opacity-90 transition-opacity">
           <span class="truncate">Thêm sản phẩm mới</span>
        </button>
      </a>
    </header>

    <div class="overflow-hidden rounded-xl border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark">
      <div class="overflow-x-auto">
        <table class="min-w-full w-full">
          <thead class="bg-background-light dark:bg-background-dark">
            <tr>
              <th class="p-4 w-12 text-left"><input class="h-5 w-5 rounded border-2" type="checkbox" /></th>
              <th class="p-4 text-left text-sm font-medium uppercase">Tên sản phẩm</th>
              <th class="p-4 text-left text-sm font-medium uppercase">Hình ảnh</th>
              <th class="p-4 text-left text-sm font-medium uppercase">Giá & Sale</th>
              <th class="p-4 text-left text-sm font-medium uppercase">Trạng thái</th>
              <th class="p-4 text-left text-sm font-medium uppercase">Hành động</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border-light dark:divide-border-dark">
            <?php if (!empty($dssp)): foreach ($dssp as $sp):
                $active = isset($sp['active']) ? $sp['active'] : 1;
                $imgUrl = !empty($sp['main_image']) ? "upload/sp/" . $sp['main_image'] : "https://placehold.co/50";
                $sale = $sp['sale'] ?? 0;
                $price = $sp['price'];
                $finalPrice = $price * (1 - $sale/100);
            ?>
            <tr class="hover:bg-background-light dark:hover:bg-background-dark transition-colors">
              <td class="p-4"><input class="h-5 w-5 rounded border-2" type="checkbox" /></td>

              <td class="p-4 whitespace-nowrap">
                  <div class="font-medium"><?= htmlspecialchars($sp['name']) ?></div>
                  <div class="text-xs text-gray-500"><?= htmlspecialchars($sp['category_name']) ?></div>
              </td>

              <td class="p-4">
                  <img src="<?= $imgUrl ?>" class="w-12 h-12 object-cover rounded border">
              </td>

              <td class="p-4 whitespace-nowrap">
                  <?php if($sale > 0): ?>
                      <div class="text-red-600 font-bold"><?= number_format($finalPrice) ?> đ</div>
                      <div class="text-xs text-gray-400 line-through"><?= number_format($price) ?> đ</div>
                      <span class="inline-block bg-red-100 text-red-800 text-xs px-2 rounded-full">-<?= $sale ?>%</span>
                  <?php else: ?>
                      <div class="font-bold text-gray-700"><?= number_format($price) ?> đ</div>
                  <?php endif; ?>
              </td>

              <td class="p-4 whitespace-nowrap">
                 <select onchange="updateProductActive(<?= $sp['id'] ?>, this.value)"
                         class="cursor-pointer text-xs font-bold py-1 px-3 rounded-full border-none focus:ring-2 focus:ring-primary
                         <?= $active == 1 ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-800' ?>">
                    <option value="1" <?= $active == 1 ? 'selected' : '' ?>>Hiển thị</option>
                    <option value="0" <?= $active == 0 ? 'selected' : '' ?>>Đã ẩn</option>
                </select>
                <div class="text-xs text-gray-400 mt-1 italic"><?= $sp['status'] ?></div>
              </td>

              <td class="p-4 whitespace-nowrap">
                <div class="flex items-center gap-2">
                  <a href="admin.php?page=updateproduct&idedit=<?= $sp['id'] ?>" class="p-2 rounded-lg hover:bg-blue-100 text-blue-500 transition-colors" title="Sửa">
                      <span class="material-symbols-outlined">edit</span>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="6" class="p-4 text-center">Chưa có sản phẩm nào.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if(isset($total_pages) && $total_pages > 1): ?>
      <div class="flex items-center justify-between p-4 border-t border-border-light dark:border-border-dark">
        <p class="text-sm">Trang <?= $page ?> / <?= $total_pages ?></p>
        <div class="flex items-center gap-2">
          <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <a href="admin.php?page=quanlyproduct&p=<?= $i ?>"
             class="flex items-center justify-center h-8 w-8 rounded-lg text-sm font-bold transition-colors <?= $i == $page ? 'bg-primary text-white' : 'hover:bg-gray-200' ?>">
             <?= $i ?>
          </a>
          <?php endfor; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<script>
function updateProductActive(id, newStatus) {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('active', newStatus);

    fetch('admin.php?page=ajax_update_product_active', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status !== 'success') {
            alert('Lỗi: ' + (data.message || 'Không thể cập nhật'));
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>