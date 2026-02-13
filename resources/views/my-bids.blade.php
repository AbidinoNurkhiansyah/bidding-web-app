<x-app-layout>
    {{-- Reuse Styles from Products (Same Design System) --}}
    @include('products.partials.styles-table')

    <div class="py-4 bg-gray-50 min-h-screen">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-5 border border-gray-100">

                {{-- Header & Export Button --}}
                @include('partials.my-bids.header')

                {{-- Loading Spinner --}}
                <div id="loadingSpinner" class="flex flex-col justify-center items-center py-20">
                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900 mb-2"></div>
                    <p class="text-xs text-gray-500 font-medium animate-pulse">Loading...</p>
                </div>

                {{-- Bids Table --}}
                @include('partials.my-bids.table')

                {{-- Pagination Links --}}
                <div class="mt-4 px-4 bg-white border-t border-gray-100 py-3">
                    {{ $bids->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Show Product Modal (Reused) --}}
    @include('products.modal_partial')

    {{-- Scripts (DataTables & Debounce Search) --}}
    @include('partials.my-bids.scripts')

</x-app-layout>