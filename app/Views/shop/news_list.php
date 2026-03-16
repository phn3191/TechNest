<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin tức - TechNest Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        <!-- Page Header -->
        <div class="mb-12 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Tin tức & Blog
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Cập nhật những tin tức mới nhất về công nghệ, sản phẩm và xu hướng trong ngành
            </p>
        </div>

        <!-- Blog Grid -->
        <?php if (!empty($posts) && is_array($posts)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($posts as $post): ?>
                    <?php
                    $imgSrc = !empty($post['image']) ? $post['image'] : 'https://via.placeholder.com/800x480?text=No+Image';
                    $title = htmlspecialchars($post['title']);
                    $id = intval($post['id']);
                    ?>
                    
                    <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <!-- Image -->
                        <a href="?page=newsDetail&id=<?= $id ?>" class="block">
                            <div class="relative h-56 overflow-hidden">
                                <img src="<?= $imgSrc ?>" 
                                     alt="<?= $title ?>" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                     onerror="this.src='https://via.placeholder.com/800x480?text=Image+Error'">
                                
                                <!-- Date Badge -->
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-gray-700">
                                    <?= date('d/m/Y', strtotime($post['created_at'])) ?>
                                </div>
                            </div>
                        </a>

                        <!-- Content -->
                        <div class="p-6">
                            <a href="?page=newsDetail&id=<?= $id ?>" class="block group">
                                <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary transition-colors">
                                    <?= $title ?>
                                </h2>
                            </a>

                            <!-- Excerpt (nếu có) -->
                            <?php if (!empty($post['excerpt'])): ?>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                    <?= htmlspecialchars($post['excerpt']) ?>
                                </p>
                            <?php endif; ?>

                            <!-- Read More Link -->
                            <a href="?page=newsDetail&id=<?= $id ?>" 
                               class="inline-flex items-center gap-2 text-primary hover:underline font-semibold text-sm group">
                                Đọc thêm
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="text-center py-20">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Chưa có bài viết nào</h3>
                <p class="text-gray-600">Hãy quay lại sau để xem nội dung mới nhất</p>
            </div>
        <?php endif; ?>

        <!-- Pagination (nếu cần) -->
        <?php if (!empty($posts) && count($posts) > 9): ?>
            <div class="mt-12 flex justify-center gap-2">
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors disabled:opacity-50" disabled>
                    Trang trước
                </button>
                <button class="px-4 py-2 bg-primary text-white rounded-lg font-semibold">
                    1
                </button>
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    2
                </button>
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    3
                </button>
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Trang sau
                </button>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>