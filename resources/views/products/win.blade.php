<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 md:gap-16">
            <h2 class="font-bold text-xl text-gray-900 leading-tight tracking-tight">
                {{ __('Win Products') }}
            </h2>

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
                    @include('products.partials.win-table', ['products' => $products])
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.tailwindcss.css') }}">
    <style>
        .dt-buttons {
            display: none !important;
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
                try {
                    const tableWin = $('#tblWinProducts').DataTable({
                        responsive: true,
                        pageLength: 10,
                        autoWidth: false,
                        language: {
                            zeroRecords: "No matching records found",
                            search: "",
                            searchPlaceholder: "Search products..."
                        },
                        dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"l<"hidden"B>f>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>',
                        buttons: [{
                            extend: 'excelHtml5',
                            className: 'hidden',
                            title: 'Win Product List',
                            filename: function() {
                                var d = new Date();
                                var date = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
                                var time = ('0' + d.getHours()).slice(-2) + '-' + ('0' + d.getMinutes()).slice(-2) + '-' + ('0' + d.getSeconds()).slice(-2);
                                return 'Win Product List - ' + date + '_' + time;
                            },
                            exportOptions: {
                                columns: '.export-col',
                                format: {
                                    body: function(data, row, column, node) {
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
                                targets: '.export-col',
                                visible: false
                            },
                            {
                                targets: '_all',
                                className: 'dt-head-center'
                            }
                        ],
                        initComplete: function() {
                            $('.dataTables_filter input').addClass('rounded-lg border-gray-300 bg-gray-50 px-3 py-1.5 focus:ring-blue-500 focus:border-blue-500');
                            $('.dataTables_length select').addClass('rounded-lg border-gray-300 bg-gray-50 py-1.5 focus:ring-blue-500 focus:border-blue-500');
                        }
                    });

                    $('#exportExcelBtn').on('click', function() {
                        tableWin.button('.buttons-excel').trigger();
                    });
                } catch (e) {
                    console.error("DataTable initialization failed:", e);
                }
            });
        })(jQuery);
    </script>
    @endpush
</x-app-layout>