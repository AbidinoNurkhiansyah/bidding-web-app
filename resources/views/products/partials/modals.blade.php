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

<!-- Import Product Modal -->
<div id="importProductModal" class="fixed inset-0 z-[9999] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="document.getElementById('importProductModal').classList.add('hidden')"></div>

    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform transition-all w-full sm:my-8 sm:max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden text-left border border-emerald-100">
            <div class="px-6 py-5 border-b border-emerald-100 flex justify-between items-center bg-emerald-50/50">
                <h3 class="text-lg font-bold text-gray-800">Import Products</h3>
                <button type="button" onclick="document.getElementById('importProductModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6">
                    <div id="file-dropzone" class="mt-2 flex justify-center px-6 pt-8 pb-8 border-2 border-emerald-200 border-dashed rounded-xl relative group hover:border-emerald-500 transition-all bg-emerald-50/30 hover:bg-emerald-50/50">
                        <div class="space-y-4 text-center">
                            <svg class="mx-auto h-14 w-14 text-emerald-400 group-hover:text-emerald-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex flex-col text-sm text-gray-600 justify-center items-center gap-2">
                                <label for="excel_file" class="relative cursor-pointer bg-white rounded-md font-medium text-emerald-600 hover:text-emerald-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-emerald-500 px-3 py-1 shadow-sm border border-emerald-100 transition-colors">
                                    <span>Browse local files</span>
                                    <input id="excel_file" name="excel_file" type="file" class="sr-only" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                                </label>
                                <p class="pl-1 text-xs text-gray-500">or drag and drop here</p>
                            </div>
                            <p class="text-xs font-bold text-emerald-600 bg-emerald-100/50 inline-block px-3 py-1 rounded-full hidden" id="file-name-display">No file selected</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 gap-4 px-4 py-4 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('importProductModal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-6 py-2.5 bg-white text-sm font-bold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 sm:mt-0 sm:ml-3 sm:w-auto transition-all">
                        Cancel
                    </button>
                    <button type="submit" class="mt-3 w-full inline-flex justify-center rounded-xl border border-transparent shadow-md px-6 py-2 bg-emerald-600 text-sm font-bold text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto tracking-widest transition-all">
                        Import Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const fileInput = document.getElementById('excel_file');
    const fileNameDisplay = document.getElementById('file-name-display');
    const dropzone = document.getElementById('file-dropzone');

    function updateFileName(name) {
        fileNameDisplay.textContent = name;
        fileNameDisplay.classList.remove('hidden');
    }

    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            updateFileName(e.target.files[0].name);
        } else {
            fileNameDisplay.classList.add('hidden');
        }
    });

    // Drag and Drop functionality
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropzone.classList.add('border-emerald-500', 'bg-emerald-50');
        dropzone.classList.remove('border-emerald-200', 'bg-emerald-50/30');
    }

    function unhighlight(e) {
        dropzone.classList.remove('border-emerald-500', 'bg-emerald-50');
        dropzone.classList.add('border-emerald-200', 'bg-emerald-50/30');
    }

    dropzone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        let dt = e.dataTransfer;
        let files = dt.files;

        if (files.length > 0) {
            fileInput.files = files;
            updateFileName(files[0].name);
        }
    }
</script>

@include('products.modal_partial')