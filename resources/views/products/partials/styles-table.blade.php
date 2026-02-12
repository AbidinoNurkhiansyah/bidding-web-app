@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.tailwindcss.css') }}">
<style>
    /* Custom styling to overrides some DataTables defaults for a premium look */
    .dataTables_wrapper .dataTables_length select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        min-width: 4rem;
        border-radius: 0.5rem;
        border-color: #e5e7eb;
    }

    .dataTables_wrapper .dataTables_filter input {
        border-radius: 0.5rem;
        border-color: #e5e7eb;
        padding-left: 1rem;
    }

    table.dataTable thead th {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e5e7eb !important;
    }

    table.dataTable tbody td {
        padding-top: 0.6rem;
        padding-bottom: 0.6rem;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    /* Hide the ugly default sort icons and use something custom if needed, or stick to default but clean it up */
    table.dataTable thead .sorting:before,
    table.dataTable thead .sorting_asc:before,
    table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_desc:after {
        bottom: 0.5rem;
        opacity: 0.4;
    }

    /* Aggressive vertical compression for modals on mobile */
    @media (max-width: 1024px) {

        #editModalContent .p-6,
        #editModalContent .sm\:p-6,
        #modalContent .p-6,
        #modalContent .sm\:p-6 {
            padding: 0.75rem 1rem !important;
        }

        #editModalContent .space-y-4> :not([hidden])~ :not([hidden]),
        #modalContent .space-y-4> :not([hidden])~ :not([hidden]) {
            margin-top: 0.5rem !important;
        }

        #editModalContent .text-sm,
        #modalContent .text-sm {
            font-size: 0.75rem !important;
        }

        #editModalContent input,
        #editModalContent select,
        #editModalContent textarea,
        #modalContent input,
        #modalContent select,
        #modalContent textarea {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
            font-size: 0.8rem !important;
        }

        #editModalContent h3.text-2xl,
        #modalContent h3.text-2xl {
            font-size: 1.1rem !important;
            line-height: 1.2 !important;
        }
    }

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
</style>
@endpush