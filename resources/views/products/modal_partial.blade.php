<!-- Modal HTML -->
<div id="bidModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background backdrop -->
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" id="modalBackdrop"></div>

    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-6xl">

            <!-- Close Button -->
            <div class="absolute right-4 top-4 z-10">
                <button type="button" id="closeModalBtn" class="rounded-full bg-white p-2 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <span class="sr-only">Close</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div id="modalContent" class="bg-gray-50 px-4 pb-4 pt-5 sm:p-6 sm:pb-4 min-h-[400px]">
                <!-- Spinner default -->
                <div class="flex flex-col justify-center items-center h-full py-20">
                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900 mb-4"></div>
                    <p class="text-gray-500 font-medium">Memuat detail produk...</p>
                </div>
            </div>
        </div>
    </div>
</div>