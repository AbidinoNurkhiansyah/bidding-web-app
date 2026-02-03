<div class="overflow-x-auto">
    <table id="tblWinProducts" class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
                <th class="px-6 py-4 font-bold text-center w-16 no-export">No</th>
                @if(Auth::user()->isAdmin())
                <th class="px-6 py-4 font-bold text-center no-export">Winner</th>
                @endif
                <th class="px-6 py-4 font-bold no-export">Description</th>
                <th class="px-6 py-4 font-bold text-center no-export">Details</th>
                <th class="px-6 py-4 font-bold text-center no-export">Price Info</th>
                <th class="px-6 py-4 font-bold text-center no-export">Status</th>
                <!-- Hidden Export Columns -->
                <th class="export-col hidden">No</th>
                @if(Auth::user()->isAdmin())
                <th class="export-col hidden">Winner</th>
                @endif
                <th class="export-col hidden">Product Name</th>
                <th class="export-col hidden">Category</th>
                <th class="export-col hidden">QTY</th>
                <th class="export-col hidden">Quotation No</th>
                <th class="export-col hidden">Unit Price</th>
                <th class="export-col hidden">Total Amount</th>
                <th class="export-col hidden">Status Text</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($products as $product)
            @php
            $winnerBid = $product->bids->firstWhere('user_id', $product->id_winner);
            $winningAmount = $winnerBid ? $winnerBid->bid_amount : ($product->regular_price ?: 0);
            @endphp
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-5 text-center text-gray-500 no-export">{{ $loop->iteration }}</td>
                @if(Auth::user()->isAdmin())
                <td class="px-6 py-5 text-center no-export">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        {{ $product->winner->name ?? '-' }}
                    </span>
                </td>
                @endif
                <td class="px-6 py-5 no-export">
                    <div class="font-bold text-gray-900 mb-1">{{ $product->name }}</div>
                    <div class="text-xs text-gray-500 line-clamp-2">{{ $product->description ?: '-' }}</div>
                </td>
                <td class="px-6 py-5 text-center no-export">
                    <div class="flex flex-col items-center gap-1.5">
                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[12px] font-bold">QTY: {{ $product->qty }}</span>
                        <div class="text-[10px] font-medium text-gray-400">
                            @if($product->quotation_no)
                            <a href="{{ asset('quotation/' . $product->quotation_no) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline font-bold transition-all">
                                {{ $product->quotation_no }}
                            </a>
                            @else
                            <span class="text-gray-400">No Quotation</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-5 text-center no-export">
                    <div class="text-xs font-bold text-emerald-600">Rp {{ number_format($winningAmount, 0, ',', '.') }}</div>
                    <div class="text-[10px] text-gray-400">Total: Rp {{ number_format($winningAmount * ($product->qty ?: 1), 0, ',', '.') }}</div>
                </td>
                <td class="px-6 py-5 text-center no-export">
                    @if($product->quotation_no && $product->quotation_no != '')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm">
                        COMPLETE
                    </span>
                    @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100 shadow-sm animate-pulse">
                        WAITING QUO
                    </span>
                    @endif
                </td>
                <!-- Export Data -->
                <td class="export-col hidden">{{ $loop->iteration }}</td>
                @if(Auth::user()->isAdmin())
                <td class="export-col hidden">{{ $product->winner->name ?? '-' }}</td>
                @endif
                <td class="export-col hidden">{{ $product->name }}</td>
                <td class="export-col hidden">{{ $product->category->name ?? '-' }}</td>
                <td class="export-col hidden">{{ $product->qty }}</td>
                <td class="export-col hidden">{{ $product->quotation_no ?: '-' }}</td>
                <td class="export-col hidden">{{ $winningAmount }}</td>
                <td class="export-col hidden">{{ $winningAmount * $product->qty }}</td>
                <td class="export-col hidden">{{ ($product->quotation_no && $product->quotation_no != '') ? 'COMPLETE' : 'WAITING' }}</td>
            </tr>
            @empty
            @endforelse
        </tbody>
    </table>
</div>