<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.tailwindcss.css') }}">
    <style>
        /* Custom styling to overrides some DataTables defaults for a premium look */
        .dataTables_wrapper .dataTables_length select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
            min-width: 4rem;
            border-radius: 0.5rem;
            border-color: #e5e7eb;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 0.5rem;
            border-color: #e5e7eb;
            padding-left: 1rem;
        }

        table.dataTable thead th {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e5e7eb !important;
        }

        table.dataTable tbody td {
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        /* Hide the ugly default sort icons and use something custom if needed, or stick to default but clean it up */
        table.dataTable thead .sorting:before,
        table.dataTable thead .sorting_asc:before,
        table.dataTable thead .sorting_desc:before,
        table.dataTable thead .sorting:after,
        table.dataTable thead .sorting_asc:after,
        table.dataTable thead .sorting_desc:after {
            bottom: 0.5rem;
            opacity: 0.4;
        }
    </style>
    @endpush



    <div class="py-4 bg-gray-50 min-h-screen">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-5 border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">{{ __('Bidding Product List') }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ __('Find and win the best offer today.') }}</p>
                    </div>
                    <div class="flex gap-2">
                        <button id="exportExcelBtn" style="background-color: #10b981;" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl font-bold text-xs text-white tracking-widest hover:opacity-90 active:scale-95 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition all duration-150 shadow-lg shadow-green-100">
                            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export Excel
                        </button>
                    </div>
                </div>

                <div id="loadingSpinner" class="flex flex-col justify-center items-center py-20">
                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900 mb-2"></div>
                    <p class="text-xs text-gray-500 font-medium animate-pulse">Loading...</p>
                </div>

                <div id="tableWrapper" class="overflow-x-auto relative hidden opacity-0 transition-opacity duration-300">
                    <table id="productsTable" class="w-full text-xs text-left text-gray-600">
                        <thead class="text-[10px] text-gray-600 uppercase bg-gray-100 tracking-wider">
                            <tr>
                                <th scope="col" class="px-3 py-3 rounded-tl-lg text-center w-8 font-semibold">No</th>
                                <th scope="col" class="px-3 py-3 font-semibold">Product Name</th>
                                <th scope="col" class="px-3 py-3 font-semibold">Qty</th>
                                <th scope="col" class="px-3 py-3 font-semibold">OEM</th>
                                @if(Auth::user()->isAdmin())
                                <th scope="col" class="px-3 py-3 text-right font-semibold">Harga Awal</th>
                                @endif
                                <th scope="col" class="px-3 py-3 text-right font-semibold">
                                    @if(Auth::user()->isAdmin())
                                    current bid
                                    @else
                                    your bid
                                    @endif
                                </th>
                                <th scope="col" class="px-3 py-3 text-center font-semibold">end date</th>

                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($products as $product)
                            @php
                            $bidEnd = \Carbon\Carbon::parse($product->bid_end_datetime);
                            $isExpired = $bidEnd->isPast();
                            $isEndingSoon = !$isExpired && $bidEnd->diffInHours(now()) < 24;

                                // Logic Tampilan Harga:
                                if (Auth::user()->isAdmin()) {
                                // Admin melihat harga terendah aktual (sekarang disimpan di start_bid)
                                $displayPrice = $product->start_bid;
                                } else { // User Biasa / Supplier: Ambil bid TERAKHIR milik user ini
                                $myLatestBid = $product->bids->where('user_id', Auth::id())->sortByDesc('date_created')->first();
                                $displayPrice = $myLatestBid ? $myLatestBid->bid_amount : 0;
                                }
                                @endphp
                                <tr data-href="{{ route('products.show', $product) }}" class="clickable-row bg-white hover:bg-gray-50 transition-colors duration-200 cursor-pointer group">
                                    <td class="px-3 py-3 text-center text-gray-500">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="font-medium text-gray-800 line-clamp-1 max-w-xs group-hover:text-blue-600 transition-colors" title="{{ $product->name }}">{{ $product->name }}</div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">
                                            {{ $product->qty ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">
                                            {{ $product->oem ?? '-' }}
                                        </span>
                                    </td>
                                    @if(Auth::user()->isAdmin())
                                    <td class="px-3 py-3 text-right font-mono text-gray-500">
                                        {{ number_format($product->start_bid, 0, ',', '.') }}
                                    </td>
                                    @endif
                                    <td class="px-3 py-3 text-right">
                                        <span class="font-bold font-mono text-slate-700">
                                            {{ number_format($displayPrice, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        @if($isExpired)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                                            Ended
                                        </span>
                                        @else
                                        <div class="flex flex-col items-center">
                                            <span class="text-[10px] font-semibold {{ $isEndingSoon ? 'text-amber-600' : 'text-emerald-600' }}">
                                                {{ (int)now()->diffInDays($bidEnd) }} days
                                            </span>
                                        </div>
                                        @endif
                                    </td>

                                </tr>
                                @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @include('products.modal_partial')
        </div>
    </div>
    </div>
    </div>
    </div>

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
                const modal = $('#bidModal');
                const modalContent = $('#modalContent');
                const modalSpinner = `<div class="flex flex-col justify-center items-center h-full py-20">
                                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900 mb-4"></div>
                                    <p class="text-gray-500 font-medium">Loading product details...</p>
                                </div>`;

                // Function to close modal
                function closeModal() {
                    modal.addClass('hidden');
                    modalContent.html(modalSpinner); // Reset content
                }

                // Clickable Row Handler (Modified for Modal)
                $(document).on('click', ".clickable-row", function(e) {
                    e.preventDefault(); // Prevent default if it was a link
                    let url = $(this).data("href");

                    // Show Modal
                    modal.removeClass('hidden');

                    // AJAX Fetch
                    $.get(url, function(data) {
                        // Extract the main grid content from the full page response
                        // We look for the div with class 'grid grid-cols-1 lg:grid-cols-3'
                        let content = $(data).find('.grid.grid-cols-1.lg\\:grid-cols-3');

                        if (content.length > 0) {
                            modalContent.html(content);
                            // Re-initialize any JS needed inside modal if any (e.g., standard form submissions work fine)
                        } else {
                            modalContent.html('<p class="text-center text-red-500 py-10">Failed to load content. Please try again.</p>');
                        }
                    }).fail(function() {
                        modalContent.html('<p class="text-center text-red-500 py-10">Network error occurred.</p>');
                    });
                });

                // Close Button Handler
                $('#closeModalBtn, #modalBackdrop').on('click', closeModal);

                // Esc key handler
                $(document).on('keydown', function(e) {
                    if (e.key === "Escape" && !modal.hasClass('hidden')) {
                        closeModal();
                    }
                });

                const table = $('#productsTable').DataTable({
                    responsive: true,
                    stateSave: true, // Keep pagination state
                    pageLength: 10,
                    lengthMenu: [
                        [10, 50, 100],
                        [10, 50, 100]
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search products...",
                        lengthMenu: "show _MENU_",
                        zeroRecords: "<div class='p-4 text-center text-gray-500'>No products found</div>",
                        info: "Page _PAGE_ of _PAGES_ (_TOTAL_ data)",
                        infoEmpty: "No data available",
                        infoFiltered: "(filtered from _MAX_ total records)",
                        paginate: {
                            first: "<<",
                            last: ">>",
                            next: ">",
                            previous: "<"
                        }
                    },
                    dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Bidding Product List',
                        exportOptions: {
                            columns: ':visible'
                        },
                        customize: function(xlsx) {
                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                            // Loop over the rows and cells to apply centering style (s="51" is centered)
                            $('row c', sheet).attr('s', '51');
                        }
                    }],
                    columnDefs: [{
                        className: "dt-head-center",
                        targets: "_all"
                    }, ],
                    initComplete: function() {
                        // Hide spinner
                        $('#loadingSpinner').addClass('hidden');
                        // Show table
                        $('#tableWrapper').removeClass('hidden');
                        // Fade in table
                        setTimeout(function() {
                            $('#tableWrapper').removeClass('opacity-0');
                        }, 50);

                        // Styling search input manually to match theme
                        $('.dataTables_filter input').addClass('form-input block w-full sm:w-64 rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-2 px-3 shadow-sm');
                        // Styling length select
                        $('.dataTables_length select').addClass('form-select rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-2 pl-3 pr-10 shadow-sm');
                    }
                });

                // Link export button to DataTables
                $('#exportExcelBtn').on('click', function() {
                    table.button('.buttons-excel').trigger();
                });
            });
        })(jQuery);
    </script>
    @endpush
</x-app-layout>