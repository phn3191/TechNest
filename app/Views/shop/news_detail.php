<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> - TechNest Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <!-- Main Content -->
    <article class="max-w-4xl mx-auto px-4 py-12">
        <!-- Breadcrumb -->
        <nav class="mb-8 text-sm text-gray-600">
            <a href="?page=home" class="hover:text-primary">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="?page=newsList" class="hover:text-primary">Tin tức</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900"><?= htmlspecialchars($post['title']) ?></span>
        </nav>

        <!-- Article Header -->
        <header class="mb-8">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 leading-tight">
                <?= htmlspecialchars($post['title']) ?>
            </h1>
            
            <div class="flex items-center gap-4 text-gray-600 text-sm">
                <time datetime="<?= $post['created_at'] ?>">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <?= date('d/m/Y', strtotime($post['created_at'])) ?>
                </time>
                
                <?php if (!empty($post['updated_at'])): ?>
                    <span class="text-gray-400">|</span>
                    <span>Cập nhật: <?= date('d/m/Y', strtotime($post['updated_at'])) ?></span>
                <?php endif; ?>
            </div>
        </header>

        <!-- Featured Image -->
        <?php if (!empty($post['image'])): ?>
            <div class="mb-10 rounded-xl overflow-hidden shadow-lg">
                <img src="<?= htmlspecialchars($post['image']) ?>" 
                     alt="<?= htmlspecialchars($post['title']) ?>"
                     class="w-full h-80 object-cover">
            </div>
        <?php endif; ?>

        <!-- Article Content -->
        <div class="prose prose-lg max-w-none">
            <div class="article-content bg-white rounded-xl shadow-sm p-8 md:p-12">
                <?= $post['content'] ?>
            </div>
        </div>

        <!-- Social Share (Optional) -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <p class="text-gray-600 mb-4 font-semibold">Chia sẻ bài viết:</p>
            <div class="flex gap-3">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($_SERVER['REQUEST_URI']) ?>" 
                   target="_blank"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($_SERVER['REQUEST_URI']) ?>&text=<?= urlencode($post['title']) ?>" 
                   target="_blank"
                   class="bg-sky-500 text-white px-4 py-2 rounded-lg hover:bg-sky-600 transition-colors">
                    Twitter
                </a>
            </div>
        </div>

        <!-- Back to Blog List -->
        <div class="mt-12 text-center">
            <a href="?page=newsList" 
               class="inline-flex items-center gap-2 text-primary hover:underline font-semibold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Quay lại danh sách tin tức
            </a>
        </div>
    </article>

    <style>
        /* Styling cho nội dung bài viết */
        .article-content h1 {
            font-size: 2.25rem;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1rem;
            line-height: 1.2;
            color: #1a1a1a;
        }

        .article-content h2 {
            font-size: 1.875rem;
            font-weight: 600;
            margin-top: 1.75rem;
            margin-bottom: 0.875rem;
            line-height: 1.3;
            color: #2d2d2d;
        }

        .article-content h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            color: #404040;
        }

        .article-content p {
            margin-bottom: 1.25rem;
            line-height: 1.75;
            color: #4a5568;
            font-size: 1.125rem;
        }

        .article-content ul, .article-content ol {
            margin-left: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .article-content li {
            margin-bottom: 0.5rem;
            line-height: 1.75;
            color: #4a5568;
        }

        .article-content strong {
            font-weight: 600;
            color: #2d3748;
        }

        .article-content em {
            font-style: italic;
        }

        .article-content a {
            color: #3b82f6;
            text-decoration: underline;
        }

        .article-content a:hover {
            color: #2563eb;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            margin: 1.5rem 0;
        }

        .article-content blockquote {
            border-left: 4px solid #e5e7eb;
            padding-left: 1rem;
            margin: 1.5rem 0;
            font-style: italic;
            color: #6b7280;
        }

        .article-content code {
            background-color: #f3f4f6;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-size: 0.875em;
            font-family: monospace;
        }

        .article-content pre {
            background-color: #1f2937;
            color: #f9fafb;
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            margin: 1.5rem 0;
        }

        .article-content pre code {
            background-color: transparent;
            padding: 0;
            color: inherit;
        }
    </style>
</body>
</html>