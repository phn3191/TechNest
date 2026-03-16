<main class="layout-container flex h-full grow flex-col">
<div class="flex flex-1 justify-center py-8 sm:py-12 md:py-16">
<div class="layout-content-container flex flex-col w-full max-w-4xl flex-1 px-4">
<!-- Page Header -->
<div class="flex flex-wrap justify-between items-center gap-4 mb-8">
<h1 class="text-stone-900 dark:text-white text-4xl font-black tracking-tighter">Sổ địa chỉ</h1>
<button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-primary text-stone-900 gap-2 text-base font-bold tracking-tight shadow-sm hover:brightness-95 transition-all">
<span class="material-symbols-outlined">add_location_alt</span>
<span class="truncate">Thêm địa chỉ mới</span>
</button>
</div>
<!-- Addresses List -->
<div class="flex flex-col gap-6">
<!-- Default Address Card -->
<div class="flex flex-col gap-4 rounded-xl border-2 border-primary bg-primary/5 dark:bg-primary/10 p-5 @container">
<div class="flex flex-col sm:flex-row sm:items-start gap-4">
<div class="flex-grow">
<div class="flex items-center gap-3 mb-2">
<p class="text-lg font-bold text-stone-900 dark:text-white">Nguyễn Văn An</p>
<span class="inline-flex items-center rounded-full bg-primary px-3 py-1 text-xs font-semibold text-stone-900">Mặc định</span>
</div>
<div class="space-y-1 text-sm text-stone-600 dark:text-stone-400">
<p><strong>Số điện thoại:</strong> 0987654321</p>
<p><strong>Địa chỉ:</strong> 123 Đường ABC, Phường 4, Quận 5, Thành phố Hồ Chí Minh</p>
</div>
</div>
<div class="flex items-center gap-2 flex-shrink-0 pt-1">
<button class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-stone-200/80 dark:bg-stone-800 text-stone-900 dark:text-stone-200 text-sm font-medium hover:bg-stone-300/80 dark:hover:bg-stone-700 transition-colors">
                                        Chỉnh sửa
                                    </button>
<button class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-transparent text-red-600 dark:text-red-500 text-sm font-medium hover:bg-red-500/10 transition-colors">
                                        Xoá
                                    </button>
</div>
</div>
</div>
<!-- Address Card -->
<div class="flex flex-col gap-4 rounded-xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-background-dark p-5 @container transition-shadow hover:shadow-lg">
<div class="flex flex-col sm:flex-row sm:items-start gap-4">
<div class="flex-grow">
<p class="text-lg font-bold text-stone-900 dark:text-white mb-2">Trần Thị Bích</p>
<div class="space-y-1 text-sm text-stone-600 dark:text-stone-400">
<p><strong>Số điện thoại:</strong> 0123456789</p>
<p><strong>Địa chỉ:</strong> 456 Đường XYZ, Phường 10, Quận 3, Thành phố Hồ Chí Minh</p>
</div>
</div>
<div class="flex items-center gap-2 flex-shrink-0 pt-1">
<button class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-stone-200/80 dark:bg-stone-800 text-stone-900 dark:text-stone-200 text-sm font-medium hover:bg-stone-300/80 dark:hover:bg-stone-700 transition-colors">
                                        Chỉnh sửa
                                    </button>
<button class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-transparent text-red-600 dark:text-red-500 text-sm font-medium hover:bg-red-500/10 transition-colors">
                                        Xoá
                                    </button>
</div>
</div>
<div class="border-t border-stone-200 dark:border-stone-700 pt-4">
<label class="flex items-center gap-2 cursor-pointer w-fit">
<input class="h-4 w-4 rounded border-stone-400 dark:border-stone-600 text-primary bg-stone-100 dark:bg-stone-900 focus:ring-primary/50" type="checkbox"/>
<span class="text-sm font-medium text-stone-700 dark:text-stone-300">Đặt làm địa chỉ mặc định</span>
</label>
</div>
</div>
<!-- Address Card -->
<div class="flex flex-col gap-4 rounded-xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-background-dark p-5 @container transition-shadow hover:shadow-lg">
<div class="flex flex-col sm:flex-row sm:items-start gap-4">
<div class="flex-grow">
<p class="text-lg font-bold text-stone-900 dark:text-white mb-2">Văn phòng công ty</p>
<div class="space-y-1 text-sm text-stone-600 dark:text-stone-400">
<p><strong>Số điện thoại:</strong> 02838123456</p>
<p><strong>Địa chỉ:</strong> 789 Tòa nhà TechTower, Đường LMN, Khu công nghệ cao, Quận 9, Thành phố Thủ Đức</p>
</div>
</div>
<div class="flex items-center gap-2 flex-shrink-0 pt-1">
<button class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-stone-200/80 dark:bg-stone-800 text-stone-900 dark:text-stone-200 text-sm font-medium hover:bg-stone-300/80 dark:hover:bg-stone-700 transition-colors">
                                        Chỉnh sửa
                                    </button>
<button class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-transparent text-red-600 dark:text-red-500 text-sm font-medium hover:bg-red-500/10 transition-colors">
                                        Xoá
                                    </button>
</div>
</div>
<div class="border-t border-stone-200 dark:border-stone-700 pt-4">
<label class="flex items-center gap-2 cursor-pointer w-fit">
<input class="h-4 w-4 rounded border-stone-400 dark:border-stone-600 text-primary bg-stone-100 dark:bg-stone-900 focus:ring-primary/50" type="checkbox"/>
<span class="text-sm font-medium text-stone-700 dark:text-stone-300">Đặt làm địa chỉ mặc định</span>
</label>
</div>
</div>
<!-- Empty State Example (commented out, for reference) -->
<!--
                        <div class="text-center py-16 px-6 border-2 border-dashed border-stone-300 dark:border-stone-700 rounded-xl">
                            <span class="material-symbols-outlined text-6xl text-stone-400 dark:text-stone-600 mx-auto">map</span>
                            <p class="mt-4 text-lg font-semibold text-stone-800 dark:text-stone-200">Bạn chưa có địa chỉ nào được lưu</p>
                            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Thêm địa chỉ mới để giao hàng nhanh hơn nhé!</p>
                        </div>
                        -->
</div>
</div>
</div>
</main>