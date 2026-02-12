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

@include('products.modal_partial')