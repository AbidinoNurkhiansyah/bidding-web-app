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
            // Use string comparison to avoid IDE syntax errors
            const isAdmin = "{{ Auth::user()->isAdmin() ? 'true' : 'false' }}" === "true";
            const exportUrl = "{{ route('my-bids') }}";

            // Define Columns
            let columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false,
                className: 'px-4 py-3 text-center text-gray-400 font-medium'
            }];

            if (isAdmin) {
                columns.push({
                    data: 'user_name',
                    name: 'user.name',
                    className: 'px-4 py-3 text-blue-600 font-bold'
                });
            }

            columns.push({
                data: 'product_html',
                name: 'product.name',
                className: 'px-4 py-3'
            }, {
                data: 'bid_amount_html',
                name: 'bid_amount',
                className: 'px-4 py-3 text-right'
            }, {
                data: 'date_html',
                name: 'date_created',
                className: 'px-4 py-3 text-center'
            }, {
                data: 'status_html',
                name: 'status',
                className: 'px-4 py-3 text-center'
            });

            // Initialize DataTables
            const table = $('#myBidsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('my-bids') }}",
                    data: function(d) {
                        // Add any custom filters here if needed
                    }
                },
                columns: columns,
                stateSave: false,
                responsive: true,
                order: [
                    [isAdmin ? 4 : 3, 'desc']
                ], // Default sort by Date Created
                language: {
                    processing: '<div class="flex justify-center"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div></div>',
                    emptyTable: "No bids found.",
                    zeroRecords: "No matching bids found.",
                    lengthMenu: '<span class="text-sm text-gray-600 font-medium">_MENU_</span>'
                },
                dom: '<"flex flex-col md:flex-row justify-between items-center mb-4 gap-4"<"w-full md:w-auto"l><"w-full md:w-auto"f>>rt<"flex flex-col md:flex-row justify-between items-center mt-4 gap-4"ip>',
                initComplete: function() {
                    $('#loadingSpinner').addClass('hidden');
                    $('#tableWrapper').removeClass('hidden').removeClass('opacity-0');

                    // Style the search input
                    $('.dataTables_filter input').addClass('rounded-lg border-gray-300 bg-gray-50 px-3 py-1.5 focus:ring-blue-500 focus:border-blue-500 w-full md:w-64');
                    $('.dataTables_length select').addClass('rounded-lg border-gray-300 bg-gray-50 py-1.5 focus:ring-blue-500 focus:border-blue-500');
                }
            });

            // Handle Export Button
            $('#exportExcelBtn').on('click', function(e) {
                e.preventDefault();
                const searchTerm = table.search();
                const url = new URL(exportUrl, window.location.origin);
                url.searchParams.set('export', 'excel');
                if (searchTerm) {
                    url.searchParams.set('search', searchTerm);
                }
                window.location.href = url.toString();
            });

        });
    })(jQuery);
</script>
@endpush