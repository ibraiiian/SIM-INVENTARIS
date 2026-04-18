<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Stock Transaction') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 border-b border-gray-200">
                    
                    @if (session('error'))
                        <div class="mb-6 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded-md shadow-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('stocks.store') }}" method="POST">
                        @csrf

                        <div class="space-y-6">
                            
                            <div>
                                <label for="item_id" class="block text-sm font-medium text-gray-700">Select Item <span class="text-red-500">*</span></label>
                                <select name="item_id" id="item_id" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="" disabled selected>-- Choose an item --</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }} (SKU: {{ $item->sku }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('item_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="type" class="block text-sm font-medium text-gray-700">Transaction Type <span class="text-red-500">*</span></label>
                                    <select name="type" id="type" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stock In (Receive)</option>
                                        <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stock Out (Dispense)</option>
                                    </select>
                                    @error('type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity <span class="text-red-500">*</span></label>
                                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" min="1" required 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                           placeholder="Amount...">
                                    @error('quantity')
                                        <p class="mt-1 text-sm text-red-600 font-bold bg-red-50 p-2 rounded relative top-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="note" class="block text-sm font-medium text-gray-700">Additional Notes / References</label>
                                <textarea name="note" id="note" rows="3"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                          placeholder="e.g. Supplier Invoice #123, requested by Dr. Smith...">{{ old('note') }}</textarea>
                                @error('note')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end gap-3 pt-5 border-t border-gray-200">
                            <a href="{{ route('stocks.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">Cancel</a>
                            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">Save Transaction</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
