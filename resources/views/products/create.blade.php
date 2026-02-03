<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('products.store') }}">
                        @csrf

                        <!-- Category -->
                        <div class="mb-4">
                            <x-input-label for="category_id" :value="__('Category')" />
                            <select id="category_id" name="category_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>

                        <!-- Item Name -->
                        <div class="mb-4">
                            <x-input-label for="item_name" :value="__('Item Name / Product Name')" />
                            <x-text-input id="item_name" class="block mt-1 w-full" type="text" name="item_name" :value="old('item_name')" required autofocus />
                            <x-input-error :messages="$errors->get('item_name')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <x-input-label for="item_description" :value="__('Description')" />
                            <textarea id="item_description" name="item_description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3" required>{{ old('item_description') }}</textarea>
                            <x-input-error :messages="$errors->get('item_description')" class="mt-2" />
                        </div>

                        <!-- Doc Number -->
                        <div class="mb-4">
                            <x-input-label for="doc_no" :value="__('No ID / Part No')" />
                            <x-text-input id="doc_no" class="block mt-1 w-full" type="text" name="no_id_part_no" :value="old('no_id_part_no')" required />
                            <x-input-error :messages="$errors->get('no_id_part_no')" class="mt-2" />
                        </div>

                        <!-- Qty -->
                        <div class="mb-4">
                            <x-input-label for="qty" :value="__('Quantity (QTY)')" />
                            <x-text-input id="qty" class="block mt-1 w-full" type="number" name="qty" :value="old('qty')" required />
                            <x-input-error :messages="$errors->get('qty')" class="mt-2" />
                        </div>

                        <!-- OEM -->
                        <div class="mb-4">
                            <x-input-label for="oem" :value="__('OEM / Manufacturer')" />
                            <x-text-input id="oem" class="block mt-1 w-full" type="text" name="oem" :value="old('oem')" />
                            <x-input-error :messages="$errors->get('oem')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Start Date -->
                            <div class="mb-4">
                                <x-input-label for="bid_start_datetime" :value="__('Start Date')" />
                                <x-text-input id="bid_start_datetime" class="block mt-1 w-full" type="datetime-local" name="bid_start_datetime" :value="old('bid_start_datetime')" required />
                                <x-input-error :messages="$errors->get('bid_start_datetime')" class="mt-2" />
                            </div>

                            <!-- End Date -->
                            <div class="mb-4">
                                <x-input-label for="bid_end_datetime" :value="__('End Date')" />
                                <x-text-input id="bid_end_datetime" class="block mt-1 w-full" type="datetime-local" name="bid_end_datetime" :value="old('bid_end_datetime')" required />
                                <x-input-error :messages="$errors->get('bid_end_datetime')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Start Bid -->
                        <div class="mb-4">
                            <x-input-label for="start_bid" :value="__('Start Bid / Opening Price (IDR)')" />
                            <x-text-input id="start_bid" class="block mt-1 w-full" type="number" name="start_bid" :value="old('start_bid')" required />
                            <x-input-error :messages="$errors->get('start_bid')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150 mr-2">
                                Cancel
                            </a>
                            <x-primary-button class="ml-4">
                                {{ __('Create Product') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>