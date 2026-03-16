
        <div class="p-6">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-4">
                        <h1 class="text-2xl font-semibold text-gray-800">Quản lý Bài viết</h1>
                        <a href="admin.php?page=blogAdd" 
                           class="bg-primary hover:bg-primary/80 text-white px-4 py-1.5 rounded-md text-sm font-medium transition-all">
                            + Thêm bài viết mới
                        </a>
                    </div>

                    <!-- Table -->
                    <div class="bg-white rounded-md overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hình ảnh</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiêu đề</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày tạo</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <?php if (!empty($all) && is_array($all)): ?>
                                    <?php foreach ($all as $post): ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">
                                                <?= $post['id'] ?>
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap">
                                                <?php if (!empty($post['image'])): ?>
                                                    <img src="<?= htmlspecialchars($post['image']) ?>" 
                                                         alt="<?= htmlspecialchars($post['title']) ?>"
                                                         class="w-12 h-12 object-cover rounded">
                                                <?php else: ?>
                                                    <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                                        <span class="text-gray-400 text-xs">No image</span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4 py-2">
                                                <div class="text-sm font-medium text-gray-900 max-w-[200px] truncate">
                                                    <?= htmlspecialchars($post['title']) ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">
                                                <?= htmlspecialchars($post['slug'] ?? '') ?>
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap">
                                                <?php if ($post['status'] === 'published'): ?>
                                                    <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Đã xuất bản
                                                    </span>
                                                <?php else: ?>
                                                    <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                        Bản nháp
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">
                                                <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?>
                                            </td>
                                            <td class="px-4 py-2 whitespace-nowrap text-center text-sm font-medium">
                                                <a href="admin.php?page=blogEdit&id=<?= $post['id'] ?>" 
                                                   class="text-blue-600 hover:text-blue-900 mr-2 text-sm">
                                                    Sửa
                                                </a>
                                                <a href="admin.php?page=blogDelete&id=<?= $post['id'] ?>" 
                                                   onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')"
                                                   class="text-red-600 hover:text-red-900 text-sm">
                                                    Xóa
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                            Chưa có bài viết nào. 
                                            <a href="admin.php?page=blogAdd" class="text-primary hover:underline">
                                                Tạo bài viết đầu tiên
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </body>
        </html>