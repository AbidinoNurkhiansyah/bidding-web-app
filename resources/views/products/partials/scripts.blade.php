@push('scripts')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.tailwindcss.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/jszip.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/buttons/js/dataTables.buttons.js') }}"></script>
<script src="{{ asset('vendor/datatables/buttons/js/buttons.html5.min.js') }}"></script>
<script>
    (function($) {
        $(document).ready(function() {
            // --- Read config from DOM data attributes (no Blade inside JS) ---
            var configEl = document.getElementById('productsConfig');
            var isAdmin = configEl.getAttribute('data-is-admin') === 'true';
            var indexUrl = configEl.getAttribute('data-index-url');
            var exportUrl = configEl.getAttribute('data-export-url');

            var modal = $('#bidModal');
            var modalContent = $('#modalContent');
            var modalSpinner = '<div class="flex flex-col justify-center items-center h-full py-20">' +
                '<div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900 mb-4"></div>' +
                '<p class="text-gray-500 font-medium">Loading product details...</p>' +
                '</div>';

            function closeModal() {
                modal.addClass('hidden');
                modalContent.html(modalSpinner);
            }

            // Clickable Row Handler
            $(document).on('click', '.clickable-row', function(e) {
                if ($(e.target).closest('a, button, .delete-form').length) {
                    return;
                }
                e.preventDefault();
                var url = $(this).data('href');
                modal.removeClass('hidden');
                $.get(url, function(data) {
                    var content = $(data).find('.grid.grid-cols-1.lg\\:grid-cols-3');
                    if (content.length > 0) {
                        modalContent.html(content);
                    } else {
                        modalContent.html('<p class="text-center text-red-500 py-10">Failed to load content.</p>');
                    }
                }).fail(function() {
                    modalContent.html('<p class="text-center text-red-500 py-10">Network error occurred.</p>');
                });
            });

            // Close handlers
            $('#closeModalBtn, #modalBackdrop').on('click', closeModal);
            $('#editModalBackdrop').on('click', function() {
                $('#editProductModal').addClass('hidden');
            });
            $('#createModalBackdrop').on('click', function() {
                $('#createProductModal').addClass('hidden');
            });

            // Edit Button Handler
            $(document).on('click', '.edit-product-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var url = $(this).data('url');
                var currentParams = new URLSearchParams(window.location.search);
                var currentFilter = currentParams.get('filter') || 'active';
                if (currentFilter) {
                    url += (url.indexOf('?') !== -1 ? '&' : '?') + 'filter=' + currentFilter;
                }
                var editModal = $('#editProductModal');
                var editContent = $('#editModalContent');
                editContent.html(modalSpinner.replace('Loading product details...', 'Loading edit form...'));
                editModal.removeClass('hidden');
                $.get(url, function(data) {
                    editContent.html(data);
                }).fail(function() {
                    editContent.html('<p class="text-center text-red-500 py-10">Failed to load form.</p>');
                });
            });

            // Esc key handler
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (!modal.hasClass('hidden')) closeModal();
                    if (!$('#editProductModal').hasClass('hidden')) $('#editProductModal').addClass('hidden');
                    if (!$('#createProductModal').hasClass('hidden')) $('#createProductModal').addClass('hidden');
                }
            });

            // --- Server-Side DataTables Configuration ---
            var columns = [{
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'px-3 py-3 text-center text-gray-500',
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'name',
                    className: 'px-3 py-3'
                },
                {
                    data: 'qty',
                    className: 'px-3 py-3 text-center'
                },
                {
                    data: 'oem',
                    className: 'px-3 py-3 text-center'
                }
            ];

            if (isAdmin) {
                columns.push({
                    data: 'date_created',
                    className: 'px-3 py-3 text-center'
                });
                columns.push({
                    data: 'status',
                    className: 'px-3 py-3 text-center'
                });
            }

            columns.push({
                data: 'bid_amount',
                className: 'px-3 py-3 text-right'
            });

            if (isAdmin) {
                columns.push({
                    data: 'regular_price',
                    className: 'px-3 py-3 text-right'
                });
            }

            columns.push({
                data: 'end_date',
                className: 'px-3 py-3 text-center'
            });

            if (isAdmin) {
                columns.push({
                    data: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'px-3 py-3 text-center',
                    render: function(data, type, row) {
                        return '<div class="flex items-center justify-center gap-2">' +
                            '<a href="#" data-url="' + row.edit_url + '" class="edit-product-btn p-1 text-blue-600 hover:text-blue-800 transition-colors" title="Edit">' +
                            '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">' +
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />' +
                            '</svg>' +
                            '</a>' +
                            '<form action="' + row.duplicate_url + '" method="POST" class="inline duplicate-form">' +
                            '<input type="hidden" name="_token" value="' + row.csrf_token + '">' +
                            '<button type="button" class="duplicate-btn p-1 text-green-600 hover:text-green-800 transition-colors" title="Repeat Bidding">' +
                            '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">' +
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />' +
                            '</svg>' +
                            '</button>' +
                            '</form>' +
                            '<form action="' + row.delete_url + '" method="POST" class="inline delete-form">' +
                            '<input type="hidden" name="_token" value="' + row.csrf_token + '">' +
                            '<input type="hidden" name="_method" value="DELETE">' +
                            '<input type="hidden" name="filter" value="' + (new URLSearchParams(window.location.search).get('filter') || 'active') + '">' +
                            '<button type="button" class="delete-btn p-1 text-red-600 hover:text-red-800 transition-colors" title="Delete">' +
                            '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">' +
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />' +
                            '</svg>' +
                            '</button>' +
                            '</form>' +
                            '</div>';
                    }
                });
            }

            var currentSearchTerm = new URLSearchParams(window.location.search).get('search') || '';
            var currentStatusFilter = '';

            var table = $('#productsTable').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: indexUrl,
                    data: function(d) {
                        var urlParams = new URLSearchParams(window.location.search);
                        d.filter = urlParams.get('filter') || 'active';
                        d.category = urlParams.get('category');
                        d.start_date = urlParams.get('start_date');
                        d.end_date = urlParams.get('end_date');
                        if (!d.search) d.search = {};
                        d.search.value = currentSearchTerm;
                        d.status = currentStatusFilter;
                    }
                },
                columns: columns,
                responsive: true,
                stateSave: false,
                searching: false,
                lengthChange: true,
                lengthMenu: [10, 25, 50, 100],
                pageLength: 10,
                language: {
                    zeroRecords: '<div class="p-4 text-center text-gray-500">No products found</div>',
                    lengthMenu: '<span class="text-sm text-gray-600 font-medium">_MENU_</span>',
                },
                columnDefs: [{
                    className: 'dt-head-center',
                    targets: '_all'
                }],
                dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"<"flex flex-row items-center gap-4"<"w-auto"l><"#customSearchPlaceholder">><"hidden"B>>rt<"flex flex-col md:flex-row justify-between items-center mt-4 px-4 pb-4 gap-4"ip>',
                buttons: [{
                    extend: 'excelHtml5',
                    className: 'hidden',
                    title: 'Bidding Product List',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }],
                createdRow: function(row, data) {
                    $(row).addClass(data.DT_RowClass);
                    $(row).attr('data-href', data.DT_RowAttr['data-href']);
                },
                initComplete: function() {
                    $('#loadingSpinner').addClass('hidden');
                    $('#tableWrapper').removeClass('hidden');
                    setTimeout(function() {
                        $('#tableWrapper').removeClass('opacity-0');
                    }, 50);

                    // --- Search Input (AJAX, no page reload) ---
                    var searchHTML = '<div class="dataTables_filter">' +
                        '<input type="search" id="myServerSearch" class="form-input block w-full sm:w-64 rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-1.5 px-3 shadow-sm placeholder-gray-400 text-sm" placeholder="Type to search..." value="' + currentSearchTerm + '">' +
                        '</div>';
                    $('#customSearchPlaceholder').html(searchHTML);

                    // Style the length menu drop-down
                    $('.dataTables_length select').addClass('rounded-lg border-gray-300 bg-gray-50 py-1.5 pr-8 pl-3 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm').css('min-width', '70px');

                    var searchInput = $('#myServerSearch');
                    var debounceTimer;

                    searchInput.on('input', function() {
                        clearTimeout(debounceTimer);
                        var val = $(this).val();
                        debounceTimer = setTimeout(function() {
                            currentSearchTerm = val;
                            table.ajax.reload(null, true); // reload data, reset to page 1
                        }, 500);
                    });

                    searchInput.on('keydown', function(e) {
                        if (e.key === 'Enter' || e.keyCode === 13) {
                            clearTimeout(debounceTimer);
                            currentSearchTerm = $(this).val();
                            table.ajax.reload(null, true);
                        }
                    });

                    if (currentSearchTerm) {
                        setTimeout(function() {
                            searchInput.focus();
                            var val = searchInput.val();
                            searchInput.val('').val(val);
                        }, 100);
                    }
                }
            });

            // Status Filter Handler (AJAX, no reload)
            $('#statusFilter').on('change', function() {
                currentStatusFilter = $(this).val();
                table.ajax.reload(null, true);
            });

            // Server-side Export
            $('#exportExcelBtn').on('click', function() {
                var params = new URLSearchParams(window.location.search);
                if (currentStatusFilter) params.set('status', currentStatusFilter);
                window.location.href = exportUrl + '?' + params.toString();
            });

            // SweetAlert2 Delete Confirmation
            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    reverseButtons: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // SweetAlert2 Duplicate Confirmation
            $(document).on('click', '.duplicate-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Repeat Bidding?',
                    text: "The new product will be created for a repeated bidding process.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, repeat!',
                    reverseButtons: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    })(jQuery);

    function updateDateRangeFilter(key, value) {
        var url = new URL(window.location.href);
        if (value) {
            url.searchParams.set(key, value);
        } else {
            url.searchParams.delete(key);
        }
        url.searchParams.delete('page');
        window.location.href = url.toString();
    }
</script>
@endpush