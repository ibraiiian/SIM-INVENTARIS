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
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-6 ambient-shadow flex flex-col h-[420px]">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-on-surface">Stock Movement Summary</h3>
                        <p class="font-label text-xs text-on-surface-variant mt-1">Mocked chart layout maintained</p>
                    </div>
                </div>
                <div class="flex-1 relative w-full mt-4 flex items-end pb-8">
                    <!-- Kept original CSS chart intact as requested by design -->
                    <div class="absolute left-10 right-0 top-4 bottom-8 overflow-hidden rounded-bl-sm rounded-br-sm">
                        <svg class="absolute inset-0 h-full w-full" preserveaspectratio="none" viewbox="0 0 100 100">
                            <defs>
                                <lineargradient id="primaryGrad" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0%" stop-color="rgba(0, 77, 64, 0.2)"></stop>
                                    <stop offset="100%" stop-color="rgba(0, 77, 64, 0)"></stop>
                                </lineargradient>
                            </defs>
                            <path d="M0,60 Q15,40 30,55 T50,30 T70,45 T85,20 T100,25 L100,100 L0,100 Z" fill="url(#primaryGrad)"></path>
                            <path d="M0,60 Q15,40 30,55 T50,30 T70,45 T85,20 T100,25" fill="none" stroke="#004d40" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl ambient-shadow flex flex-col h-[420px] overflow-hidden">
                <div class="p-6 pb-4 border-b ghost-border bg-surface-container-lowest sticky top-0 z-10 flex justify-between items-center">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-error flex items-center gap-2"><span class="material-symbols-outlined">warning</span> Low Stock Alert</h3>
                    </div>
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
    </div>
</x-app-layout>
