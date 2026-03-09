<x-modal name="edit-quotation" :show="$errors->hasAny(['quotation_no', 'product_ids', 'myfile', 'po_no', 'status', 'po_file']) && old('_method') == 'PATCH'" centered focusable maxWidth="4xl">
    @php
    $userId = Auth::id();
    $user = Auth::user();
    $isAdmin = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');
    @endphp
    <div class="p-5" x-data="{ 
        quotationId: '{{ old('Id', '') }}', 
        quotationNo: '{{ old('quotation_no', '') }}', 
        currentFile: '{{ old('current_file', '') }}',
        selectedProductIds: {{ json_encode(old('product_ids', [])) }},
        status: '{{ old('status', 'NEW') }}',
        poNo: '{{ old('po_no', '') }}',
        prNo: '{{ old('PR_No', '') }}',
        search: '',
    }" x-on:set-edit-data.window="
        quotationId = $event.detail.id; 
        quotationNo = $event.detail.no; 
        currentFile = $event.detail.file;
        selectedProductIds = $event.detail.productIds;
        status = $event.detail.status;
        poNo = $event.detail.po_no;
        prNo = $event.detail.pr_no || '';
        search = '';
    ">
        <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Edit Quotation Details') }}
                </h2>
                <p class="text-xs text-gray-400 mt-1 uppercase tracking-wider font-semibold">Configure document and linked items</p>
            </div>
            <button x-on:click="$dispatch('close')" class="p-2 bg-gray-50 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form :action="'{{ route('quotations.index') }}/' + quotationId" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <input type="hidden" name="Id" :value="quotationId">
            <input type="hidden" name="current_file" :value="currentFile">

            <div class="space-y-4">
                <!-- Section: Inputs & Details -->
                <div class="space-y-4 min-w-0">
                    <!-- Text Inputs -->
                    <div class="grid grid-cols-1 {{ $isAdmin ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-3 p-4 bg-gray-50 rounded-2xl border border-gray-100 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-1 h-full bg-blue-600"></div>

                        <!-- Quo No -->
                        <div class="col-span-1">
                            <x-input-label for="edit_quotation_no" :value="__('Quo No')" class="text-[9px] font-black uppercase tracking-widest text-blue-600 mb-1" />
                            <x-text-input id="edit_quotation_no" name="quotation_no" type="text" class="block w-full bg-white border-gray-200 h-9 text-[11px] font-bold rounded-lg shadow-none" x-model="quotationNo" required />
                        </div>

                        <!-- Quotation PDF Upload -->
                        <div class="col-span-1">
                            <x-input-label for="edit_myfile" :value="__('Quotation PDF')" class="text-[9px] font-black uppercase tracking-widest text-blue-600 mb-1" />
                            <input id="edit_myfile" name="myfile" type="file" accept=".pdf" class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:bg-blue-600 file:text-white border border-gray-200 rounded-lg h-9 bg-white" />
                        </div>

                        @if($isAdmin)
                        <!-- Status (Admin Only) -->
                        <div class="col-span-1">
                            <x-input-label for="edit_status" :value="__('Status')" class="text-[9px] font-black uppercase tracking-widest text-blue-600 mb-1" />
                            <select id="edit_status" name="status" x-model="status" class="block w-full bg-white border-gray-200 rounded-lg h-9 text-[11px] font-bold shadow-none">
                                <option value="NEW">NEW</option>
                                <option value="PR">PR</option>
                                <option value="PO">PO</option>
                                <option value="CLOSED">CLOSED</option>
                            </select>
                        </div>
                        @endif
                    </div>

                    <!-- Current File Info -->
                    <div class="flex items-center gap-2 text-[10px] text-blue-700 font-bold px-4 py-2 bg-blue-50/40 rounded-xl border border-blue-100">
                        <svg class="h-4 w-4 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-blue-400 uppercase tracking-tighter shrink-0">Current File:</span>
                        <span class="truncate" x-text="currentFile"></span>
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
                            <span class="text-[10px] bg-blue-600 text-white px-2.5 py-1 rounded-lg font-black shrink-0 shadow-lg shadow-blue-100" x-text="selectedProductIds.length + ' Selected'"></span>
                        </div>

                        <div class="h-48 overflow-y-auto p-3 custom-scrollbar bg-gray-50/30">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @php
                                $allPossibleProducts = \App\Models\Product::whereIn('status', ['OK', 'NEW']);
                                if(!$isAdmin) $allPossibleProducts->where('id_winner', Auth::id());
                                $allPossibleProducts = $allPossibleProducts->with('winner')->get();
                                @endphp

                                @foreach($allPossibleProducts as $product)
                                <div x-show="(selectedProductIds.includes({{ $product->id }}) || String(@js($product->quotation_no)) == '') && 
                                              (String(@js($product->name)).toLowerCase().includes(search.toLowerCase()) || 
                                               String(@js($product->id)).includes(search))"
                                    class="relative h-full">
                                    <label class="flex items-start p-2.5 cursor-pointer transition-all hover:bg-blue-50/30 hover:border-blue-200 group h-full max-w-full overflow-hidden">
                                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                            :checked="selectedProductIds.includes({{ $product->id }})"
                                            x-on:change="if($el.checked) { if(!selectedProductIds.includes({{ $product->id }})) selectedProductIds.push({{ $product->id }}) } else { selectedProductIds = selectedProductIds.filter(id => id !== {{ $product->id }}) }"
                                            class="mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded-lg focus:ring-blue-500 cursor-pointer shrink-0">

                                        <div class="ml-3 flex flex-col flex-1 min-w-0 overflow-hidden">
                                            <div class="flex justify-between items-start gap-1">
                                                <span class="text-[10px] font-bold text-gray-800 leading-tight block truncate w-[80%]" title="{{ $product->name }}">{{ $product->name }}</span>
                                                <span class="text-[8px] font-black text-blue-600 uppercase italic shrink-0" x-show="selectedProductIds.includes({{ $product->id }})">✓</span>
                                            </div>
                                            <div class="flex items-center gap-2 mt-1.5 text-[8px] font-black text-gray-400 uppercase tracking-tighter">
                                                <span class="bg-gray-100 px-1.5 py-0.5 rounded shrink-0">ID:{{ $product->id }}</span>
                                                <span class="bg-gray-100 px-1.5 py-0.5 rounded shrink-0">QTY:{{ $product->qty }}</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($isAdmin)
                    <!-- Admin-only: PO & PR Section -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-emerald-50/40 rounded-2xl border border-emerald-100 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-1 h-full bg-emerald-600"></div>

                        <!-- PR No -->
                        <div class="col-span-1">
                            <x-input-label for="edit_pr_no" :value="__('PR No')" class="text-[9px] font-black uppercase tracking-widest text-emerald-600 mb-1" />
                            <x-text-input id="edit_pr_no" name="PR_No" type="text" class="block w-full bg-white border-emerald-200 h-9 text-[11px] font-bold rounded-lg shadow-none focus:ring-4 focus:ring-emerald-500/10" x-model="prNo" />
                        </div>

                        <!-- PO No -->
                        <div class="col-span-1">
                            <x-input-label for="edit_po_no" :value="__('PO No')" class="text-[9px] font-black uppercase tracking-widest text-emerald-600 mb-1" />
                            <div class="flex gap-1.5">
                                <x-text-input id="edit_po_no" name="po_no" type="text" class="block w-full bg-white border-emerald-200 h-9 text-[11px] font-bold rounded-lg shadow-none focus:ring-4 focus:ring-emerald-500/10" x-model="poNo" />
                            </div>
                        </div>

                        <!-- PO PDF -->
                        <div class="col-span-1">
                            <x-input-label for="po_file" :value="__('PO PDF (Optional)')" class="text-[9px] font-black uppercase tracking-widest text-emerald-600 mb-1" />
                            <input id="po_file" name="po_file" type="file" accept=".pdf" class="block w-full text-[10px] text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:bg-emerald-600 file:text-white border border-emerald-200 rounded-lg h-9 bg-white" />
                        </div>
                    </div>
                    @endif
                </div>

                <div class="flex justify-end pt-4 mt-4 border-t border-gray-100 gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-6 py-2.5 text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-all">
                        Cancel
                    </button>
                    <x-primary-button class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200 uppercase tracking-widest text-[10px] font-black rounded-xl active:scale-95 transition-all">
                        {{ __('Save Changes') }}
                    </x-primary-button>
                </div>
            </div>
        </form>
    </div>

</x-modal>