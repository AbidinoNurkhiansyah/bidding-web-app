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
                                    @if(Auth::user()->isAdmin())
                                    <th class="px-6 py-4 font-bold text-center">Winner</th>
                                    @endif
                                    <th class="px-6 py-4 font-bold">Description</th>
                                    <th class="px-6 py-4 font-bold text-center">Product Details</th>
                                    <th class="px-6 py-4 font-bold text-center">Info</th>
                                    <th class="px-6 py-4 font-bold text-center">Status</th>
                                    <!-- Columns for Excel Export (Hidden via DataTables) -->
                                    <th class="hidden">Product Name</th>
                                    <th class="hidden">Category</th>
                                    <th class="hidden">QTY</th>
                                    <th class="hidden">Quotation No</th>
                                    <th class="hidden">Unit Price</th>
                                    <th class="hidden">Total Amount</th>
                                    <th class="hidden">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($products as $product)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-5 text-center text-gray-500 font-medium">
                                        {{ $loop->iteration }}
                                    </td>
                                    @if(Auth::user()->isAdmin())
                                    <td class="px-6 py-5 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ $product->winner->name ?? 'Unknown' }}
                                        </span>
                                    </td>
                                    @endif
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-gray-900 mb-1">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500 line-clamp-2 leading-relaxed" title="{{ $product->description }}">
                                            {{ $product->description ?: 'No description' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col items-center gap-1.5">
                                            <div class="flex items-center gap-2">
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
                                            <div class="text-xs text-gray-500 font-medium whitespace-nowrap">
                                                @php
                                                $winnerBid = $product->bids->firstWhere('user_id', $product->id_winner);
                                                $winningAmount = $winnerBid ? $winnerBid->bid_amount : ($product->regular_price ?: 0);
                                                @endphp
                                                Bid: <span class="text-emerald-600 font-bold">Rp {{ number_format($winningAmount, 0, ',', '.') }}</span>
                                                @if(!$winnerBid && $winningAmount > 0)
                                                <div class="text-[9px] text-amber-500 font-medium italic mt-0.5">(Final Price)</div>
                                                @endif
                                            </div>
                                            <div class="text-[10px] text-gray-400">
                                                Total: <span class="font-bold">Rp {{ number_format($winningAmount * ($product->qty ?: 1), 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        @if($product->quotation)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            COMPLETE
                                        </span>
                                        @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100 shadow-sm animate-pulse">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 102 0V6zm-1 8a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                                            </svg>
                                            WAITING QUO
                                        </span>
                                        @endif
                                    </td>
                                    <td class="hidden excel-col">{{ $product->name }}</td>
                                    <td class="hidden excel-col">{{ $product->category->name ?? '-' }}</td>
                                    <td class="hidden excel-col">{{ $product->qty }}</td>
                                    <td class="hidden excel-col">{{ $product->quotation_no ?: '-' }}</td>
                                    <td class="hidden excel-col">{{ $winningAmount }}</td>
                                    <td class="hidden excel-col">{{ $winningAmount * $product->qty }}</td>
                                    <td class="hidden excel-col">{{ $product->quotation ? 'COMPLETE' : 'WAITING' }}</td>
                                </tr>
                                @empty
                                <tr class="no-data">
                                    <td colspan="{{ Auth::user()->isAdmin() ? '13' : '12' }}" class="px-6 py-20 text-center text-gray-500 italic">
                                        <div class="flex flex-col items-center">
                                            <div class="p-4 bg-gray-50 rounded-full mb-4">
                                                <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-gray-900 border-none">No Win Products Found</h3>
                                            <p class="text-gray-500 mt-1">Items will appear here once you win a bid.</p>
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
                    pageLength: 10,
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
                        filename: function() {
                            var d = new Date();
                            var date = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
                            var time = ('0' + d.getHours()).slice(-2) + '-' + ('0' + d.getMinutes()).slice(-2) + '-' + ('0' + d.getSeconds()).slice(-2);
                            return 'Win Product List - ' + date + '_' + time;
                        },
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