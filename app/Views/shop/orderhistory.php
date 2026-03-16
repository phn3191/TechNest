<main class="flex-1 px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
                <div class="mx-auto max-w-5xl">
                    <!-- Page Heading -->
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8">
                        <p class="text-4xl font-black leading-tight tracking-tighter text-gray-900 dark:text-white">Đơn Hàng của tôi
                        </p>
                    </div>
                    <!-- Search and Filter Bar -->
                    <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <!-- SearchBar -->
                            <label class="flex flex-col min-w-40 h-12 w-full">
                                <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                                    <div
                                        class="text-gray-500 dark:text-gray-400 flex bg-white dark:bg-gray-900 items-center justify-center pl-4 rounded-l-lg border-y border-l border-gray-200 dark:border-gray-700">
                                        <span class="material-symbols-outlined">search</span>
                                    </div>
                                    <input
                                        class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-lg text-gray-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 h-full placeholder:text-gray-400 dark:placeholder:text-gray-500 px-4 text-base font-normal leading-normal"
                                        placeholder="Search by Order ID or product name" value="" />
                                </div>
                            </label>
                        </div>
                        <div class="flex items-center gap-4">
                            <!-- Filter Chips -->
                            <div class="flex gap-2 p-1 overflow-x-auto">
                                <button
                                    class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-primary pl-4 pr-4 text-gray-900 font-bold">
                                    <p class="text-sm">Tất cả</p>
                                </button>
                                <button
                                    class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 pl-4 pr-4 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <p class="text-sm font-medium">Đã giao</p>
                                </button>
                                <button
                                    class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 pl-4 pr-4 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <p class="text-sm font-medium">Chờ xử lý</p>
                                </button>
                                <button
                                    class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 pl-4 pr-4 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <p class="text-sm font-medium">Đã hủy</p>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Order Cards -->
                    <div class="space-y-6">
                        <!-- Order Card 1 -->
                        <div
                            class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm p-6 hover:shadow-lg transition-shadow duration-300">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex-1 min-w-[200px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Mã đơn hàng</p>
                                    <p class="font-bold text-lg text-gray-900 dark:text-white">#TN-123456</p>
                                </div>
                                <div class="flex-1 min-w-[150px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Ngày</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">23/10/2023</p>
                                </div>
                                <div class="flex-1 min-w-[100px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Tổng</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">$459.99</p>
                                </div>
                                <div class="flex-1 min-w-[150px] flex flex-col items-start sm:items-end gap-3">
                                    <span
                                        class="inline-flex items-center rounded-full bg-blue-100 dark:bg-blue-900/50 px-3 py-1 text-sm font-medium text-blue-800 dark:text-blue-200">Đã giao</span>
                                </div>
                                <div class="w-full sm:w-auto">
                                    <button
                                        class="flex w-full sm:w-auto items-center justify-center rounded-lg h-10 px-6 bg-primary text-gray-900 text-sm font-bold hover:opacity-90 transition-opacity">Xem chi tiết</button>
                                </div>
                            </div>
                        </div>
                        <!-- Order Card 2 -->
                        <div
                            class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm p-6 hover:shadow-lg transition-shadow duration-300">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex-1 min-w-[200px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Mã đơn hàng</p>
                                    <p class="font-bold text-lg text-gray-900 dark:text-white">#TN-123412</p>
                                </div>
                                <div class="flex-1 min-w-[150px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Ngày</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">22/10/2023</p>
                                </div>
                                <div class="flex-1 min-w-[100px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Tổng</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">$1,250.50</p>
                                </div>
                                <div class="flex-1 min-w-[150px] flex flex-col items-start sm:items-end gap-3">
                                    <span
                                        class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900/50 px-3 py-1 text-sm font-medium text-green-800 dark:text-green-200">Hoàn Thành</span>
                                </div>
                                <div class="w-full sm:w-auto">
                                    <button
                                        class="flex w-full sm:w-auto items-center justify-center rounded-lg h-10 px-6 bg-primary text-gray-900 text-sm font-bold hover:opacity-90 transition-opacity">Xem chi tiết
                                        </button>
                                </div>
                            </div>
                        </div>
                        <!-- Order Card 3 -->
                        <div
                            class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm p-6 hover:shadow-lg transition-shadow duration-300">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex-1 min-w-[200px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Mã đơn hàng</p>
                                    <p class="font-bold text-lg text-gray-900 dark:text-white">#TN-123398</p>
                                </div>
                                <div class="flex-1 min-w-[150px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Ngày</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">25/10/2023</p>
                                </div>
                                <div class="flex-1 min-w-[100px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Tổng</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">$89.00</p>
                                </div>
                                <div class="flex-1 min-w-[150px] flex flex-col items-start sm:items-end gap-3">
                                    <span
                                        class="inline-flex items-center rounded-full bg-orange-100 dark:bg-orange-900/50 px-3 py-1 text-sm font-medium text-orange-800 dark:text-orange-200">Chờ xử lý</span>
                                </div>
                                <div class="w-full sm:w-auto">
                                    <button
                                        class="flex w-full sm:w-auto items-center justify-center rounded-lg h-10 px-6 bg-primary text-gray-900 text-sm font-bold hover:opacity-90 transition-opacity">Xem chi tiết
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- Order Card 4 (Cancelled) -->
                        <div
                            class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm p-6 hover:shadow-lg transition-shadow duration-300">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex-1 min-w-[200px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Mã đơn hàng</p>
                                    <p class="font-bold text-lg text-gray-900 dark:text-white">#TN-123350</p>
                                </div>
                                <div class="flex-1 min-w-[150px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Ngày</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">23/09/2023</p>
                                </div>
                                <div class="flex-1 min-w-[100px]">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Tổng</p>
                                    <p class="font-medium text-gray-700 dark:text-gray-300">$215.75</p>
                                </div>
                                <div class="flex-1 min-w-[150px] flex flex-col items-start sm:items-end gap-3">
                                    <span
                                        class="inline-flex items-center rounded-full bg-red-100 dark:bg-red-900/50 px-3 py-1 text-sm font-medium text-red-800 dark:text-red-200">Đã hủy</span>
                                </div>
                                <div class="w-full sm:w-auto">
                                    <button
                                        class="flex w-full sm:w-auto items-center justify-center rounded-lg h-10 px-6 bg-primary text-gray-900 text-sm font-bold hover:opacity-90 transition-opacity">
                                        Xem chi tiết</button>
                                </div>
                            </div>
                        </div>
                        <!-- Empty State Example -->
                        <!--
                        <div class="text-center py-16 px-6 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800">
                            <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600">receipt_long</span>
                            <h3 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">No Orders Yet</h3>
                            <p class="mt-2 text-gray-500 dark:text-gray-400">You haven't placed any orders yet. Let's change that!</p>
                            <button class="mt-6 flex max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-6 bg-primary text-gray-900 gap-2 text-sm font-bold leading-normal tracking-[0.015em] min-w-0 mx-auto">Start Shopping</button>
                        </div>
                        -->
                    </div>
                </div>
            </main>