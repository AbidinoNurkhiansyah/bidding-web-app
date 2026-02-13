@push('scripts')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.tailwindcss.js') }}"></script>

<!-- DataTables Export Extensions (Local) -->
<script src="{{ asset('vendor/datatables/jszip.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/buttons/js/dataTables.buttons.js') }}"></script>
<script src="{{ asset('vendor/datatables/buttons/js/buttons.html5.min.js') }}"></script>
<script>
    (function($) {
        $(document).ready(function() {
            // Initialize DataTable
            const table = $('#myBidsTable').DataTable({
                responsive: true,
                stateSave: false, // Disable state save to avoid conflict with server-side params
                paging: false, // Disable DataTables pagination (Server-side links used)
                info: false, // Disable DataTables info
                language: {
                    search: "",
                    zeroRecords: "<div class='p-8 text-center text-gray-500'>No history found. <a href='{{ route('products.index') }}' class='text-blue-600 hover:underline'>Start Bidding Now</a></div>",
                },
                // Custom DOM: Replace default filter with custom placeholder
                dom: '<"flex flex-row justify-between items-center mb-4 gap-2 flex-wrap"<"#customSearchPlaceholder"><"hidden"B>>rt',
                buttons: [{
                    extend: 'excelHtml5',
                    className: 'buttons-excel', // Class to trigger from external button
                    title: 'My Bidding Activities',
                    filename: function() {
                        var d = new Date();
                        var date = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
                        var time = ('0' + d.getHours()).slice(-2) + '-' + ('0' + d.getMinutes()).slice(-2) + '-' + ('0' + d.getSeconds()).slice(-2);
                        return 'My Bidding Activities - ' + date + '_' + time;
                    },
                    exportOptions: {
                        columns: '.export-col', // Select ALL columns with this class, even hidden ones
                        format: {
                            body: function(data, row, column, node) {
                                // 1. Strip HTML tags
                                let plainText = data;
                                if (typeof data === 'string') {
                                    plainText = data.replace(/<[^>]+>/g, '').trim();
                                }
                                return plainText;
                            }
                        }
                    },
                    customize: function(xlsx) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        $('row c', sheet).attr('s', '51');
                    }
                }],
                columnDefs: [{
                        targets: 'excel-col', // Hide excel columns on web
                        visible: false
                    },
                    {
                        className: "dt-head-center",
                        targets: "_all"
                    }
                ],
                initComplete: function() {
                    // Hide spinner
                    $('#loadingSpinner').addClass('hidden');
                    // Show table
                    $('#tableWrapper').removeClass('hidden');
                    // Fade in table
                    setTimeout(function() {
                        $('#tableWrapper').removeClass('opacity-0');
                    }, 50);

                    // --- SERVER-SIDE SEARCH WITH DEBOUNCE ---
                    let currentSearch = '{{ request("search") }}';
                    let searchHTML = `
                        <div class="dataTables_filter">
                            <input type="search" id="myBidsSearch" class="form-input block w-full sm:w-64 rounded-lg border-gray-300 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 py-1.5 px-3 shadow-sm placeholder-gray-400 text-sm" placeholder="Type to search..." value="${currentSearch}">
                        </div>
                    `;

                    $('#customSearchPlaceholder').html(searchHTML);

                    let searchInput = $('#myBidsSearch');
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

                        window.location.href = url.toString();
                    }

                    // 1. Auto-Trigger on Typing (Debounce 800ms)
                    searchInput.on('input', function() {
                        clearTimeout(debounceTimer);
                        let val = $(this).val();

                        debounceTimer = setTimeout(function() {
                            performSearch(val);
                        }, 800);
                    });

                    // 2. Immediate Trigger on Enter
                    searchInput.on('keydown', function(e) {
                        if (e.key === 'Enter' || e.keyCode === 13) {
                            clearTimeout(debounceTimer);
                            performSearch($(this).val());
                        }
                    });

                    // 3. Auto-Focus Restore Logic
                    if (currentSearch) {
                        setTimeout(function() {
                            searchInput.focus();
                            let val = searchInput.val();
                            searchInput.val('').val(val);
                        }, 100);
                    }
                }
            });

            // Trigger Export via external button (Server-side)
            $('#exportExcelBtn').on('click', function() {
                let params = new URLSearchParams(window.location.search);
                params.set('export', 'excel');
                window.location.href = window.location.pathname + "?" + params.toString();
            });
        });
    })(jQuery);
</script>
@endpush