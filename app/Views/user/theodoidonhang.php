<main class="flex flex-1 justify-center py-10 sm:py-20 px-4">
<div class="layout-content-container flex flex-col w-full max-w-[768px] flex-1">
<!-- Page Heading -->
<div class="flex flex-wrap justify-center gap-3 p-4 text-center">
<h1 class="font-display text-4xl font-black leading-tight tracking-[-0.033em] text-text-light dark:text-text-dark">Theo dõi đơn hàng</h1>
</div>
<p class="text-center text-text-light/70 dark:text-text-dark/70 pb-8 px-4 font-body">Nhập mã đơn hàng của bạn để xem trạng thái và thông tin chi tiết.</p>
<!-- Card Container -->
<div class="flex flex-col gap-8 rounded-xl border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-6 sm:p-8">
<!-- Tracking Input Section -->
<div class="flex flex-col sm:flex-row items-end gap-4 w-full">
<label class="flex flex-col w-full flex-1">
<p class="font-display text-base font-medium leading-normal pb-2 text-text-light dark:text-text-dark">Mã đơn hàng</p>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark focus:outline-0 focus:ring-2 focus:ring-primary/50 focus:border-primary h-14 placeholder:text-text-light/50 dark:placeholder:text-text-dark/50 p-[15px] text-base font-normal leading-normal font-body" placeholder="Nhập mã đơn hàng..." value=""/>
</label>
<button class="flex w-full sm:w-auto min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-14 px-8 bg-primary text-text-light text-base font-bold leading-normal tracking-[0.015em] font-display hover:bg-yellow-500 transition-colors">
<span class="truncate">Tra cứu</span>
</button>
</div>
<!-- Horizontal Separator -->
<hr class="border-border-light dark:border-border-dark"/>
<!-- Order Status Section -->
<div>
<h2 class="font-display text-2xl font-bold leading-tight tracking-[-0.015em] px-0 pb-6 text-text-light dark:text-text-dark">Trạng thái đơn hàng #TN12345678</h2>
<div class="grid grid-cols-[auto_1fr] gap-x-4">
<!-- Timeline Step 1: Completed -->
<div class="flex flex-col items-center gap-1 pt-1">
<div class="flex items-center justify-center h-6 w-6 rounded-full bg-primary text-text-light">
<span class="material-symbols-outlined text-base">check</span>
</div>
<div class="w-px bg-primary grow"></div>
</div>
<div class="flex flex-1 flex-col pt-0 pb-10">
<p class="font-display text-base font-bold leading-normal text-text-light dark:text-text-dark">Đã tiếp nhận</p>
<p class="font-body text-sm text-text-light/70 dark:text-text-dark/70">10:30, 15/07/2024</p>
</div>
<!-- Timeline Step 2: Completed -->
<div class="flex flex-col items-center gap-1">
<div class="w-px bg-primary h-1"></div>
<div class="flex items-center justify-center h-6 w-6 rounded-full bg-primary text-text-light">
<span class="material-symbols-outlined text-base">inventory_2</span>
</div>
<div class="w-px bg-primary grow"></div>
</div>
<div class="flex flex-1 flex-col pt-0 pb-10">
<p class="font-display text-base font-bold leading-normal text-text-light dark:text-text-dark">Đang chuẩn bị hàng</p>
<p class="font-body text-sm text-text-light/70 dark:text-text-dark/70">14:05, 15/07/2024</p>
</div>
<!-- Timeline Step 3: Active -->
<div class="flex flex-col items-center gap-1">
<div class="w-px bg-primary h-1"></div>
<div class="relative flex items-center justify-center h-6 w-6 rounded-full bg-primary/20 ring-4 ring-primary/20">
<div class="h-3 w-3 rounded-full bg-primary"></div>
</div>
<div class="w-px bg-border-light dark:bg-border-dark grow"></div>
</div>
<div class="flex flex-1 flex-col pt-0 pb-10">
<p class="font-display text-base font-bold leading-normal text-primary">Đang giao hàng</p>
<p class="font-body text-sm text-text-light/70 dark:text-text-dark/70">Dự kiến giao hàng vào 17/07/2024</p>
</div>
<!-- Timeline Step 4: Pending -->
<div class="flex flex-col items-center gap-1 pb-1">
<div class="w-px bg-border-light dark:bg-border-dark h-1"></div>
<div class="flex items-center justify-center h-6 w-6 rounded-full border-2 border-border-light dark:border-border-dark text-text-light/50 dark:text-text-dark/50">
<span class="material-symbols-outlined text-base">package_2</span>
</div>
</div>
<div class="flex flex-1 flex-col pt-0">
<p class="font-display text-base font-medium leading-normal text-text-light/50 dark:text-text-dark/50">Đã giao thành công</p>
</div>
</div>
</div>
</div>
</div>
</main>