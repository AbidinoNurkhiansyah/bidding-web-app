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

                @if(!Auth::user()->isAdmin() && $pendingCount > 0)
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
                    @include('quotations.partials.table')
                </div>
            </div>
        </div>
    </div>

    @include('quotations.partials.upload-modal')
    @include('quotations.partials.edit-modal')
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
                    pageLength: 10,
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
                            <p class="text-gray-500 mt-1">No documents found in this category.</p>
                        </div>`
                    },
                    dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Quotation List',
                        filename: function() {
                            var d = new Date();
                            var date = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
                            var time = ('0' + d.getHours()).slice(-2) + '-' + ('0' + d.getMinutes()).slice(-2) + '-' + ('0' + d.getSeconds()).slice(-2);
                            return 'Quotation List - ' + date + '_' + time;
                        },
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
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

                // SweetAlert2 Delete Confirmation
                $(document).on('click', '.delete-btn', function(e) {
                    e.preventDefault();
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