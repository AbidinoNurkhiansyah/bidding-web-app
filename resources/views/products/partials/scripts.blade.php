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
                stateSave: false, // DISABLE State Save
                searching: false, // DISABLE Client-Side Searching to avoid any conflict
                paging: false,
                info: false,
                language: {
                    zeroRecords: "<div class='p-4 text-center text-gray-500'>No products found on this page</div>",
                },
                columnDefs: [{
                    className: "dt-head-center",
                    targets: "_all"
                }],
                // Custom DOM: We replace 'f' (filter) with our own id #customSearchPlaceholder
                dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"<"#customSearchPlaceholder"><"hidden"B>>rt',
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
                initComplete: function() {
                    // Hide spinner
                    $('#loadingSpinner').addClass('hidden');
                    // Show table wrapper
                    $('#tableWrapper').removeClass('hidden');
                    // Fade in table
                    setTimeout(function() {
                        $('#tableWrapper').removeClass('opacity-0');
                    }, 50);

                    // --- SERVER-SIDE SEARCH WITH DEBOUNCE (NO ENTER NEEDED) ---
                    // We inject the EXACT HTML structure that looks like DataTables filter into our custom placeholder.
                    let currentSearch = '{{ request("search") }}';
                    let searchHTML = `
                        <div class="dataTables_filter">
                            <input type="search" id="myServerSearch" class="form-input block w-full sm:w-64 rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-1.5 px-3 shadow-sm placeholder-gray-400 text-sm" placeholder="Type to search..." value="${currentSearch}">
                        </div>
                    `;

                    $('#customSearchPlaceholder').html(searchHTML);

                    let searchInput = $('#myServerSearch');
                    let debounceTimer;

                    // Function to redirect/reload page
                    function performSearch(val) {
                        let url = new URL(window.location.href);

                        if (val) {
                            url.searchParams.set('search', val);
                            url.searchParams.delete('page'); // Reset to page 1
                        } else {
                            url.searchParams.delete('search');
                        }

                        // Preserve active filter
                        const currentParams = new URLSearchParams(window.location.search);
                        const currentFilter = currentParams.get('filter');
                        if (currentFilter) {
                            url.searchParams.set('filter', currentFilter);
                        }

                        window.location.href = url.toString();
                    }

                    // 1. Auto-Trigger on Typing (Debounce 800ms)
                    searchInput.on('input', function() {
                        clearTimeout(debounceTimer);
                        let val = $(this).val();

                        debounceTimer = setTimeout(function() {
                            performSearch(val);
                        }, 800); // Wait 0.8s after typing stops
                    });

                    // 2. Immediate Trigger on Enter
                    searchInput.on('keydown', function(e) {
                        if (e.key === 'Enter' || e.keyCode === 13) {
                            clearTimeout(debounceTimer); // Cancel pending timer
                            performSearch($(this).val());
                        }
                    });


                    // 3. Auto-Focus Restore Logic
                    // If we just reloaded with a search term, put focus back in the box
                    if (currentSearch) {
                        setTimeout(function() {
                            searchInput.focus();
                            // Move cursor to end
                            let val = searchInput.val();
                            searchInput.val('').val(val);
                        }, 100);
                    }
                }
            });


            // Server-side Export (All Data)
            $('#exportExcelBtn').on('click', function() {
                let params = new URLSearchParams(window.location.search);
                window.location.href = "{{ route('products.export') }}?" + params.toString();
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