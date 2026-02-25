<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('products.update', $product) }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <!-- Prices (2 columns) -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="start_bid_display" :value="__('Start Bid')" />
                                    <x-text-input id="start_bid_display" class="block mt-1 w-full rounded-lg" type="text" oninput="formatCurrencyDisplay(this, 'start_bid')" value="{{ old('start_bid', $product->start_bid) ? number_format(old('start_bid', $product->start_bid), 0, ',', '.') : '' }}" required />
                                    <input type="hidden" name="start_bid" id="start_bid" value="{{ old('start_bid', $product->start_bid) }}">
                                    <x-input-error :messages="$errors->get('start_bid')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="regular_price_display" :value="__('Regular Bid')" />
                                    <x-text-input id="regular_price_display" class="block mt-1 w-full rounded-lg" type="text" oninput="formatCurrencyDisplay(this, 'regular_price')" value="{{ old('regular_price', $product->regular_price) ? number_format(old('regular_price', $product->regular_price), 0, ',', '.') : '' }}" required />
                                    <input type="hidden" name="regular_price" id="regular_price" value="{{ old('regular_price', $product->regular_price) }}">
                                    <x-input-error :messages="$errors->get('regular_price')" class="mt-2" />
                                </div>
                            </div>

                            <script>
                                if (typeof window.formatCurrencyDisplay !== 'function') {
                                    window.formatCurrencyDisplay = function(input, hiddenId) {
                                        let value = input.value.replace(/[^0-9]/g, '');
                                        document.getElementById(hiddenId).value = value;
                                        input.value = value ? parseInt(value, 10).toLocaleString('id-ID') : '';
                                    };
                                }
                            </script>
                            <!-- Category -->
                            <div>
                                <x-input-label for="category_id" :value="__('Category')" />
                                <select id="category_id" name="category_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                            </div>

                            <!-- Item Name -->
                            <div>
                                <x-input-label for="item_name" :value="__('Item Name / Product Name')" />
                                <x-text-input id="item_name" class="block mt-1 w-full rounded-lg" type="text" name="item_name" :value="old('item_name', $product->name)" required autofocus />
                                <x-input-error :messages="$errors->get('item_name')" class="mt-2" />
                            </div>

                            <!-- Document Number -->
                            <div>
                                <x-input-label for="doc_no" :value="__('No ID / Part No')" />
                                <x-text-input id="doc_no" class="block mt-1 w-full rounded-lg font-mono text-gray-600" type="text" name="no_id_part_no" :value="old('no_id_part_no', $product->NoIDPartNo)" />
                                <x-input-error :messages="$errors->get('no_id_part_no')" class="mt-2" />
                            </div>

                            <!-- Qty & OEM (2 columns) -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="qty" :value="__('Quantity (QTY)')" />
                                    <x-text-input id="qty" class="block mt-1 w-full rounded-lg" type="number" name="qty" :value="old('qty', $product->qty)" required />
                                    <x-input-error :messages="$errors->get('qty')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="oem" :value="__('OEM / Manufacturer')" />
                                    <x-text-input id="oem" class="block mt-1 w-full rounded-lg" type="text" name="oem" :value="old('oem', $product->oem)" />
                                    <x-input-error :messages="$errors->get('oem')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Start & End Date (2 columns) -->
                            <div class="grid grid-cols-2 gap-4">
                                <!-- Start Date -->
                                <div>
                                    <x-input-label for="bid_start_datetime" :value="__('Start Date')" />
                                    <x-text-input id="bid_start_datetime" class="block mt-1 w-full rounded-lg text-sm sm:text-base" type="datetime-local" name="bid_start_datetime" :value="old('bid_start_datetime', $product->date_created ? $product->date_created->format('Y-m-d\TH:i') : '')" required />
                                    <x-input-error :messages="$errors->get('bid_start_datetime')" class="mt-2" />
                                </div>

                                <!-- End Date -->
                                <div>
                                    <x-input-label for="bid_end_datetime" :value="__('End Date')" />
                                    <x-text-input id="bid_end_datetime" class="block mt-1 w-full rounded-lg text-sm sm:text-base" type="datetime-local" name="bid_end_datetime" :value="old('bid_end_datetime', $product->bid_end_datetime ? $product->bid_end_datetime->format('Y-m-d\TH:i') : '')" required />
                                    <x-input-error :messages="$errors->get('bid_end_datetime')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <x-input-label for="item_description" :value="__('Description')" />
                                <textarea id="item_description" name="item_description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" rows="3" required>{{ old('item_description', $product->description) }}</textarea>
                                <x-input-error :messages="$errors->get('item_description')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition duration-150 mr-4">
                                    Cancel
                                </a>
                                <button type="submit" class="inline-flex items-center px-6 py-2 bg-gray-900 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-black shadow-lg transition duration-150">
                                    {{ __('Update Product') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>