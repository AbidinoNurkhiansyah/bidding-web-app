<div id="productsConfig" class="hidden"
    data-is-admin="{{ Auth::user() && Auth::user()->isAdmin() ? 'true' : 'false' }}"
    data-index-url="{{ route('products.index') }}"
    data-export-url="{{ route('products.export') }}"></div>
<div id="tableWrapper" class="overflow-x-auto relative hidden opacity-0 transition-opacity duration-300">
    <table id="productsTable" class="w-full text-xs text-left text-gray-600">
        <thead class="text-[10px] text-gray-600 uppercase bg-gray-100 tracking-wider">
            <tr>
                <th scope="col" class="px-3 py-3 text-center w-8 font-semibold">No</th>
                <th scope="col" class="px-3 py-3 text-center font-semibold">Product Name</th>
                <th scope="col" class="px-3 py-3 text-center font-semibold">Qty</th>
                <th scope="col" class="px-3 py-3 text-center font-semibold">OEM</th>

                @if(Auth::user()->isAdmin())
                <th scope="col" class="px-3 py-3 text-center font-semibold">Date Created</th>
                <th scope="col" class="px-3 py-3 text-center font-semibold">Status</th>
                @endif

                <th scope="col" class="px-3 py-3 text-center font-semibold">
                    @if(Auth::user()->isAdmin())
                    current bid
                    @else
                    your bid
                    @endif
                </th>
                @if(Auth::user()->isAdmin())
                <th scope="col" class="px-3 py-3 text-center font-semibold">Regular Price</th>
                @endif
                <th scope="col" class="px-3 py-3 text-center font-semibold">end date</th>

                @if(Auth::user()->isAdmin())
                <th scope="col" class="px-3 py-3 text-center font-semibold no-export">Action</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            {{-- DataTables will populate this --}}
        </tbody>
    </table>
</div>