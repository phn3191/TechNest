<?php
// Kiểm tra xem $sp_edit có dữ liệu không
if (isset($sp_edit)) {
    $name = $sp_edit[0]['name'];
    $price = $sp_edit[0]['price'];
    $quantity = $sp_edit[0]['quantity'];
    $description = $sp_edit[0]['description'];
    $cat_id = $sp_edit[0]['category_id'];
    $image = $sp_edit[0]['image'];
    $brand = $sp_edit[0]['brand'] ?? '';
    $status = $sp_edit[0]['status'] ?? 'còn hàng';
} else {
    $name = '';
    $price = 0;
    $quantity = 0;
    $description = '';
    $cat_id = 0;
    $image = '';
    $brand = '';
    $status = 'còn hàng';
}
?>

<main class="flex-1 p-8">
    <div class="relative flex w-full max-w-2xl flex-col mx-auto rounded-lg bg-white shadow-lg">

        <!-- Header -->
        <div class="flex items-center justify-between gap-3 border-b border-[#e6e4db] p-6">
            <h1 class="text-2xl font-bold text-[#181711]">Sửa sản phẩm</h1>
            <button type="button" class="flex h-8 w-8 items-center justify-center rounded-full text-[#8c845f] hover:bg-gray-100"
                    onclick="window.location='index.php?act=product';">
                <span class="material-symbols-outlined text-2xl">close</span>
            </button>
        </div>

        <!-- FORM -->
        <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 p-6">

            <!-- Tên sản phẩm -->
            <label class="flex flex-col">
                <span class="pb-2 text-base font-medium text-[#181711]">Tên sản phẩm</span>
                <input name="name" required class="form-input h-14 w-full rounded-lg border p-[15px]"
                       placeholder="Tên sản phẩm" value="<?=$name ?>">
            </label>

            <!-- Danh mục -->
            <label class="flex flex-col">
                <span class="pb-2 text-base font-medium text-[#181711]">Danh mục</span>
                <select name="category_id" required class="form-select h-14 w-full rounded-lg border p-[15px]">
                    <option disabled value="">Chọn danh mục</option>
                    <?php foreach ($categories as $cate): ?>
                        <option value="<?= $cate['id'] ?>" <?= ($cat_id == $cate['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cate['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <!-- Thương hiệu -->
            <label class="flex flex-col">
                <span class="pb-2 text-base font-medium text-[#181711]">Thương hiệu</span>
                <input name="brand" class="form-input h-14 w-full rounded-lg border p-[15px]"
                       placeholder="Ví dụ: ASUS, NVIDIA, Apple" value="<?=$brand?>">
            </label>

            <!-- Trạng thái -->
            <label class="flex flex-col">
                <span class="pb-2 text-base font-medium text-[#181711]">Trạng thái</span>
                <select name="status" class="form-select h-14 w-full rounded-lg border p-[15px]">
                    <option value="còn hàng" <?= ($status == 'còn hàng') ? 'selected' : '' ?>>Còn hàng</option>
                    <option value="hết hàng" <?= ($status == 'hết hàng') ? 'selected' : '' ?>>Hết hàng</option>
                </select>
            </label>

            <!-- Mô tả -->
            <label class="flex flex-col">
                <span class="pb-2 text-base font-medium text-[#181711]">Mô tả</span>
                <textarea name="description" class="form-textarea w-full rounded-lg border p-[15px] min-h-32"
                          placeholder="Nhập mô tả chi tiết..."><?=$description ?></textarea>
            </label>

            <!-- Giá -->
            <label class="flex flex-col">
                <span class="pb-2 text-base font-medium text-[#181711]">Giá sản phẩm</span>
                <input name="price" type="number" min="0" required class="form-input h-14 w-full rounded-lg border p-[15px]"
                       placeholder="0" value="<?=$price?>">
            </label>

            <!-- Hình ảnh -->
            <label class="flex flex-col">
                <span class="pb-2 text-base font-medium text-[#181711]">Hình ảnh sản phẩm</span>
                <?php if ($image): ?>
                    <img src="<?=$image?>" alt="Hình sản phẩm" class="mb-2 w-32 h-32 object-cover border rounded">
                <?php endif; ?>
                <div class="flex flex-col items-center p-8 border-2 border-dashed rounded-lg">
                    <span class="material-symbols-outlined text-5xl text-[#8c845f] mb-2">cloud_upload</span>
                    <p class="font-semibold">Kéo & thả tệp vào đây</p>
                    <p class="text-[#8c845f]">Hoặc chọn từ máy</p>
                    <button type="button" onclick="document.getElementById('images').click();" class="mt-2 px-4 py-2 rounded-lg bg-primary/20">Duyệt tập tin</button>
                    <input id="images" name="images[]" type="file" multiple class="hidden">
                </div>
            </label>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 border-t border-[#e6e4db] pt-6">
                <button type="button" class="h-10 min-w-[84px] rounded-lg border bg-white px-4 text-sm font-bold text-[#181711]" onclick="window.location='index.php?act=product';">Hủy</button>
                <input type="submit" name="editproduct" value="Lưu thay đổi" class="h-10 min-w-[84px] cursor-pointer rounded-lg bg-yellow-400 px-4 text-sm font-bold text-[#181711] hover:bg-yellow-500">
            </div>

        </form>

    </div>
</main>
