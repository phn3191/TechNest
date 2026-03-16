<?php 
$isEdit = isset($post); // Kiểm tra là thêm mới hay chỉnh sửa
?>
        <div class="p-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">
                    <?= $isEdit ? 'Chỉnh sửa bài viết' : 'Thêm bài viết mới' ?>
                </h1>
                <p class="text-gray-600 mt-2">
                    <?= $isEdit ? 'Cập nhật thông tin bài viết của bạn' : 'Tạo một bài viết mới cho blog' ?>
                </p>
            </div>

            <!-- Form -->
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Content Area -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Title -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tiêu đề bài viết <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" required
                                   value="<?= $isEdit ? htmlspecialchars($post['title']) : '' ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Nhập tiêu đề bài viết...">
                        </div>

                        <!-- Slug -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Slug URL (Để trống để tự động tạo)
                            </label>
                            <input type="text" name="slug"
                                   value="<?= $isEdit ? htmlspecialchars($post['slug'] ?? '') : '' ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="vi-du-slug-url">
                            <p class="text-xs text-gray-500 mt-1">
                                URL thân thiện cho bài viết (tự động tạo từ tiêu đề nếu để trống)
                            </p>
                        </div>

                        <!-- Content Editor -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nội dung bài viết <span class="text-red-500">*</span>
                            </label>
                            <textarea name="content" id="editor" rows="20" required
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                      placeholder="Nhập nội dung bài viết của bạn..."><?= $isEdit ? htmlspecialchars($post['content']) : '' ?></textarea>
                            
                            <!-- Hướng dẫn sử dụng HTML -->
                            <div class="mt-3 p-3 bg-blue-50 rounded border border-blue-200">
                                <!-- <p class="text-sm text-blue-800 font-semibold mb-2">💡 Hướng dẫn định dạng:</p>
                                <!-- <ul class="text-xs text-blue-700 space-y-1">
                                    <li><code>&lt;h1&gt;Tiêu đề chính&lt;/h1&gt;</code> - Tiêu đề lớn nhất</li>
                                    <li><code>&lt;h2&gt;Tiêu đề phụ&lt;/h2&gt;</code> - Tiêu đề cấp 2</li>
                                    <li><code>&lt;p&gt;Đoạn văn&lt;/p&gt;</code> - Đoạn văn bản thường</li>
                                    <li><code>&lt;strong&gt;Chữ đậm&lt;/strong&gt;</code> - In đậm</li>
                                    <li><code>&lt;em&gt;Chữ nghiêng&lt;/em&gt;</code> - In nghiêng</li>
                                    <li><code>&lt;ul&gt;&lt;li&gt;Mục&lt;/li&gt;&lt;/ul&gt;</code> - Danh sách không thứ tự</li>
                                </ul> --> 
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Image Upload -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Hình ảnh đại diện
                            </label>
                            
                            <?php if ($isEdit && !empty($post['image'])): ?>
                                <div class="mb-4">
                                    <img src="<?= htmlspecialchars($post['image']) ?>" 
                                         alt="Current image"
                                         class="w-full h-48 object-cover rounded-lg">
                                    <p class="text-xs text-gray-500 mt-2">Ảnh hiện tại</p>
                                </div>
                            <?php endif; ?>
                            
                            <input type="file" name="image" accept="image/*"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                   onchange="previewImage(event)">
                            
                            <div id="imagePreview" class="mt-4 hidden">
                                <img src="" alt="Preview" class="w-full h-48 object-cover rounded-lg">
                                <p class="text-xs text-gray-500 mt-2">Xem trước ảnh mới</p>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Trạng thái
                            </label>
                            <select name="status" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="draft" <?= ($isEdit && $post['status'] === 'draft') ? 'selected' : '' ?>>
                                    Bản nháp
                                </option>
                                <option value="published" <?= ($isEdit && $post['status'] === 'published') ? 'selected' : '' ?>>
                                    Xuất bản
                                </option>
                            </select>
                            <p class="text-xs text-gray-500 mt-2">
                                Chỉ bài viết "Xuất bản" mới hiển thị trên trang chủ
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="bg-white p-6 rounded-lg shadow-md space-y-3">
                            <button type="submit" 
                                    class="w-full bg-primary hover:bg-primary/80 text-white px-6 py-3 rounded-lg font-semibold transition-all">
                                <?= $isEdit ? 'Cập nhật bài viết' : 'Tạo bài viết' ?>
                            </button>
                            <a href="admin.php?page=blogList" 
                               class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-all">
                                Hủy bỏ
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Preview image trước khi upload
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    const img = preview.querySelector('img');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('hidden');
    }
}
</script>
<!-- CKEditor (classic) -->
<script src="https://cdn.ckeditor.com/4.20.2/standard/ckeditor.js"></script>
<script>
        if (typeof CKEDITOR !== 'undefined') {
                CKEDITOR.replace('editor', { height: 400 });
        }
</script>
        </div>
      </div>
    </div>
  </div>
</body>
</html>