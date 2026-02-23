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
        const isAdmin = "{{ Auth::user()->isAdmin() ? 'true' : 'false' }}" === "true";
        const currentStatus = "{{ $status ?? 'waiting' }}";

        let columns = [{
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false,
            className: 'px-6 py-5 text-center text-gray-500'
        }];

        if (isAdmin) {
            columns.push({
                data: 'winner_html',
                name: 'winner.name',
                className: 'px-6 py-5'
            });
        }

        columns.push({
            data: 'description_html',
            name: 'name',
            className: 'px-6 py-5'
        }, {
            data: 'details_html',
            name: 'qty',
            className: 'px-6 py-5 text-center'
        }, {
            data: 'price_html',
            name: 'regular_price',
            className: 'px-6 py-5 text-right'
        }, {
            data: 'status_html',
            name: 'status',
            className: 'px-6 py-5 text-center'
        });

        const table = $('#tblWinProducts').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('win-products') }}",
                data: function(d) {
                    d.status_filter = currentStatus;
                }
            },
            columns: columns,
            responsive: true,
            order: [
                [0, 'asc']
            ], // Sort by No/Date (default query logic)
            language: {
                processing: '<div class="flex justify-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>',
                emptyTable: "No products found.",
                zeroRecords: "No matching products found.",
                lengthMenu: '<span class="text-sm text-gray-600 font-medium">_MENU_</span>'
            },
            dom: '<"flex flex-col md:flex-row justify-between items-center mb-4 gap-4"<"w-full md:w-auto"l><"w-full md:w-auto"f>>rt<"flex flex-col md:flex-row justify-between items-center mt-4 gap-4"ip>',
            buttons: [{
                extend: 'excelHtml5',
                className: 'hidden',
                title: 'Win Product List',
                exportOptions: {
                    columns: ':visible' // Simple export for visible columns
                }
            }],
            initComplete: function() {
                // Style inputs
                $('.dataTables_filter input').addClass('rounded-lg border-gray-300 bg-gray-50 px-3 py-1.5 focus:ring-blue-500 focus:border-blue-500 w-full md:w-64');
                $('.dataTables_length select').addClass('rounded-lg border-gray-300 bg-gray-50 py-1.5 focus:ring-blue-500 focus:border-blue-500');
            }
        });

        // Export Button (Server-Side using Maatwebsite/Excel)
        $('#exportExcelBtn').on('click', function() {
            var search = table.search();
            var url = "{{ route('win-products.export') }}?status=" + currentStatus;
            if (search) {
                url += "&search=" + encodeURIComponent(search);
            }
            window.location.href = url;
        });
    })(jQuery);
</script>
@endpush