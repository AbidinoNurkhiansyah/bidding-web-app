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

        /* Custom Sort Icons for DataTables */
        table.dataTable thead>tr>th.sorting,
        table.dataTable thead>tr>th.sorting_asc,
        table.dataTable thead>tr>th.sorting_desc {
            padding-right: 30px !important;
        }

        table.dataTable thead>tr>th.sorting {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="%239ca3af"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>') !important;
            background-repeat: no-repeat !important;
            background-position: center right 10px !important;
            background-size: 16px 16px !important;
            cursor: pointer;
        }

        table.dataTable thead>tr>th.sorting_asc {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="%234b5563"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"/></svg>') !important;
            background-repeat: no-repeat !important;
            background-position: center right 10px !important;
            background-size: 16px 16px !important;
            cursor: pointer;
        }

        table.dataTable thead>tr>th.sorting_desc {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="%234b5563"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>') !important;
            background-repeat: no-repeat !important;
            background-position: center right 10px !important;
            background-size: 16px 16px !important;
            cursor: pointer;
        }

        table.dataTable thead>tr>th.sorting_disabled {
            background-image: none !important;
            padding-right: 1.5rem !important;
            cursor: default;
        }
    </style>
    @endpush

    @include('products.partials.win-scripts')
</x-app-layout>