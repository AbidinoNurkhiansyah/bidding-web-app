<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 md:gap-16">
            <h2 class="font-bold text-xl text-gray-900 leading-tight tracking-tight">
                {{ __('Win Products') }}
            </h2>

            <!-- Filters -->
            <div class="w-full md:w-auto flex justify-center gap-4">
                <div class="inline-flex bg-white border border-gray-200 rounded-xl p-1 shadow-md">
                    <a href="{{ route('win-products', ['status' => 'all']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-300 {{ $status === 'all' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 scale-105' : 'text-gray-400 hover:text-gray-700 hover:bg-gray-50' }}">
                        All
                    </a>
                    <a href="{{ route('win-products', ['status' => 'waiting']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-300 {{ $status === 'waiting' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 scale-105' : 'text-gray-400 hover:text-gray-700 hover:bg-gray-50' }}">
                        Waiting
                    </a>
                    <a href="{{ route('win-products', ['status' => 'complete']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-300 {{ $status === 'complete' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 scale-105' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                        Complete
                    </a>
                </div>

                <button id="exportExcelBtn" style="background-color: #10b981;" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl font-bold text-xs text-white tracking-widest hover:opacity-90 active:scale-95 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition all duration-150 shadow-md shadow-green-100">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-4">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-200">
                <div class="p-4">
                    <div class="overflow-x-auto">
                        <table id="winProductsTable" class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
                                    <th class="px-6 py-4 font-bold text-center w-16">No</th>
                                    <th class="px-6 py-4 font-bold">Description</th>
                                    <th class="px-6 py-4 font-bold text-center">Product Details</th>
                                    <th class="px-6 py-4 font-bold text-center">Info</th>
                                    <th class="px-6 py-4 font-bold text-center">Status</th>
                                    <!-- Columns for Excel Export (Hidden via DataTables) -->
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>QTY</th>
                                    <th>Quotation No</th>
                                    <th>Unit Price</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($products as $product)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-5 text-center text-gray-500 font-medium">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-gray-900 mb-1">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500 line-clamp-2 leading-relaxed" title="{{ $product->description }}">
                                            {{ $product->description ?: 'No description' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col items-center gap-1.5">
                                            <div class="flex items-center gap-2">
                                                <!-- <span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-[12px] font-bold">ID: {{ $product->id }}</span> -->
                                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[12px] font-bold">QTY: {{ $product->qty }}</span>
                                            </div>
                                            <div class="text-[10px] font-medium text-gray-400">
                                                Quotation No:
                                                @if($product->quotation_no)
                                                <a href="{{ asset('quotation/' . $product->quotation_no) }}" target="_blank" class="text-blue-600 hover:underline font-bold transition-colors">
                                                    {{ $product->quotation_no }}
                                                </a>
                                                @else
                                                <span class="text-gray-600">{{ $product->quotation_no ?: '-' }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <div class="flex flex-col gap-1">
                                            <div class="text-xs text-gray-500 font-medium">
                                                Price: <span class="font-mono text-gray-900 font-bold">Rp {{ number_format($product->start_bid, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="pt-1 mt-1 border-t border-gray-50">
                                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Total Amount</span>
                                                <div class="text-sm font-black text-emerald-600 font-mono">
                                                    Rp {{ number_format($product->start_bid * ($product->qty ?: 1), 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        @php
                                        $isComplete = $product->quotation;
                                        $statusLabel = $isComplete ? 'complete' : 'waiting';
                                        $statusColor = $isComplete ? 'bg-green-100 text-green-700 border-green-200' : 'bg-amber-100 text-amber-700 border-amber-200';
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <!-- Columns for Excel (Hidden via DataTables) -->
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->description ?? '-' }}</td>
                                    <td>{{ $product->qty }}</td>
                                    <td>{{ $product->quo_temp ?: '-' }}</td>
                                    <td>{{ $product->start_bid }}</td>
                                    <td>{{ $product->start_bid * ($product->qty ?: 1) }}</td>
                                    <td>{{ strtoupper($statusLabel) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="p-4 bg-gray-50 rounded-full mb-4">
                                                <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-gray-900">No Win Products Found</h3>
                                            <p class="text-gray-500 mt-1">You haven't won any bids in this category yet.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                const table = $('#winProductsTable').DataTable({
                    responsive: true,
                    pageLength: 25,
                    language: {
                        search: "",
                        searchPlaceholder: "Search products...",
                        lengthMenu: "show _MENU_",
                        info: "Page _PAGE_ of _PAGES_ (_TOTAL_ data)",
                    },
                    dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Win Product List',
                        exportOptions: {
                            columns: [0, 5, 6, 7, 8, 9, 10, 11], // No, Name, Category, QTY, Quo, Unit, Total, Status
                            format: {
                                body: function(data, row, column, node) {
                                    // Strip HTML tags and clean whitespace
                                    let text = node.innerText || node.textContent;
                                    return text.replace(/\s+/g, ' ').trim();
                                }
                            }
                        },
                        customize: function(xlsx) {
                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                            $('row c', sheet).attr('s', '51');
                        }
                    }],
                    columnDefs: [{
                            targets: [5, 6, 7, 8, 9, 10, 11],
                            visible: false
                        },
                        {
                            className: "dt-head-center",
                            targets: "_all"
                        }
                    ],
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