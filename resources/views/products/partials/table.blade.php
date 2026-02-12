<div id="tableWrapper" class="overflow-x-auto relative hidden opacity-0 transition-opacity duration-300">
    <table id="productsTable" class="w-full text-xs text-left text-gray-600">
        <thead class="text-[10px] text-gray-600 uppercase bg-gray-100 tracking-wider">
            <tr>
                <th scope="col" class="px-3 py-3 rounded-tl-lg text-center w-8 font-semibold">No</th>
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
            @foreach($products as $product)
            @php
            $bidEnd = \Carbon\Carbon::parse($product->bid_end_datetime);
            $isExpired = $bidEnd->isPast();
            $isEndingSoon = !$isExpired && $bidEnd->diffInHours(now()) < 24;

                // Logic Tampilan Harga:
                if (Auth::user()->isAdmin()) {
                // Admin melihat harga terendah aktual (sekarang disimpan di start_bid)
                $displayPrice = $product->start_bid;

                // Failsafe: Jika 0 tapi ada history bid, ambil bid terendah dari history
                if ($displayPrice == 0 && $product->bids->isNotEmpty()) {
                $displayPrice = $product->bids->min('bid_amount');
                }
                } else { // User Biasa / Supplier: Ambil bid TERAKHIR milik user ini
                $myLatestBid = $product->bids->where('user_id', Auth::id())->sortByDesc('date_created')->first();
                $displayPrice = $myLatestBid ? $myLatestBid->bid_amount : 0;
                }
                @endphp
                <tr data-href="{{ route('products.show', $product) }}" class="clickable-row bg-white hover:bg-gray-50 transition-colors duration-200 cursor-pointer group">
                    <td class="px-3 py-3 text-center text-gray-500">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-3 py-3 text-center">
                        <div class="font-medium text-gray-800 line-clamp-1 max-w-xs mx-auto group-hover:text-blue-600 transition-colors" title="{{ $product->name }}">{{ $product->name }}</div>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">
                            {{ $product->qty ?? '-' }}
                        </span>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">
                            {{ $product->oem ?? '-' }}
                        </span>
                    </td>
                    @if(Auth::user()->isAdmin())
                    <td class="px-3 py-3 text-center">
                        <span class="text-[10px] text-gray-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($product->date_created)->format('d M Y') }}
                        </span>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium 
                            {{ $product->status == 'OK' ? 'bg-green-100 text-green-800' : ($product->status == 'NEW' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ $product->status ?? '-' }}
                        </span>
                    </td>
                    @endif

                    <td class="px-3 py-3 text-center">
                        <span class="font-bold font-mono text-slate-700">
                            {{ number_format($displayPrice, 0, ',', '.') }}
                        </span>
                    </td>
                    @if(Auth::user()->isAdmin())
                    <td class="px-3 py-3 text-center">
                        <span class="font-mono font-bold text-slate-700">
                            {{ number_format($product->regular_price, 0, ',', '.') }}
                        </span>
                    </td>
                    @endif
                    <td class="px-3 py-3 text-center">
                        @if($isExpired)
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                            Ended
                        </span>
                        @else
                        <div class="flex flex-col items-center">
                            @php
                            $diffInHours = now()->diffInHours($bidEnd);
                            @endphp

                            @if($diffInHours < 24)
                                <span class="text-[10px] font-semibold text-rose-600 animate-pulse">
                                {{ $bidEnd->diff(now())->format('%Hh %Im') }}
                                </span>
                                @else
                                <span class="text-[10px] font-semibold text-emerald-600">
                                    {{ (int)now()->diffInDays($bidEnd) }} days
                                </span>
                                @endif
                        </div>
                        @endif
                    </td>
                    @if(Auth::user()->isAdmin())
                    <td class="px-3 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="#" data-url="{{ route('products.edit', $product) }}" class="edit-product-btn p-1 text-blue-600 hover:text-blue-800 transition-colors" title="Edit">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="delete-btn p-1 text-red-600 hover:text-red-800 transition-colors" title="Delete">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                    </td>

                </tr>
                @endforeach
        </tbody>
    </table>
</div>