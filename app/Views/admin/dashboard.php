<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main class="flex-1 p-8 overflow-y-auto">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <p class="text-[#181711] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em] min-w-72">Tổng quan bảng điều khiển</p>
            <div class="flex flex-wrap items-center gap-4">
                <div class="w-full sm:w-64">
                    <label class="flex flex-col min-w-40 h-12 w-full">
                        <!-- <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                            <div class="text-[#8c845f] dark:text-gray-400 flex border-none bg-white dark:bg-[#1a1a1a] items-center justify-center pl-4 rounded-l-lg border-r-0 border border-r-0 border-[#e6e4db] dark:border-[#3a3a3a]">
                                <span class="material-symbols-outlined">search</span>
                            </div>
                            <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] dark:text-white focus:outline-0 focus:ring-0 border bg-white dark:bg-[#1a1a1a] focus:border-primary h-full placeholder:text-[#8c845f] dark:placeholder:text-gray-500 px-4 rounded-l-none border-l-0 pl-2 text-base font-normal leading-normal border-[#e6e4db] dark:border-[#3a3a3a]" placeholder="Tìm kiếm..." value="" />
                        </div> -->
                    </label>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-[#1a1a1a] border border-[#e6e4db] dark:border-[#3a3a3a]">
                <p class="text-[#181711] dark:text-white text-base font-medium leading-normal">Tổng doanh thu</p>
                <p class="text-[#181711] dark:text-white tracking-light text-3xl font-bold leading-tight">
                    <?= number_format($stats['revenue'], 0, ',', '.') ?> 
                </p>
                <p class="text-[#078814] text-base font-medium leading-normal">Đã thanh toán</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-[#1a1a1a] border border-[#e6e4db] dark:border-[#3a3a3a]">
                <p class="text-[#181711] dark:text-white text-base font-medium leading-normal">Tổng số đơn</p>
                <p class="text-[#181711] dark:text-white tracking-light text-3xl font-bold leading-tight">
                    <?= $stats['total_orders'] ?>
                </p>
                <p class="text-[#078814] text-base font-medium leading-normal">Đơn hàng</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-[#1a1a1a] border border-[#e6e4db] dark:border-[#3a3a3a]">
                <p class="text-[#181711] dark:text-white text-base font-medium leading-normal">Thành viên</p>
                <p class="text-[#181711] dark:text-white tracking-light text-3xl font-bold leading-tight">
                    <?= $stats['total_users'] ?>
                </p>
                <p class="text-blue-500 text-base font-medium leading-normal">Tài khoản đăng ký</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-[#1a1a1a] border border-[#e6e4db] dark:border-[#3a3a3a]">
                <p class="text-[#181711] dark:text-white text-base font-medium leading-normal">Đơn thành công</p>
                <p class="text-[#181711] dark:text-white tracking-light text-3xl font-bold leading-tight">
                    <?= $stats['success_orders'] ?>
                </p>
                <p class="text-[#078814] text-base font-medium leading-normal">Completed</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 bg-white dark:bg-[#1a1a1a] p-6 rounded-xl border border-[#e6e4db] dark:border-[#3a3a3a]">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-[#181711] dark:text-white">Biểu đồ doanh thu (7 ngày qua)</h3>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="bg-white dark:bg-[#1a1a1a] p-6 rounded-xl border border-[#e6e4db] dark:border-[#3a3a3a]">
                <h3 class="text-lg font-bold text-[#181711] dark:text-white mb-4">Top Sản phẩm bán chạy</h3>
                <div class="space-y-4">
                    <?php if (!empty($topProducts)): ?>
                        <?php foreach($topProducts as $idx => $prod): ?>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center font-bold text-gray-500">
                                    #<?= $idx + 1 ?>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-[#181711] dark:text-white line-clamp-1"><?= htmlspecialchars($prod['name']) ?></p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Đã bán: <span class="font-bold text-primary"><?= $prod['total_sold'] ?></span></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-sm text-center py-4">Chưa có dữ liệu bán hàng.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="mt-8 bg-white dark:bg-[#1a1a1a] p-6 rounded-xl border border-[#e6e4db] dark:border-[#3a3a3a]">
            <h3 class="text-lg font-bold text-[#181711] dark:text-white mb-4">Đơn hàng mới nhất</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-[#e6e4db] dark:border-[#3a3a3a]">
                            <th class="p-3 text-sm font-semibold text-gray-500 dark:text-gray-400">Mã đơn</th>
                            <th class="p-3 text-sm font-semibold text-gray-500 dark:text-gray-400">Khách hàng</th>
                            <th class="p-3 text-sm font-semibold text-gray-500 dark:text-gray-400">Ngày đặt</th>
                            <th class="p-3 text-sm font-semibold text-gray-500 dark:text-gray-400">Trạng thái</th>
                            <th class="p-3 text-sm font-semibold text-gray-500 dark:text-gray-400 text-right">Tổng tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentOrders)): ?>
                            <?php foreach($recentOrders as $order):
                                // Xử lý màu trạng thái
                                $stt = strtoupper(trim($order['status']));
                                $bgClass = 'bg-gray-100 text-gray-800';
                                if($stt == 'COMPLETED') $bgClass = 'bg-green-100 text-green-800';
                                elseif($stt == 'PENDING') $bgClass = 'bg-yellow-100 text-yellow-800';
                                elseif($stt == 'CANCELLED') $bgClass = 'bg-red-100 text-red-800';
                                elseif($stt == 'SHIPPING') $bgClass = 'bg-blue-100 text-blue-800';
                            ?>
                            <tr class="border-b border-[#e6e4db] dark:border-[#3a3a3a] hover:bg-gray-50 dark:hover:bg-white/5 transition">
                                <td class="p-3 text-sm font-bold text-primary">#TN-<?= $order['id'] ?></td>
                                <td class="p-3 text-sm text-[#181711] dark:text-white font-medium"><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td class="p-3 text-sm text-gray-500"><?= date('d/m H:i', strtotime($order['create_at'])) ?></td>
                                <td class="p-3 text-sm">
                                    <span class="px-2 py-1 text-xs font-bold rounded-full <?= $bgClass ?>">
                                        <?= $order['status'] ?>
                                    </span>
                                </td>
                                <td class="p-3 text-sm text-[#181711] dark:text-white text-right font-bold">
                                    <?= number_format($order['total_money'], 0, ',', '.') ?> đ
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="p-4 text-center text-gray-500">Chưa có đơn hàng nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');

        // Dữ liệu thật từ PHP
        const chartLabels = <?php echo $chartLabelsJSON; ?>;
        const chartData = <?php echo $chartValuesJSON; ?>;

        let gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(234, 179, 8, 0.4)');
        gradient.addColorStop(1, 'rgba(234, 179, 8, 0.0)');

        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Doanh thu (Triệu VNĐ)',
                    data: chartData,
                    borderColor: '#eab308',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#eab308',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1a1a',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Triệu VNĐ';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af' }
                    },
                    y: {
                        border: { display: false },
                        grid: { color: '#e5e7eb', borderDash: [5, 5] },
                        ticks: {
                            color: '#9ca3af',
                            callback: function(value) { return value + 'M'; }
                        },
                        beginAtZero: true
                    }
                },
                interaction: { mode: 'nearest', axis: 'x', intersect: false }
            }
        });
    });
</script>