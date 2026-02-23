<div class="overflow-x-auto p-4">
    <table id="quotationsTable" class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
                <th class="px-6 py-4 font-bold text-center w-32">Date</th>
                @if(Auth::user()->isAdmin())
                <th class="px-6 py-4 font-bold">User</th>
                @endif
                <th class="px-6 py-4 font-bold text-center">Kode</th>
                <th class="px-6 py-4 font-bold">Quotation No</th>
                <th class="px-6 py-4 font-bold text-center">Status</th>
                <th class="px-6 py-4 font-bold text-center">PO No</th>
                <th class="px-6 py-4 font-bold text-center w-24">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            {{-- Server Side --}}
        </tbody>
    </table>
</div>