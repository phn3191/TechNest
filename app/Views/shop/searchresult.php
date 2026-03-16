<main class="w-full max-w-7xl px-4 sm:px-8 lg:px-10 py-10 mx-auto">
    <h1 class="text-2xl font-bold mb-4 text-[#181710] dark:text-white">Kết quả tìm kiếm</h1>
    <p class="mb-8 text-gray-600 dark:text-gray-300"><?= $search_message ?></p>

    <?php if (!empty($dssp_search)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($dssp_search as $sp): ?>
                <div class="flex flex-col gap-4 bg-white dark:bg-white/5 rounded-xl p-4 overflow-hidden group hover:shadow-xl transition-shadow border border-gray-100 dark:border-gray-800">
                    <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="block w-full cursor-pointer">
                        <div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg transform group-hover:scale-105 transition-transform duration-300"
                             style="background-image: url('upload/sp/<?= htmlspecialchars($sp['main_image'] ?? 'default.jpg') ?>')">
                        </div>
                    </a>
                    <div class="flex flex-col gap-2 flex-grow">
                        <a href="?page=productdetail&id=<?= $sp['id'] ?>" class="hover:text-primary transition-colors">
                            <h3 class="text-[#181710] dark:text-neutral text-base font-bold leading-normal truncate">
                                <?= htmlspecialchars($sp['name']) ?>
                            </h3>
                        </a>
                        <p class="text-xl font-black text-[#1A1A1A] dark:text-white">
                            <?= number_format($sp['price'], 0, ',', '.') ?> đ
                        </p>
                    </div>
                    <button type="button"
                        onclick="addToCartAjax('<?= $sp['id'] ?>', '<?= htmlspecialchars($sp['name'], ENT_QUOTES) ?>', <?= $sp['price'] ?>, '<?= $sp['main_image'] ?? '' ?>')"
                        class="w-full flex cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-primary/10 text-primary text-sm font-bold hover:bg-primary hover:text-white transition-colors">
                        Thêm vào giỏ hàng
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>