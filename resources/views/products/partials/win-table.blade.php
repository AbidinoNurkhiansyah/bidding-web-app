<div class="overflow-x-auto">
    <table id="tblWinProducts" class="w-full text-sm text-left border-collapse">
        <thead class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
            <tr>
                <th class="px-6 py-4 font-bold text-center w-16">No</th>
                @if(Auth::user()->isAdmin())
                <th class="px-6 py-4 font-bold">Winner</th>
                @endif
                <th class="px-6 py-4 font-bold">Description</th>
                <th class="px-6 py-4 font-bold text-center">Details</th>
                <th class="px-6 py-4 font-bold text-right">Price Info</th>
                <th class="px-6 py-4 font-bold text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            {{-- Server Side --}}
        </tbody>
    </table>
</div>