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

        /* Aggressive vertical compression for modals on mobile */
        @media (max-width: 1024px) {

            #editModalContent .p-6,
            #editModalContent .sm\:p-6,
            #modalContent .p-6,
            #modalContent .sm\:p-6 {
                padding: 0.75rem 1rem !important;
            }

            #editModalContent .space-y-4> :not([hidden])~ :not([hidden]),
            #modalContent .space-y-4> :not([hidden])~ :not([hidden]) {
                margin-top: 0.5rem !important;
            }

            #editModalContent .text-sm,
            #modalContent .text-sm {
                font-size: 0.75rem !important;
            }

            #editModalContent input,
            #editModalContent select,
            #editModalContent textarea,
            #modalContent input,
            #modalContent select,
            #modalContent textarea {
                padding-top: 0.4rem !important;
                padding-bottom: 0.4rem !important;
                font-size: 0.8rem !important;
            }

            #editModalContent h3.text-2xl,
            #modalContent h3.text-2xl {
                font-size: 1.1rem !important;
                line-height: 1.2 !important;
            }
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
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
                    <div class="flex items-center gap-4">
                        @if(Auth::user()->isAdmin())
                        <!-- Admin Filters -->
                        <div class="flex bg-gray-100 p-1 rounded-xl">
                            <a href="{{ route('products.index', ['filter' => 'all']) }}"
                                class="px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all {{ request('filter') === 'all' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                                All
                            </a>
                            <a href="{{ route('products.index', ['filter' => 'new']) }}"
                                class="px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all {{ (request('filter') === 'new' || !request('filter')) ? 'bg-white text-emerald-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                                New
                            </a>
                            <a href="{{ route('products.index', ['filter' => 'finish']) }}"
                                class="px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all {{ request('filter') === 'finish' ? 'bg-white text-rose-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                                Finish
                            </a>
                        </div>
                        @endif

                        <div class="flex gap-2">
                            @if(Auth::user()->isAdmin())
                            <a href="#" onclick="document.getElementById('createProductModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-xl font-bold text-xs text-white tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg shadow-blue-100">
                                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Add Product
                            </a>
                            @endif
                            <button id="exportExcelBtn" style="background-color: #10b981;" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl font-bold text-xs text-white tracking-widest hover:opacity-90 active:scale-95 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition all duration-150 shadow-lg shadow-green-100">
                                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Export Excel
                            </button>
                        </div>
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
                                <th scope="col" class="px-3 py-3 text-center font-semibold">Product Name</th>
                                <th scope="col" class="px-3 py-3 text-center font-semibold">Qty</th>
                                <th scope="col" class="px-3 py-3 text-center font-semibold">OEM</th>

                                @if(Auth::user()->isAdmin())
                                <th scope="col" class="px-3 py-3 text-center font-semibold">Date Created</th>
                                <th scope="col" class="px-3 py-3 text-center font-semibold">Status</th>
                                @endif

                                <th scope="col" class="px-3 py-3 text-center font-semibold">
                                    @if(Auth::user()->isAdmin())
                                    current bid
                                    @else
                                    your bid
                                    @endif
                                </th>
                                <th scope="col" class="px-3 py-3 text-center font-semibold">end date</th>

                                @if(Auth::user()->isAdmin())
                                <th scope="col" class="px-3 py-3 text-center font-semibold no-export">Action</th>
                                @endif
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
                                    <td class="px-3 py-3 text-center">
                                        <div class="font-medium text-gray-800 line-clamp-1 max-w-xs mx-auto group-hover:text-blue-600 transition-colors" title="{{ $product->name }}">{{ $product->name }}</div>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">
                                            {{ $product->qty ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">
                                            {{ $product->oem ?? '-' }}
                                        </span>
                                    </td>
                                    @if(Auth::user()->isAdmin())
                                    <td class="px-3 py-3 text-center">
                                        <span class="text-[10px] text-gray-500 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($product->date_created)->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium 
                                            {{ $product->status == 'OK' ? 'bg-green-100 text-green-800' : ($product->status == 'NEW' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                            {{ $product->status ?? '-' }}
                                        </span>
                                    </td>
                                    @endif

                                    <td class="px-3 py-3 text-center">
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
                                            @php
                                            $diffInHours = now()->diffInHours($bidEnd);
                                            @endphp

                                            @if($diffInHours < 24)
                                                <span class="text-[10px] font-semibold text-rose-600 animate-pulse">
                                                {{ $bidEnd->diff(now())->format('%Hh %Im') }}
                                                </span>
                                                @else
                                                <span class="text-[10px] font-semibold text-emerald-600">
                                                    {{ (int)now()->diffInDays($bidEnd) }} days
                                                </span>
                                                @endif
                                        </div>
                                        @endif
                                    </td>
                                    @if(Auth::user()->isAdmin())
                                    <td class="px-3 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="#" data-url="{{ route('products.edit', $product) }}" class="edit-product-btn p-1 text-blue-600 hover:text-blue-800 transition-colors" title="Edit">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="delete-btn p-1 text-red-600 hover:text-red-800 transition-colors" title="Delete">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                    </td>

                                </tr>
                                @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <div class="mt-4 px-4 bg-white border-t border-gray-100 py-3">
                    {{ $products->appends(['filter' => request('filter')])->links() }}
                </div>
            </div>
            @include('products.modal_partial')

        </div>
    </div>


    <!-- Edit Product Modal -->
    <div id="editProductModal" class="fixed inset-0 z-[9999] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Background backdrop -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" id="editModalBackdrop"></div>

        <div class="flex min-h-screen items-center justify-center p-2 sm:p-4 text-center">
            <div class="relative transform transition-all w-full max-w-full sm:max-w-7xl flex flex-col max-h-[95vh] z-10">
                <div class="relative flex flex-col overflow-hidden rounded-2xl bg-white text-left shadow-2xl w-full h-full">

                    <!-- Close Button -->
                    <div class="absolute right-4 top-4 z-20">
                        <button type="button" onclick="document.getElementById('editProductModal').classList.add('hidden')" class="rounded-full bg-white p-2 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-sm border border-gray-100 transition-all">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Content scrollable area -->
                    <div id="editModalContent" class="bg-gray-50 overflow-y-auto px-4 pb-4 pt-5 sm:p-6 sm:pb-4 flex-1 custom-scrollbar">
                        <!-- AJAX content -->
                        <div class="flex flex-col justify-center items-center h-full py-20">
                            <div class="animate-spin rounded-full h-10 w-10 border-t-2 border-b-2 border-blue-600 mb-4"></div>
                            <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Loading...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Product Modal -->
    <div id="createProductModal" class="fixed inset-0 z-[9999] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Background backdrop -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" id="createModalBackdrop"></div>

        <div class="flex min-h-screen items-center justify-center p-2 sm:p-4 text-center">
            <div class="relative transform transition-all w-full max-w-full sm:max-w-7xl flex flex-col max-h-[95vh] z-10">
                <div class="relative flex flex-col overflow-hidden rounded-2xl bg-white text-left shadow-2xl w-full h-full">

                    <!-- Close Button -->
                    <div class="absolute right-4 top-4 z-20">
                        <button type="button" onclick="document.getElementById('createProductModal').classList.add('hidden')" class="rounded-full bg-white p-2 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-sm border border-gray-100 transition-all">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Header -->
                    <div class="bg-white px-4 py-4 sm:px-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-xl font-bold leading-6 text-gray-900" id="modal-title">
                            Create New Product
                        </h3>
                    </div>

                    <!-- Modal Content scrollable area -->
                    <div id="createModalContent" class="bg-gray-50 overflow-y-auto px-4 pb-4 pt-5 sm:p-6 sm:pb-4 flex-1 custom-scrollbar">
                        @include('products.create_partial', ['categories' => $categories])
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.tailwindcss.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                    // Prevent modal opening if clicking on Action buttons or links
                    if ($(e.target).closest('a, button').length) {
                        return;
                    }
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
                // Close Button Handler
                $('#editModalBackdrop').on('click', function() {
                    $('#editProductModal').addClass('hidden');
                });
                $('#createModalBackdrop').on('click', function() {
                    $('#createProductModal').addClass('hidden');
                });

                // Edit Button Handler
                $(document).on('click', '.edit-product-btn', function(e) {
                    e.preventDefault();
                    e.stopPropagation(); // Stop row click event

                    let url = $(this).data('url');

                    // Append current filter from URL to the edit request
                    const currentParams = new URLSearchParams(window.location.search);
                    const currentFilter = currentParams.get('filter');
                    if (currentFilter) {
                        url += (url.includes('?') ? '&' : '?') + 'filter=' + currentFilter;
                    }

                    const modal = $('#editProductModal');
                    const content = $('#editModalContent');

                    // Show Loading
                    content.html(modalSpinner.replace('Loading product details...', 'Loading edit form...'));
                    modal.removeClass('hidden');

                    // Fetch Form
                    $.get(url, function(data) {
                        content.html(data);
                    }).fail(function() {
                        content.html('<p class="text-center text-red-500 py-10">Failed to load form.</p>');
                    });
                });

                // Esc key handler
                $(document).on('keydown', function(e) {
                    if (e.key === "Escape") {
                        if (!modal.hasClass('hidden')) closeModal();
                        if (!$('#editProductModal').hasClass('hidden')) $('#editProductModal').addClass('hidden');
                        if (!$('#createProductModal').hasClass('hidden')) $('#createProductModal').addClass('hidden');
                    }
                });

                const table = $('#productsTable').DataTable({
                    responsive: true,
                    stateSave: true,
                    paging: false, // Disable DataTables pagination because we use server-side pagination
                    info: false, // Disable "Showing 1 to X" info because it's only for current page
                    language: {
                        search: "",
                        searchPlaceholder: "Search current page...",
                        zeroRecords: "<div class='p-4 text-center text-gray-500'>No products found on this page</div>",
                    },
                    dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"l<"hidden"B>f>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>',
                    buttons: [{
                        extend: 'excelHtml5',
                        className: 'hidden',
                        title: 'Bidding Product List',
                        filename: function() {
                            var d = new Date();
                            var date = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
                            var time = ('0' + d.getHours()).slice(-2) + '-' + ('0' + d.getMinutes()).slice(-2) + '-' + ('0' + d.getSeconds()).slice(-2);
                            return 'Bidding Product List - ' + date + '_' + time;
                        },
                        exportOptions: {
                            columns: ':visible:not(.no-export), .export-col',
                            format: {
                                body: function(data, row, column, node) {
                                    // 1. Strip HTML tags
                                    let plainText = data;
                                    if (typeof data === 'string') {
                                        plainText = data.replace(/<[^>]+>/g, '').trim();
                                    }

                                    // 2. Handle Numbers (Remove dots for thousands separator)
                                    // e.g. "10.400" -> "10400"
                                    let cleanNumber = plainText.toString().replace(/\./g, '');

                                    // Return number if valid, otherwise return cleaned text
                                    return $.isNumeric(cleanNumber) ? cleanNumber : plainText;
                                }
                            }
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

                // SweetAlert2 Delete Confirmation
                $(document).on('click', '.delete-btn', function(e) {
                    e.preventDefault();
                    e.stopPropagation(); // Prevent row click

                    let form = $(this).closest('form');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        })(jQuery);
    </script>
    @endpush
</x-app-layout>