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
    </style>
    @endpush

    <div class="py-4 bg-gray-50 min-h-screen">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-5 border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">My Bidding Activities</h3>
                        <p class="text-xs text-gray-500 mt-1">Monitor the status of the bids you have made.</p>
                    </div>
                    <div>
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
                    <table id="myBidsTable" class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-600 uppercase bg-gray-100 tracking-wider">
                            <tr>
                                <th class="px-4 py-3 font-semibold rounded-tl-lg text-center w-12 export-col">No</th>
                                @if(Auth::user()->isAdmin())
                                <th class="px-4 py-3 font-semibold text-center export-col">User</th>
                                @endif
                                <th class="px-4 py-3 font-semibold text-center">Product</th>
                                <th class="px-4 py-3 font-semibold text-center">Your Bid</th>
                                <th class="px-4 py-3 font-semibold text-center">Bid Date</th>
                                <!-- Excel Columns (Hidden on Web) -->
                                <th class="excel-col export-col">Product Name</th>
                                <th class="excel-col export-col">Category</th>
                                <th class="excel-col export-col">Bidding Amount</th>
                                <th class="excel-col export-col">Bid Date</th>
                                <th class="excel-col export-col">Status</th>
                                <!-- Final Web/Excel Column -->
                                <th class="px-4 py-3 font-semibold text-center">Time Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($bids as $bid)
                            @php
                            $product = $bid->product;
                            if (!$product) continue;

                            // Real lowest bid (Winning bid) used for status check
                            $realLowestBid = $product->start_bid;

                            // Status logic: Winning if user's bid == real lowest bid
                            $isLeading = $bid->bid_amount == $realLowestBid;
                            $isExpired = \Carbon\Carbon::parse($product->bid_end_datetime)->isPast();
                            @endphp
                            <tr data-href="{{ route('products.show', ['product' => $product, 'from' => 'my-bids']) }}" class="clickable-row bg-white hover:bg-gray-50 transition-colors cursor-pointer group">
                                <td class="px-4 py-3 text-center text-gray-400 font-medium">
                                    {{ $loop->iteration }}
                                </td>
                                @if(Auth::user()->isAdmin())
                                <td class="px-4 py-3 text-center text-xs font-bold text-blue-600">
                                    {{ $bid->user->name ?? 'Unknown' }}
                                </td>
                                @endif
                                <!-- Web Columns -->
                                <td class="px-4 py-3 text-center">
                                    <div class="font-bold text-gray-800">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $product->category->name ?? 'Uncategorized' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="font-bold font-mono {{ $isLeading ? 'text-green-600' : 'text-gray-700' }}">
                                        Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}
                                    </span> <br>
                                    @if(!$isExpired)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                        Bidding
                                    </span>
                                    @elseif($isLeading)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800 border border-green-200">
                                        Winner
                                    </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="text-xs text-gray-600 font-medium">
                                        {{ \Carbon\Carbon::parse($bid->date_created)->format('d M Y') }}
                                    </div>
                                    <div class="text-[10px] text-gray-400">
                                        {{ \Carbon\Carbon::parse($bid->date_created)->format('H:i') }}
                                    </div>
                                </td>
                                <!-- Columns for Excel (Hidden via DataTables) -->
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->description ?? $product->category->name ?? '-' }}</td>
                                <td>Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($bid->date_created)->format('d M Y H:i') }}</td>
                                <td>{{ strtoupper($isExpired ? ($isLeading ? 'Winner' : 'Ended') : 'Bidding') }}</td>
                                <!-- Final Web/Excel Column -->
                                <td class="px-4 py-3 text-center">
                                    @if($isExpired)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                        Ended
                                    </span>
                                    @else
                                    <div class="text-xs font-semibold text-emerald-600">
                                        {{ \Carbon\Carbon::parse($product->bid_end_datetime)->diffForHumans(null, true) }}
                                    </div>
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

    @include('products.modal_partial')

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

                // Clickable Row Handler
                $(document).on('click', ".clickable-row", function(e) {
                    e.preventDefault();
                    let url = $(this).data("href");

                    // Show Modal
                    modal.removeClass('hidden');

                    // AJAX Fetch
                    $.get(url, function(data) {
                        // Extract the main grid content
                        let content = $(data).find('.grid.grid-cols-1.lg\\:grid-cols-3');

                        if (content.length > 0) {
                            modalContent.html(content);
                        } else {
                            modalContent.html('<p class="text-center text-red-500 py-10">Failed to load content.</p>');
                        }
                    }).fail(function() {
                        modalContent.html('<p class="text-center text-red-500 py-10">Network error.</p>');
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

                // Initialize DataTable
                const table = $('#myBidsTable').DataTable({
                    responsive: true,
                    stateSave: true,
                    pageLength: 10,
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, "All"]
                    ],
                    language: {
                        search: "",
                        searchPlaceholder: "Search history...",
                        lengthMenu: "show _MENU_",
                        zeroRecords: "<div class='p-8 text-center text-gray-500'>You haven't made any offers yet. <a href='{{ route('products.index') }}' class='text-blue-600 hover:underline'>Start Bidding Now</a></div>",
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
                        title: 'My Bidding Activities',
                        filename: function() {
                            var d = new Date();
                            var date = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
                            var time = ('0' + d.getHours()).slice(-2) + '-' + ('0' + d.getMinutes()).slice(-2) + '-' + ('0' + d.getSeconds()).slice(-2);
                            return 'My Bidding Activities - ' + date + '_' + time;
                        },
                        exportOptions: {
                            columns: '.export-col', // Select ALL columns with this class, even hidden ones
                            format: {
                                body: function(data, row, column, node) {
                                    // 1. Strip HTML tags
                                    let plainText = data;
                                    if (typeof data === 'string') {
                                        plainText = data.replace(/<[^>]+>/g, '').trim();
                                    }
                                    return plainText;
                                }
                            }
                        },
                        customize: function(xlsx) {
                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                            $('row c', sheet).attr('s', '51');
                        }
                    }],
                    columnDefs: [{
                            targets: 'excel-col', // Hide excel columns on web
                            visible: false
                        },
                        {
                            className: "dt-head-center",
                            targets: "_all"
                        }
                    ],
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

                $('#exportExcelBtn').on('click', function() {
                    table.button('.buttons-excel').trigger();
                });
            });
        })(jQuery);
    </script>
    @endpush
</x-app-layout>