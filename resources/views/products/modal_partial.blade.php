<!-- Modal HTML -->
<style>
    /* Global modal context adjustments */
    #modalContent .sticky {
        position: static !important;
    }

    #modalContent .py-12 {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
    }

    #modalContent .grid.lg\:grid-cols-3 {
        gap: 1.5rem !important;
    }

    /* Aggressive vertical compression ONLY for mobile/small screens (<= 1024px) */
    @media (max-width: 1024px) {
        #modalContent .py-12 {
            padding-top: 0.25rem !important;
            padding-bottom: 0.25rem !important;
        }

        #modalContent .p-6,
        #modalContent .sm\:p-6 {
            padding: 0.5rem 1rem !important;
        }

        #modalContent .mb-8 {
            margin-bottom: 0.5rem !important;
        }

        #modalContent .mb-6 {
            margin-bottom: 0.35rem !important;
        }

        #modalContent .mb-4 {
            margin-bottom: 0.2rem !important;
        }

        #modalContent .pb-6 {
            padding-bottom: 0.35rem !important;
        }

        #modalContent .space-y-6> :not([hidden])~ :not([hidden]) {
            margin-top: 0.5rem !important;
        }

        #modalContent .space-y-4> :not([hidden])~ :not([hidden]) {
            margin-top: 0.35rem !important;
        }

        /* Scale down fonts and specific elements */
        #modalContent h3.text-2xl {
            font-size: 1.1rem !important;
            line-height: 1.2 !important;
        }

        #modalContent h4.text-lg,
        #modalContent h3.text-lg {
            font-size: 0.9rem !important;
        }

        #modalContent .prose {
            padding: 0.5rem 0.75rem !important;
            font-size: 0.8rem !important;
            line-height: 1.4 !important;
        }

        #modalContent .text-sm {
            font-size: 0.75rem !important;
        }

        #modalContent .text-xs {
            font-size: 0.65rem !important;
        }

        /* Form and button compression */
        #modalContent input[type="number"] {
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
            font-size: 0.875rem !important;
        }

        #modalContent button[type="submit"] {
            padding-top: 0.6rem !important;
            padding-bottom: 0.6rem !important;
            font-size: 0.875rem !important;
        }

        /* Table row height reduction */
        #modalContent table td {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
        }

        #modalContent .grid.lg\:grid-cols-3 {
            gap: 0.75rem !important;
        }
    }

    /* Custom scrollbar for better look */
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

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
<div id="bidModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background backdrop -->
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" id="modalBackdrop"></div>

    <div class="flex min-h-screen items-center justify-center p-2 sm:p-4 text-center">
        <div class="relative transform transition-all w-full max-w-full sm:max-w-7xl flex flex-col max-h-[95vh]">
            <div class="relative flex flex-col overflow-hidden rounded-2xl bg-white text-left shadow-xl w-full h-full">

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
                <div id="modalContent" class="bg-gray-50 overflow-y-auto px-4 pb-4 pt-5 sm:p-6 sm:pb-4 flex-1">
                    <!-- Spinner default -->
                    <div class="flex flex-col justify-center items-center h-full py-20">
                        <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900 mb-4"></div>
                        <p class="text-gray-500 font-medium">Memuat detail produk...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>