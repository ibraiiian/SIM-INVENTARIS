<x-app-layout>
    <div class="space-y-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h2 class="font-headline text-3xl md:text-4xl font-extrabold text-primary tracking-tight">Inventory Overview</h2>
                <p class="font-body text-on-surface-variant mt-2 text-sm max-w-2xl">Real-time status of items, categories, and stock transactions across the facility.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('reports.stock') }}" class="px-4 py-2 rounded-lg bg-inverse-surface text-inverse-on-surface font-label text-sm font-medium flex items-center gap-2 hover:bg-opacity-90 transition-all">
                    <span class="material-symbols-outlined text-[18px]">download</span> Export Report
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-fixed/20 rounded-full blur-2xl group-hover:bg-primary-fixed/30 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-surface-container-low text-primary-container rounded-lg">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-3xl font-bold text-on-surface">{{ number_format($totalItems) }}</p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Total Items in Stock</p>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-tertiary-fixed/20 rounded-full blur-2xl group-hover:bg-tertiary-fixed/30 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-surface-container-low text-tertiary-container rounded-lg">
                        <span class="material-symbols-outlined">category</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-3xl font-bold text-on-surface">{{ number_format($totalCategories) }}</p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Active Categories</p>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-secondary-fixed/20 rounded-full blur-2xl group-hover:bg-secondary-fixed/30 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-surface-container-low text-secondary rounded-lg">
                        <span class="material-symbols-outlined">input</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-3xl font-bold text-on-surface">+{{ number_format($todayStockIn) }} <span class="text-lg text-on-surface-variant font-normal">units</span></p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Today's Stock In</p>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-container/10 rounded-full blur-2xl group-hover:bg-primary-container/20 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-primary text-on-primary rounded-lg shadow-sm">
                        <span class="material-symbols-outlined">account_balance_wallet</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-2xl lg:text-3xl font-bold text-primary truncate max-w-full" title="Rp {{ number_format($totalAssetValue, 0, ',', '.') }}">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Total Asset Value</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Chart.js Stock Movement -->
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-6 ambient-shadow flex flex-col h-[420px]">
                <div class="flex justify-between items-center mb-2">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-on-surface">Stock Movement Summary</h3>
                        <p class="font-label text-xs text-on-surface-variant mt-1">Pergerakan stok masuk & keluar 7 hari terakhir</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-label">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#004d40] inline-block"></span> Stok Masuk</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-[#ba1a1a] inline-block"></span> Stok Keluar</span>
                    </div>
                </div>
                <div class="flex-1 relative w-full mt-2">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>

            <!-- Low Stock Alert -->
            <div class="bg-surface-container-lowest rounded-xl ambient-shadow flex flex-col h-[420px] overflow-hidden">
                <div class="p-6 pb-4 border-b ghost-border bg-surface-container-lowest sticky top-0 z-10 flex justify-between items-center">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-error flex items-center gap-2"><span class="material-symbols-outlined">warning</span> Low Stock Alert</h3>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-error-container text-on-error-container">{{ $lowStocks->count() }}</span>
                </div>
                <div class="flex-1 overflow-y-auto p-0">
                    <ul class="divide-y divide-outline-variant/30">
                        @forelse($lowStocks as $item)
                            <li class="p-4 hover:bg-surface-bright transition-colors flex justify-between items-center">
                                <div>
                                    <p class="font-body font-bold text-sm text-on-surface">{{ $item->name }}</p>
                                    <p class="font-label text-xs text-on-surface-variant">SKU: {{ $item->sku }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-error-container text-on-error-container">
                                    Sisa: {{ $item->quantity }} {{ $item->unit }}
                                </span>
                            </li>
                        @empty
                            <div class="flex flex-col items-center justify-center p-8 text-center text-on-surface-variant mt-10">
                                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">check_circle</span>
                                <p class="text-sm font-medium">Semua stok aman.</p>
                            </div>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="bg-surface-container-lowest rounded-xl ambient-shadow overflow-hidden">
            <div class="p-6 pb-4 border-b ghost-border flex justify-between items-center">
                <h3 class="font-headline text-lg font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined">history</span> Aktivitas Terakhir
                </h3>
            </div>
            <div class="divide-y divide-outline-variant/30">
                @forelse($recentActivities as $activity)
                <div class="flex items-center gap-4 px-6 py-4 hover:bg-surface-bright transition-colors">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $activity->type === 'in' ? 'bg-secondary-fixed/30 text-secondary' : 'bg-error-container text-on-error-container' }}">
                        <span class="material-symbols-outlined text-xl">{{ $activity->type === 'in' ? 'arrow_downward' : 'arrow_upward' }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-body text-sm font-semibold text-on-surface truncate">{{ $activity->item->name ?? '-' }}</p>
                        <p class="font-label text-xs text-on-surface-variant truncate">{{ $activity->note ?? 'Tidak ada catatan' }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $activity->type === 'in' ? 'bg-secondary-fixed/30 text-secondary' : 'bg-error-container text-on-error-container' }}">
                            {{ $activity->type === 'in' ? '+' : '-' }}{{ $activity->quantity }}
                        </span>
                        <p class="font-label text-xs text-on-surface-variant mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center p-8 text-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50">history</span>
                    <p class="text-sm font-medium">Belum ada aktivitas.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('stockChart').getContext('2d');

    const labels = @json($chartLabels);
    const stockIn = @json($chartStockIn);
    const stockOut = @json($chartStockOut);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Stok Masuk',
                    data: stockIn,
                    backgroundColor: 'rgba(0, 77, 64, 0.7)',
                    borderColor: '#004d40',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    order: 2,
                },
                {
                    label: 'Stok Keluar',
                    data: stockOut,
                    backgroundColor: 'rgba(186, 26, 26, 0.6)',
                    borderColor: '#ba1a1a',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    order: 1,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: '#2e3132',
                    titleFont: { family: 'Inter', size: 12, weight: '600' },
                    bodyFont: { family: 'Inter', size: 11 },
                    padding: 12,
                    cornerRadius: 8,
                    boxPadding: 4,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' unit';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        color: '#707975',
                    },
                    border: { display: false },
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(191, 201, 196, 0.2)',
                        drawBorder: false,
                    },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        color: '#707975',
                        stepSize: 10,
                        callback: function(val) { return val + ' unit'; }
                    },
                    border: { display: false },
                }
            }
        }
    });
});
</script>
