<x-modal name="upload-quotation" :show="$errors->isNotEmpty() && !old('_method')" centered focusable maxWidth="xl">
    @php
    $userId = Auth::id();
    $user = Auth::user();
    $isAdmin = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');
    @endphp
    <div class="p-5" x-data="{ 
        search: '',
        poNo: '',
        selectedProductIds: [],
        generatePO() {
            const date = new Date();
            const yearSuffix = date.getFullYear().toString().slice(-2);
            const random = Math.floor(1000 + Math.random() * 9000);
            this.poNo = `${yearSuffix}${random}`;
        }
    }">
        <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Upload New Quotation') }}
                </h2>
                <p class="text-xs text-gray-400 mt-1 uppercase tracking-wider font-semibold">Submit document and link winning items</p>
            </div>
            <button x-on:click="$dispatch('close')" class="p-2 bg-gray-50 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form action="{{ route('quotations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-4">
                <!-- Section: Inputs & Details -->
                <div class="space-y-4 min-w-0">
                    <!-- Text Inputs -->
                    <div class="grid grid-cols-1 {{ $isAdmin ? 'sm:grid-cols-2' : '' }} gap-3 p-4 bg-gray-50 rounded-2xl border border-gray-100 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-1 h-full bg-blue-600"></div>

                        <div class="{{ $isAdmin ? 'col-span-1' : 'col-span-full' }}">
                            <x-input-label for="quotation_no" :value="__('Quo No')" class="text-[9px] font-black uppercase tracking-widest text-blue-600 mb-1" />
                            <x-text-input id="quotation_no" name="quotation_no" type="text" class="block w-full bg-white border-gray-200 h-9 text-[11px] font-bold rounded-lg shadow-none focus:ring-4 focus:ring-blue-500/10" required :value="old('quotation_no')" placeholder="QUO/..." />
                        </div>

                        @if($isAdmin)
                        <div class="col-span-1">
                            <x-input-label for="upload_po_no" :value="__('PO No')" class="text-[9px] font-black uppercase tracking-widest text-blue-600 mb-1" />
                            <div class="flex gap-1.5">
                                <x-text-input id="upload_po_no" name="po_no" type="text" x-model="poNo" class="block w-full bg-white border-blue-200 h-9 text-[11px] font-bold rounded-lg shadow-none focus:ring-4 focus:ring-blue-500/10" />
                                <button type="button" @click="generatePO()" class="px-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[8px] font-black uppercase transition-all shadow-sm active:scale-95 shrink-0">RND</button>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if(!$isAdmin)
                    <!-- Searchable Product List Area (VENDORS ONLY) -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col h-fit">
                        <div class="p-3 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center gap-3">
                            <div class="flex-1 relative group">
                                <input type="text" x-model="search" placeholder="Search winning products..." class="w-full pl-9 pr-4 py-2 bg-white border-gray-200 rounded-xl text-xs font-bold focus:ring-4 focus:ring-blue-500/10 transition-all">
                                <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-300 group-focus-within:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="h-48 overflow-y-auto p-3 custom-scrollbar bg-gray-50/30">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @forelse($products as $product)
                                <div x-show="'{{ addslashes($product->name) }}'.toLowerCase().includes(search.toLowerCase()) || '{{ $product->id }}'.includes(search)" class="relative h-full">
                                    <label class="flex items-start p-2.5 cursor-pointer transition-all hover:bg-blue-50/30 hover:border-blue-200 group h-full max-w-full overflow-hidden">
                                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                            x-on:change="if($el.checked) { selectedProductIds.push({{ $product->id }}) } else { selectedProductIds = selectedProductIds.filter(id => id !== {{ $product->id }}) }"
                                            class="mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded-lg focus:ring-blue-500 cursor-pointer shrink-0">

                                        <div class="ml-3 flex flex-col flex-1 min-w-0 overflow-hidden">
                                            <div class="flex justify-between items-start gap-1">
                                                <span class="text-[10px] font-bold text-gray-800 leading-tight block truncate w-full" title="{{ $product->name }}">{{ $product->name }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 mt-1.5 text-[8px] font-black text-gray-400 uppercase tracking-tighter">
                                                <span class="bg-gray-100 px-1.5 py-0.5 rounded shrink-0">ID:{{ $product->id }}</span>
                                                <span class="bg-gray-100 px-1.5 py-0.5 rounded shrink-0">QTY:{{ $product->qty }}</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                @empty
                                <div class="col-span-2 py-10 text-center text-gray-400 italic text-[10px] font-bold uppercase tracking-widest">No available products found.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Section: File Management Area -->
                    <div class="grid grid-cols-1 {{ $isAdmin ? 'sm:grid-cols-2' : '' }} gap-4">
                        <!-- Quotation PDF -->
                        <div class="bg-blue-50/40 p-4 rounded-2xl border border-blue-100 relative overflow-hidden">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1 h-1 bg-blue-600 rounded-full"></div>
                                <h3 class="text-[9px] font-black uppercase tracking-widest text-blue-600">Quotation PDF</h3>
                            </div>
                            <input id="myfile" name="myfile" type="file" accept=".pdf" required class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:bg-blue-600 file:text-white border border-dashed border-blue-200 rounded-lg p-1 bg-white" />
                            <p class="mt-2 text-[8px] text-blue-600 font-bold italic text-center">Required: Upload official document</p>
                        </div>

                        @if($isAdmin)
                        <!-- PO PDF -->
                        <div class="bg-emerald-50/40 p-4 rounded-2xl border border-emerald-100 relative overflow-hidden">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1 h-1 bg-emerald-600 rounded-full"></div>
                                <h3 class="text-[9px] font-black uppercase tracking-widest text-emerald-600">PO PDF (Opt)</h3>
                            </div>
                            <input id="upload_po_file" name="po_file" type="file" accept=".pdf" class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:bg-emerald-600 file:text-white border border-dashed border-emerald-200 rounded-lg p-1 bg-white" />
                            <p class="mt-2 text-[8px] text-emerald-600 font-bold italic text-center">Optional: Support document</p>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="flex justify-end pt-4 mt-4 border-t border-gray-100 gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-6 py-2.5 text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-all">
                        Cancel
                    </button>
                    <x-primary-button class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200 uppercase tracking-widest text-[10px] font-black rounded-xl active:scale-95 transition-all">
                        {{ __('Save & Upload') }}
                    </x-primary-button>
                </div>
            </div>
        </form>
    </div>
</x-modal>