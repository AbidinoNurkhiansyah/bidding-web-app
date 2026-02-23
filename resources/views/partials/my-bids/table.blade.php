<div id="tableWrapper" class="overflow-x-auto relative hidden opacity-0 transition-opacity duration-300">
    <table id="myBidsTable" class="w-full text-sm text-left text-gray-600 border-separate border-spacing-0">
        <thead class="text-xs text-gray-600 uppercase bg-gray-100 tracking-wider">
            <tr>
                <th class="px-4 py-3 font-semibold rounded-tl-lg text-center w-12">No</th>

                @if(Auth::user()->isAdmin())
                <th class="px-4 py-3 font-semibold">User</th>
                @endif

                <th class="px-4 py-3 font-semibold">Product Info</th>
                <th class="px-4 py-3 font-semibold text-right">Bid Amount</th>
                <th class="px-4 py-3 font-semibold text-center">Bid Date</th>
                <th class="px-4 py-3 font-semibold text-center rounded-tr-lg">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 bg-white">
            {{-- DataTables Server-Side --}}
        </tbody>
    </table>
</div>