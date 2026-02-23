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
        // Safe variable access
        const isAdmin = "{{ Auth::user()->isAdmin() ? 'true' : 'false' }}" === "true";
        const viewType = "{{ $viewType ?? 'open' }}";

        let columns = [{
            data: 'date_html',
            name: 'date_created',
            className: 'px-6 py-4 text-center w-32'
        }];

        if (isAdmin) {
            columns.push({
                data: 'user_html',
                name: 'user.name',
                className: 'px-6 py-4'
            });
        }

        columns.push({
            data: 'kode_html',
            name: 'user.kode',
            className: 'px-6 py-4 text-center'
        }, {
            data: 'quo_html',
            name: 'quotation_no',
            className: 'px-6 py-4'
        }, {
            data: 'status_html',
            name: 'status',
            className: 'px-6 py-4 text-center'
        }, {
            data: 'po_html',
            name: 'po_no',
            className: 'px-6 py-4 text-center'
        }, {
            data: 'action_html',
            name: 'action',
            orderable: false,
            searchable: false,
            className: 'px-6 py-4 text-center w-24'
        });

        const table = $('#quotationsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('quotations.index') }}",
                data: function(d) {
                    d.filter = viewType;
                }
            },
            columns: columns,
            responsive: true,
            order: [
                [0, 'desc']
            ],
            language: {
                search: "",
                searchPlaceholder: "Search quotations...",
                lengthMenu: "_MENU_",
                info: "Page _PAGE_ of _PAGES_ (_TOTAL_ data)",
                zeroRecords: `<div class="flex flex-col items-center justify-center py-10">
                    <div class="p-4 bg-gray-50 rounded-full mb-4">
                        <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">No Quotations Found</h3>
                    <p class="text-gray-500 mt-1">No documents found in this category.</p>
                </div>`,
                processing: '<div class="flex justify-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>'
            },
            dom: '<"flex flex-col md:flex-row justify-between items-center mb-4 gap-4"<"w-full md:w-auto"l><"w-full md:w-auto"f>>rt<"flex flex-col md:flex-row justify-between items-center mt-4 gap-4"ip>',
            buttons: [{
                extend: 'excelHtml5',
                className: 'hidden',
                title: 'Quotation List',
                exportOptions: {
                    columns: ':visible'
                }
            }],
            initComplete: function() {
                $('.dataTables_filter input').addClass('form-input block w-full sm:w-64 rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-2 px-3 shadow-sm');
                $('.dataTables_length select').addClass('form-select rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-2 pl-3 pr-10 shadow-sm');
            }
        });

        // Export Button (Server-Side using Maatwebsite/Excel)
        $('#exportExcelBtn').on('click', function() {
            var search = table.search();
            var url = "{{ route('quotations.export') }}?filter=" + viewType;
            if (search) {
                url += "&search=" + encodeURIComponent(search);
            }
            window.location.href = url;
        });

        // Edit Button Delegation
        $('#quotationsTable').on('click', '.edit-btn', function() {
            let data = $(this).data();

            // Ensure productIds is array
            if (typeof data.productIds === 'string') {
                try {
                    data.productIds = JSON.parse(data.productIds);
                } catch (e) {
                    data.productIds = [];
                }
            }

            // Open Modal via Alpine
            window.dispatchEvent(new CustomEvent('open-modal', {
                detail: 'edit-quotation'
            }));

            // Pass Data
            // Small delay to ensure modal logic initializes if needed, though usually instant.
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('set-edit-data', {
                    detail: data
                }));
            }, 100);
        });

        // Delete Button Delegation
        $('#quotationsTable').on('click', '.delete-btn', function(e) {
            e.preventDefault();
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

    })(jQuery);
</script>
@endpush