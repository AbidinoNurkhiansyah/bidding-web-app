<form id="editProductForm" method="POST" action="{{ route('products.update', $product) }}" class="h-full" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="filter" value="{{ $filter }}">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Left Column -->
        <div class="space-y-4">
            <!-- Category -->
            <div>
                <x-input-label for="edit_category_id" :value="__('Category')" />
                <select id="edit_category_id" name="category_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>

            <!-- Item Name -->
            <div>
                <x-input-label for="edit_item_name" :value="__('Item Name')" />
                <x-text-input id="edit_item_name" class="block mt-1 w-full text-sm" type="text" name="item_name" :value="old('item_name', $product->name)" required />
                <x-input-error :messages="$errors->get('item_name')" class="mt-2" />
            </div>

            <!-- Doc Number -->
            <div>
                <x-input-label for="edit_doc_no" :value="__('No ID / Part No')" />
                <x-text-input id="edit_doc_no" class="block mt-1 w-full text-sm" type="text" name="no_id_part_no" :value="old('no_id_part_no', $product->NoIDPartNo)" />
                <x-input-error :messages="$errors->get('no_id_part_no')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="edit_quo_temp" :value="__('Quo Temp File (PDF)')" />
                <input type="file" id="edit_quo_temp" name="quo_temp" accept=".pdf"
                    class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-lg cursor-pointer">
                <x-input-error :messages="$errors->get('quo_temp')" class="mt-2" />
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-4">
            <!-- Quantity & OEM -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="edit_qty" :value="__('Qty')" />
                    <x-text-input id="edit_qty" class="block mt-1 w-full text-sm" type="number" name="qty" :value="old('qty', $product->qty)" required />
                    <x-input-error :messages="$errors->get('qty')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="edit_oem" :value="__('OEM')" />
                    <x-text-input id="edit_oem" class="block mt-1 w-full text-sm" type="text" name="oem" :value="old('oem', $product->oem)" />
                    <x-input-error :messages="$errors->get('oem')" class="mt-2" />
                </div>
            </div>

            <!-- Dates -->

            <div>
                <x-input-label for="edit_bid_end_datetime" :value="__('End Date')" />
                <x-text-input id="edit_bid_end_datetime" class="block mt-1 w-full text-sm" type="datetime-local" name="bid_end_datetime" :value="old('bid_end_datetime', $product->bid_end_datetime ? $product->bid_end_datetime->format('Y-m-d\TH:i') : '')" required />
                <x-input-error :messages="$errors->get('bid_end_datetime')" class="mt-2" />
            </div>

            <!-- Description (Full Width) -->
            <div class="mt-4">
                <x-input-label for="edit_item_description" :value="__('Description')" />
                <x-text-input type="text" id="edit_item_description" name="item_description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required value="{{ old('item_description', $product->description) }}" />
                <x-input-error :messages="$errors->get('item_description')" class="mt-2" />
            </div>

            <!-- Quotation No -->
            <div>
                <x-input-label for="edit_quotation_no" :value="__('Quotation No')" />
                <x-text-input id="edit_quotation_no" class="block mt-1 w-full text-sm" type="text" name="quotation_no" :value="old('quotation_no', $product->quotation_no)" />
                <x-input-error :messages="$errors->get('quotation_no')" class="mt-2" />
            </div>
        </div>
    </div>

    @if(Auth::user()->isAdmin())
    <!-- Admin-Only Fields -->
    <div class="mt-2">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column: File Upload -->
            <div class="space-y-2">
                <div>
                    @if($product->quo_temp)
                    <div class="mt-2 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-xs text-gray-600 mb-1">Current file:</p>
                        <a href="{{ asset('quotation/' . $product->quo_temp) }}" target="_blank"
                            class="text-sm text-blue-600 hover:text-blue-800 hover:underline font-medium flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            {{ $product->quo_temp }}
                        </a>
                    </div>
                    @endif
                </div>
                <!-- Prices -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="edit_start_bid_display" :value="__('Start Bid')" />
                        <x-text-input id="edit_start_bid_display" class="block mt-1 w-full text-sm" type="text" oninput="formatCurrencyDisplay(this, 'edit_start_bid')" value="{{ old('start_bid', $product->start_bid) ? number_format(old('start_bid', $product->start_bid), 0, ',', '.') : '' }}" required />
                        <input type="hidden" name="start_bid" id="edit_start_bid" value="{{ old('start_bid', $product->start_bid) }}">
                        <x-input-error :messages="$errors->get('start_bid')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="edit_regular_price_display" :value="__('Regular Bid')" />
                        <x-text-input id="edit_regular_price_display" class="block mt-1 w-full text-sm" type="text" oninput="formatCurrencyDisplay(this, 'edit_regular_price')" value="{{ old('regular_price', $product->regular_price) ? number_format(old('regular_price', $product->regular_price), 0, ',', '.') : '' }}" required />
                        <input type="hidden" name="regular_price" id="edit_regular_price" value="{{ old('regular_price', $product->regular_price) }}">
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
            </div>

            <!-- Right Column: Status, Quotation No, Winner -->
            <div class="grid grid-cols-2 gap-4">
                <!-- Winner ID -->
                <div>
                    <x-input-label for="edit_id_winner" :value="__('Winner ID')" />
                    <x-text-input id="edit_id_winner" class="block mt-1 w-full text-sm" type="text" name="id_winner" :value="old('id_winner', $product->id_winner)" />
                    <x-input-error :messages="$errors->get('id_winner')" class="mt-2" />
                </div>

                <!-- Status -->
                <div>
                    <x-input-label for="edit_status" :value="__('Status')" />
                    <select id="edit_status" name="status" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                        <option value="NEW" {{ old('status', $product->status) == 'NEW' ? 'selected' : '' }}>NEW</option>
                        <option value="OK" {{ old('status', $product->status) == 'OK' ? 'selected' : '' }}>OK</option>
                        <option value="CLOSED" {{ old('status', $product->status) == 'CLOSED' ? 'selected' : '' }}>CLOSED</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-100 gap-4">
        <button type="button" onclick="document.getElementById('editProductModal').classList.add('hidden')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-bold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
            Cancel
        </button>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg">
            {{ __('Update Product') }}
        </button>
    </div>
</form>