<form id="editProductForm" method="POST" action="{{ route('products.update', $product) }}" class="h-full">
    @csrf
    @method('PUT')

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
                <x-text-input id="edit_doc_no" class="block mt-1 w-full text-sm" type="text" name="no_id_part_no" :value="old('no_id_part_no', $product->NoIDPartNo)" required />
                <x-input-error :messages="$errors->get('no_id_part_no')" class="mt-2" />
            </div>

            <!-- Start Bid -->
            <div>
                <x-input-label for="edit_start_bid" :value="__('Current Bid (IDR)')" />
                <x-text-input id="edit_start_bid" class="block mt-1 w-full text-sm font-mono" type="number" name="start_bid" :value="old('start_bid', $product->start_bid)" required />
                <x-input-error :messages="$errors->get('start_bid')" class="mt-2" />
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
                <x-input-label for="edit_bid_start_datetime" :value="__('Start Date')" />
                <x-text-input id="edit_bid_start_datetime" class="block mt-1 w-full text-sm" type="datetime-local" name="bid_start_datetime" :value="old('bid_start_datetime', $product->date_created ? $product->date_created->format('Y-m-d\TH:i') : '')" required />
                <x-input-error :messages="$errors->get('bid_start_datetime')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="edit_bid_end_datetime" :value="__('End Date')" />
                <x-text-input id="edit_bid_end_datetime" class="block mt-1 w-full text-sm" type="datetime-local" name="bid_end_datetime" :value="old('bid_end_datetime', $product->bid_end_datetime ? $product->bid_end_datetime->format('Y-m-d\TH:i') : '')" required />
                <x-input-error :messages="$errors->get('bid_end_datetime')" class="mt-2" />
            </div>
        </div>
    </div>

    <!-- Description (Full Width) -->
    <div class="mt-4">
        <x-input-label for="edit_item_description" :value="__('Description')" />
        <textarea id="edit_item_description" name="item_description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" rows="3" required>{{ old('item_description', $product->description) }}</textarea>
        <x-input-error :messages="$errors->get('item_description')" class="mt-2" />
    </div>

    <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-100 gap-4">
        <button type="button" onclick="document.getElementById('editProductModal').classList.add('hidden')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-bold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
            Cancel
        </button>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg">
            {{ __('Update Product') }}
        </button>
    </div>
</form>