<div class="overflow-x-auto">
    <table id="winProductsTable" class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
                <th class="px-6 py-4 font-bold text-center w-16">No</th>
                @if(Auth::user()->isAdmin())
                <th class="px-6 py-4 font-bold text-center">Winner</th>
                @endif
                <th class="px-6 py-4 font-bold">Description</th>
                <th class="px-6 py-4 font-bold text-center">Product Details</th>
                <th class="px-6 py-4 font-bold text-center">Info</th>
                <th class="px-6 py-4 font-bold text-center">Status</th>
                <!-- Columns for Excel Export (Hidden via DataTables) -->
                <th class="hidden">Product Name</th>
                <th class="hidden">Category</th>
                <th class="hidden">QTY</th>
                <th class="hidden">Quotation No</th>
                <th class="hidden">Unit Price</th>
                <th class="hidden">Total Amount</th>
                <th class="hidden">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-5 text-center text-gray-500 font-medium">
                    {{ $loop->iteration }}
                </td>
                @if(Auth::user()->isAdmin())
                <td class="px-6 py-5 text-center">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        {{ $product->winner->name ?? 'Unknown' }}
                    </span>
                </td>
                @endif
                <td class="px-6 py-5">
                    <div class="font-bold text-gray-900 mb-1">{{ $product->name }}</div>
                    <div class="text-xs text-gray-500 line-clamp-2 leading-relaxed" title="{{ $product->description }}">
                        {{ $product->description ?: 'No description' }}
                    </div>
                </td>
                <td class="px-6 py-5">
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[12px] font-bold">QTY: {{ $product->qty }}</span>
                        </div>
                        <div class="text-[10px] font-medium text-gray-400">
                            Quotation No:
                            @if($product->quotation_no)
                            <a href="{{ asset('quotation/' . $product->quotation_no) }}" target="_blank" class="text-blue-600 hover:underline font-bold transition-colors">
                                {{ $product->quotation_no }}
                            </a>
                            @else
                            <span class="text-gray-600">{{ $product->quotation_no ?: '-' }}</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-5 text-center">
                    <div class="flex flex-col gap-1">
                        <div class="text-xs text-gray-500 font-medium whitespace-nowrap">
                            @php
                            $winnerBid = $product->bids->firstWhere('user_id', $product->id_winner);
                            $winningAmount = $winnerBid ? $winnerBid->bid_amount : ($product->regular_price ?: 0);
                            @endphp
                            Bid: <span class="text-emerald-600 font-bold">Rp {{ number_format($winningAmount, 0, ',', '.') }}</span>
                            @if(!$winnerBid && $winningAmount > 0)
                            <div class="text-[9px] text-amber-500 font-medium italic mt-0.5">(Final Price)</div>
                            @endif
                        </div>
                        <div class="text-[10px] text-gray-400">
                            Total: <span class="font-bold">Rp {{ number_format($winningAmount * ($product->qty ?: 1), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-5 text-center">
                    @if($product->quotation)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        COMPLETE
                    </span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100 shadow-sm animate-pulse">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 102 0V6zm-1 8a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                        </svg>
                        WAITING QUO
                    </span>
                    @endif
                </td>
                <!-- Hidden Export Data -->
                <td class="hidden excel-col">{{ $product->name }}</td>
                <td class="hidden excel-col">{{ $product->category->name ?? '-' }}</td>
                <td class="hidden excel-col">{{ $product->qty }}</td>
                <td class="hidden excel-col">{{ $product->quotation_no ?: '-' }}</td>
                <td class="hidden excel-col">{{ $winningAmount }}</td>
                <td class="hidden excel-col">{{ $winningAmount * $product->qty }}</td>
                <td class="hidden excel-col">{{ $product->quotation ? 'COMPLETE' : 'WAITING' }}</td>
            </tr>
            @empty
            <tr class="no-data">
                <td colspan="{{ Auth::user()->isAdmin() ? '13' : '12' }}" class="px-6 py-20 text-center text-gray-500 italic">
                    <div class="flex flex-col items-center">
                        <div class="p-4 bg-gray-50 rounded-full mb-4">
                            <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 border-none">No Win Products Found</h3>
                        <p class="text-gray-500 mt-1">Items will appear here once you win a bid.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>