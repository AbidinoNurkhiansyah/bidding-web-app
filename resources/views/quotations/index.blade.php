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

                <button id="exportExcelBtn" title="Export to Excel" style="background-color: #10b981;" class="inline-flex justify-center items-center p-2.5 sm:px-4 sm:py-2 border border-transparent rounded-xl text-white hover:opacity-90 active:scale-95 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition all duration-150 shadow-md shadow-green-100 font-bold text-xs tracking-widest">
                    <svg class="h-5 w-5 sm:mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="hidden sm:block">Export</span>
                </button>

                @if(!Auth::user()->isAdmin() && $pendingCount > 0)
                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'upload-quotation')" title="Upload Quotation ({{ $pendingCount }} left)" class="relative inline-flex justify-center items-center p-2.5 sm:px-3 sm:py-1.5 bg-blue-600 border border-transparent rounded-xl text-white hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md shadow-blue-200 font-bold text-[10px] tracking-widest">
                    <svg class="h-5 w-5 sm:mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span class="hidden sm:block">Upload Quotation ({{ $pendingCount }} left)</span>
                    <!-- Notification Badge for Pending Quotes -->
                    <span class="sm:hidden absolute -top-1.5 -right-1.5 flex h-4 w-4">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 text-[9px] font-bold text-white items-center justify-center">{{ $pendingCount }}</span>
                    </span>
                </button>
                @elseif(Auth::user()->isAdmin())
                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'upload-quotation')" title="Upload Quotation" class="inline-flex justify-center items-center p-2.5 sm:px-3 sm:py-1.5 bg-blue-600 border border-transparent rounded-xl text-white hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md shadow-blue-200 font-bold text-[10px] tracking-widest">
                    <svg class="h-5 w-5 sm:mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span class="hidden sm:block">Upload</span>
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

    @include('quotations.partials.scripts')
</x-app-layout>