<div class="flex justify-between items-center mb-4">
    <div>
        <h3 class="text-xl font-bold text-gray-800">{{ __('Bidding Product List') }}</h3>
        <p class="text-xs text-gray-500 mt-1">{{ __('Find and win the best offer today.') }}</p>
    </div>
    <div class="flex items-center gap-2">
        @if(Auth::user()->isAdmin())
        <div class="flex items-center bg-white rounded-xl border border-gray-200 px-2 shadow-sm">
            <span class="text-[10px] uppercase font-bold text-gray-400 mr-2">Date:</span>
            <input type="date"
                value="{{ request('start_date') }}"
                onchange="updateDateRangeFilter('start_date', this.value)"
                class="border-none text-[10px] font-bold text-gray-600 focus:ring-0 p-1 w-24 bg-transparent">
            <span class="text-gray-300 mx-1">-</span>
            <input type="date"
                value="{{ request('end_date') }}"
                onchange="updateDateRangeFilter('end_date', this.value)"
                class="border-none text-[10px] font-bold text-gray-600 focus:ring-0 p-1 w-24 bg-transparent">
        </div>
        @endif

        @if(Auth::user()->isAdmin())
        <div class="flex items-center bg-white rounded-xl border border-gray-200 px-2 shadow-sm">
            <span class="text-[10px] uppercase font-bold text-gray-400 mr-2">Status:</span>
            <select id="statusFilter" class="border-none text-[10px] font-bold text-gray-600 focus:ring-0 p-1 bg-transparent cursor-pointer">
                <option value="">All</option>
                <option value="NEW">NEW</option>
                <option value="OK">OK</option>
                <option value="NG">NG</option>
            </select>
        </div>
        @endif

        @if(Auth::user()->isAdmin())
        <!-- Admin Filters -->
        <div class="flex bg-gray-100 p-1 rounded-xl">
            <a href="{{ route('products.index', ['filter' => 'all']) }}"
                class="px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all {{ request('filter') === 'all' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                All
            </a>
            <a href="{{ route('products.index', ['filter' => 'new']) }}"
                class="px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all {{ (request('filter') === 'new' || !request('filter')) ? 'bg-white text-emerald-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                Open
            </a>
            <a href="{{ route('products.index', ['filter' => 'finish']) }}"
                class="px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all {{ request('filter') === 'finish' ? 'bg-white text-rose-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                Finish
            </a>
        </div>
        @endif

        <div class="flex gap-4">
            @if(Auth::user()->isAdmin())
            <a href="#" onclick="document.getElementById('createProductModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-xl font-bold text-xs text-white tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg shadow-blue-100">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Product
            </a>
            <button onclick="document.getElementById('importProductModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-emerald-50 border-2 border-emerald-500 rounded-xl font-bold text-xs text-emerald-600 tracking-widest hover:bg-emerald-100 active:bg-emerald-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm shadow-emerald-100">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V10m0 0l-3 3m3-3l3 3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Import Excel
            </button>
            @endif
            <button id="exportExcelBtn" style="background-color: #10b981;" class="inline-flex items-center px-4 py-2 border border-transparent rounded-xl font-bold text-xs text-white tracking-widest hover:opacity-90 active:scale-95 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition all duration-150 shadow-lg shadow-green-100">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export Excel
            </button>
        </div>
    </div>
</div>