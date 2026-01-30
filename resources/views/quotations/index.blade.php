<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
                {{ __('Quotation List') }}
            </h2>

            <div class="flex items-center gap-4">
                <div class="flex bg-white border border-gray-200 rounded-xl p-1 shadow-sm">
                    <a href="{{ route('quotations.index', ['filter' => 'open']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition-all duration-200 {{ $viewType === 'open' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                        Open
                    </a>
                    <a href="{{ route('quotations.index', ['filter' => 'closed']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition-all duration-200 {{ $viewType === 'closed' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                        Closed
                    </a>
                    <a href="{{ route('quotations.index', ['filter' => 'all']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider transition-all duration-200 {{ $viewType === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                        All
                    </a>
                </div>

                <button id="exportExcelBtn" style="background-color: #10b981;" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl font-bold text-xs text-white tracking-widest hover:opacity-90 active:scale-95 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition all duration-150 shadow-md shadow-green-100">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export
                </button>

                @if($pendingCount > 0)
                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'upload-quotation')" class="inline-flex items-center px-3 py-1.5 bg-blue-600 border border-transparent rounded-lg font-bold text-[10px] text-white tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md shadow-blue-200">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Upload Quotation ({{ $pendingCount }} left)
                </button>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-4">
            <!-- Messages -->
            @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg shadow-sm flex items-center gap-3">
                <svg class="h-5 w-5 text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            @endif

            @if(session('warning'))
            <div class="mb-4 bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-lg shadow-sm flex items-center gap-3">
                <svg class="h-5 w-5 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 102 0V6zm-1 8a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('warning') }}</span>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-200">
                <div class="p-0">
                    <div class="overflow-x-auto p-4">
                        <table id="quotationsTable" class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
                                    <th class="px-6 py-4 font-bold text-center w-32">Date</th>
                                    <th class="px-6 py-4 font-bold text-center">Kode</th>
                                    <th class="px-6 py-4 font-bold text-center">Quotation No</th>
                                    <th class="px-6 py-4 font-bold text-center">Status</th>
                                    <th class="px-6 py-4 font-bold text-center">PO No</th>
                                    <th class="px-6 py-4 font-bold text-center w-24">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($quotations as $quo)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-center font-medium text-gray-400">
                                        {{ $quo->date_created->format('d-M-y') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-[11px] font-bold">
                                            {{ $quo->user->kode ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex flex-col">
                                            <a href="{{ asset('quotation/' . $quo->u_files) }}" target="_blank" class="font-bold text-blue-600 hover:text-blue-800 hover:underline">
                                                {{ $quo->quotation_no }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php
                                        $color = match(strtoupper($quo->status)) {
                                        'NEW' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        'CLOSED' => 'bg-gray-100 text-gray-600 border-gray-200',
                                        'PR' => 'bg-purple-50 text-purple-600 border-purple-100',
                                        default => 'bg-amber-50 text-amber-600 border-amber-100',
                                        };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $color }}">
                                            {{ $quo->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($quo->poFiles)
                                        <a href="{{ asset('po/' . $quo->poFiles) }}" target="_blank" class="inline-flex items-center text-emerald-600 font-bold hover:underline">
                                            <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            {{ $quo->po_no ?? 'Download PO' }}
                                        </a>
                                        @else
                                        <span class="text-gray-400 font-medium italic">{{ $quo->po_no ?? '---' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if(strtoupper($quo->status) === 'NEW')
                                        <div class="flex justify-center gap-2">
                                            <button
                                                x-data=""
                                                x-on:click.prevent="$dispatch('open-modal', 'edit-quotation'); $dispatch('set-edit-data', { 
                                                    id: {{ $quo->Id }}, 
                                                    no: '{{ $quo->quotation_no }}', 
                                                    file: '{{ $quo->u_files }}',
                                                    productIds: {{ json_encode($quo->products->pluck('id')) }}
                                                })"
                                                class="p-1 text-blue-400 hover:text-blue-600 transition-colors"
                                                title="Edit">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        </div>
                                        @else
                                        <span class="text-gray-300">
                                            <svg class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                        </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <x-modal name="upload-quotation" :show="$errors->isNotEmpty()" centered focusable>
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900 leading-tight">
                    {{ __('Upload New Quotation') }}
                </h2>
                <button x-on:click="$dispatch('close')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('quotations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 gap-6 mb-6">
                    <div>
                        <x-input-label for="quotation_no" :value="__('Quotation Number')" class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2" />
                        <x-text-input id="quotation_no" name="quotation_no" type="text" class="block w-full bg-gray-50 border-gray-200 focus:bg-white transition-all shadow-none h-12" :value="old('quotation_no')" required placeholder="e.g. QUO/2024/001" />
                        <x-input-error :messages="$errors->get('quotation_no')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="myfile" :value="__('Select PDF File')" class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2" />
                        <div class="relative">
                            <input id="myfile" name="myfile" type="file" accept=".pdf" class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-lg file:border-0
                                file:text-xs file:font-bold file:uppercase
                                file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100 transition-all border border-gray-200 rounded-lg p-1.5 bg-gray-50" required />
                        </div>
                        <x-input-error :messages="$errors->get('myfile')" class="mt-2" />
                        <p class="mt-2 text-[10px] text-gray-400 font-medium italic">*Please make sure your quotation file already has approval.</p>
                    </div>
                </div>

                <!-- Product Selection -->
                <div class="mb-6">
                    <label class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-4 block">Select Included Products ({{ $products->count() }})</label>
                    <div class="max-h-60 overflow-y-auto bg-gray-50 border border-gray-100 rounded-xl divide-y divide-gray-100 shadow-inner">
                        @forelse($products as $product)
                        <label class="flex items-center p-4 hover:bg-white transition-colors cursor-pointer group">
                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 transition-all cursor-pointer">
                            <div class="ml-4 flex flex-col">
                                <span class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition-colors leading-tight">{{ $product->name }}</span>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[10px] px-1.5 py-0.5 bg-gray-200 text-gray-600 rounded font-bold uppercase tracking-tighter">ID: {{ $product->id }}</span>
                                    <span class="text-[10px] text-gray-400 font-medium leading-none">QTY: {{ $product->qty }} {{ $product->oem }}</span>
                                </div>
                            </div>
                        </label>
                        @empty
                        <div class="p-8 text-center text-gray-500 italic">No won products available for quotation.</div>
                        @endforelse
                    </div>
                    <x-input-error :messages="$errors->get('product_ids')" class="mt-2" />
                </div>

                <div class="flex justify-end pt-6 border-t border-gray-100 gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-widest hover:bg-gray-100 rounded-lg transition-colors">
                        Cancel
                    </button>
                    <x-primary-button class="px-8 py-3 bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200 uppercase tracking-widest text-[11px]">
                        {{ __('Save & Upload') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>

    <!-- Edit Modal -->
    <x-modal name="edit-quotation" :show="$errors->hasAny(['quotation_no', 'product_ids', 'myfile']) && old('_method') == 'PATCH'" centered focusable>
        <div class="p-6" x-data="{ 
            quotationId: '{{ old('Id', '') }}', 
            quotationNo: '{{ old('quotation_no', '') }}', 
            currentFile: '{{ old('current_file', '') }}',
            selectedProductIds: {{ json_encode(old('product_ids', [])) }}
        }" x-on:set-edit-data.window="
            quotationId = $event.detail.id; 
            quotationNo = $event.detail.no; 
            currentFile = $event.detail.file;
            selectedProductIds = $event.detail.productIds;
        ">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900 leading-tight">
                    {{ __('Edit Quotation') }}
                </h2>
                <button x-on:click="$dispatch('close')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="'{{ route('quotations.index') }}/' + quotationId" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <input type="hidden" name="Id" :value="quotationId">
                <input type="hidden" name="current_file" :value="currentFile">

                <div class="grid grid-cols-1 gap-6 mb-6">
                    <div>
                        <x-input-label for="edit_quotation_no" :value="__('Quotation Number')" class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2" />
                        <x-text-input id="edit_quotation_no" name="quotation_no" type="text" class="block w-full bg-gray-50 border-gray-200 focus:bg-white transition-all shadow-none h-12" x-model="quotationNo" required />
                    </div>

                    <div>
                        <x-input-label for="edit_myfile" :value="__('Replace PDF File (Optional)')" class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2" />
                        <div class="relative">
                            <input id="edit_myfile" name="myfile" type="file" accept=".pdf" class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-lg file:border-0
                                file:text-xs file:font-bold file:uppercase
                                file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100 transition-all border border-gray-200 rounded-lg p-1.5 bg-gray-50" />
                        </div>
                        <p class="mt-2 text-[10px] text-gray-400 font-medium italic">Current file: <span class="font-bold text-blue-600" x-text="currentFile"></span></p>
                    </div>
                </div>

                <!-- Product Selection in Edit -->
                <div class="mb-6">
                    <label class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-4 block">Included Products</label>
                    <div class="max-h-60 overflow-y-auto bg-gray-50 border border-gray-100 rounded-xl divide-y divide-gray-100 shadow-inner">
                        {{-- In a real scenario with many products, we'd need a more robust way to handle this, 
                             but here we'll list the products that are EITHER currently linked to this quotation 
                             OR available (won but no quotation). --}}
                        @php
                        // We need both the current linked products and the available ones
                        // Since we're in a modal inside a loop, this is tricky.
                        // Let's use all products won by user that EITHER belong to THIS quotation OR have NO quotation.
                        $allPossibleProducts = \App\Models\Product::where('id_winner', Auth::id())
                        ->whereIn('status', ['OK', 'NEW'])
                        ->get();
                        @endphp
                        @foreach($allPossibleProducts as $product)
                        <label class="flex items-center p-4 hover:bg-white transition-colors cursor-pointer group"
                            x-show="selectedProductIds.includes({{ $product->id }}) || '{{ $product->quotation_no }}' == ''">
                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                :checked="selectedProductIds.includes({{ $product->id }})"
                                class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 transition-all cursor-pointer">
                            <div class="ml-4 flex flex-col">
                                <span class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition-colors leading-tight">{{ $product->name }}</span>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[10px] px-1.5 py-0.5 bg-gray-200 text-gray-600 rounded font-bold uppercase tracking-tighter">ID: {{ $product->id }}</span>
                                    <span class="text-[10px] text-gray-400 font-medium leading-none">QTY: {{ $product->qty }}</span>
                                    <template x-if="selectedProductIds.includes({{ $product->id }})">
                                        <span class="text-[9px] text-blue-500 font-bold uppercase">Linked</span>
                                    </template>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end pt-6 border-t border-gray-100 gap-3">
                    <button type="button" x-on:click="$dispatch('close')" class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-widest hover:bg-gray-100 rounded-lg transition-colors">
                        Cancel
                    </button>
                    <x-primary-button class="px-8 py-3 bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200 uppercase tracking-widest text-[11px]">
                        {{ __('Update Quotation') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.tailwindcss.css') }}">
    <style>
        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.5rem;
            border-color: #e5e7eb;
            padding-right: 2.5rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 0.5rem;
            border-color: #e5e7eb;
            padding-left: 1rem;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.tailwindcss.js') }}"></script>

    <!-- DataTables Export Extensions (Local) -->
    <script src="{{ asset('vendor/datatables/jszip.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/buttons/js/dataTables.buttons.js') }}"></script>
    <script src="{{ asset('vendor/datatables/buttons/js/buttons.html5.min.js') }}"></script>

    <script>
        (function($) {
            $(document).ready(function() {
                const table = $('#quotationsTable').DataTable({
                    rows: ":not(.no-data)",
                    responsive: true,
                    pageLength: 25,
                    language: {
                        search: "",
                        searchPlaceholder: "Search quotations...",
                        lengthMenu: "show _MENU_",
                        info: "Page _PAGE_ of _PAGES_ (_TOTAL_ data)",
                        zeroRecords: `<div class="flex flex-col items-center justify-center py-10">
                            <div class="p-4 bg-gray-50 rounded-full mb-4">
                                <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">No Quotations Found</h3>
                            <p class="text-gray-500 mt-1">You haven't uploaded any documents in this category yet.</p>
                        </div>`
                    },
                    dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Quotation List',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4]
                        },
                        customize: function(xlsx) {
                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                            $('row c', sheet).attr('s', '51');
                        }
                    }],
                    initComplete: function() {
                        $('.dataTables_filter input').addClass('form-input block w-full sm:w-64 rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-2 px-3 shadow-sm');
                        $('.dataTables_length select').addClass('form-select rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-2 pl-3 pr-10 shadow-sm');
                    }
                });

                $('#exportExcelBtn').on('click', function() {
                    table.button('.buttons-excel').trigger();
                });
            });
        })(jQuery);
    </script>
    @endpush
</x-app-layout>