<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight no-print">
            {{ __('Stock Report') }}
        </h2>
    </x-slot>

    <style>
        @media print {
            nav, header, .no-print { display: none !important; }
            main { padding: 0 !important; margin: 0 !important; background: white !important; }
            .print-container { max-width: 100% !important; margin: 0 !important; padding: 0 !important; box-shadow: none !important; border: none !important; }
            body { background: white !important; }
            .page-break-inside-avoid { page-break-inside: avoid; }
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 print-container">
            
            <!-- Filter Section (No Print) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 no-print border border-gray-200">
                <div class="p-6 text-gray-900 border-b border-gray-100">
                    <form action="{{ route('reports.stock') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
                        <div class="w-full sm:w-1/3">
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Filter by Category</label>
                            <select name="category_id" id="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">Apply Filter</button>
                            <button type="button" onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-900 transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                </svg>
                                Print Report
                            </button>
                            @if(request('category_id'))
                                <a href="{{ route('reports.stock') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition">Clear</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Report Document Area -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print-container border border-gray-200">
                <div class="p-8 text-gray-900">
                    
                    <!-- Report Header -->
                    <div class="text-center mb-8 border-b pb-6">
                        <h1 class="text-2xl font-bold text-gray-900 uppercase tracking-wider">Inventory Stock Report</h1>
                        <p class="text-sm text-gray-500 mt-1">Generated on: {{ now()->format('d M Y, H:i') }}</p>
                        @if(request('category_id'))
                            <p class="text-sm text-gray-700 mt-1 font-medium bg-gray-100 inline-block px-3 py-1 rounded mt-2">
                                Filtered by Category: {{ $categories->find(request('category_id'))->name ?? 'Unknown' }}
                            </p>
                        @endif
                    </div>

                    <!-- Report Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-300 border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-r">No.</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-r">Item Information</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-r">Category</th>
                                    <th scope="col" class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-r">Price / Unit</th>
                                    <th scope="col" class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-r">Qty</th>
                                    <th scope="col" class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase tracking-wider border-b">Asset Value</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($items as $index => $item)
                                    <tr class="hover:bg-gray-50 page-break-inside-avoid">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600 border-r text-center">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3 text-sm border-r">
                                            <div class="font-bold text-gray-900">{{ $item->name }}</div>
                                            <div class="text-xs text-gray-500">Ref: {{ $item->sku }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 border-r">{{ $item->category->name ?? '-' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 text-right border-r">Rp {{ number_format($item->price, 0, ',', '.') }} <span class="text-xs text-gray-500">/ {{ $item->unit }}</span></td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-center border-r">
                                            <span class="font-bold {{ $item->quantity <= 0 ? 'text-red-600' : 'text-gray-900' }}">{{ number_format($item->quantity) }}</span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 font-medium text-right">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No inventory data available for this criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-100 border-t-2 border-gray-400">
                                <tr>
                                    <td colspan="5" class="px-4 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right uppercase border-r">Total Estimated Asset Value:</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-extrabold text-indigo-700 text-right">
                                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-8 text-right text-xs text-gray-400 no-print">
                        End of System-Generated Report
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
