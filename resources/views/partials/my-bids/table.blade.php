<div id="tableWrapper" class="overflow-x-auto relative hidden opacity-0 transition-opacity duration-300">
    <table id="myBidsTable" class="w-full text-sm text-left text-gray-600">
        <thead class="text-xs text-gray-600 uppercase bg-gray-100 tracking-wider">
            <tr>
                <th class="px-4 py-3 font-semibold rounded-tl-lg text-center w-12 export-col">No</th>
                @if(Auth::user()->isAdmin())
                <th class="px-4 py-3 font-semibold text-center export-col">User</th>
                @endif
                <th class="px-4 py-3 font-semibold text-center">Product</th>
                <th class="px-4 py-3 font-semibold text-center">Your Bid</th>
                <th class="px-4 py-3 font-semibold text-center">Bid Date</th>
                <!-- Excel Columns (Hidden on Web) -->
                <th class="excel-col export-col">Product Name</th>
                <th class="excel-col export-col">Category</th>
                <th class="excel-col export-col">Bidding Amount</th>
                <th class="excel-col export-col">Bid Date</th>
                <th class="excel-col export-col">Status</th>
                <!-- Final Web/Excel Column -->
                <th class="px-4 py-3 font-semibold text-center">Time Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($bids as $bid)
            @php
            $product = $bid->product;
            if (!$product) continue;

            // Real lowest bid (Winning bid) used for status check
            $realLowestBid = $product->start_bid;

            // Status logic: Winning if user's bid == real lowest bid
            // If admin, we should check across all bids. If regular user, check their bids.
            // But 'start_bid' is the current leading bid.
            $isLeading = $bid->bid_amount == $realLowestBid;
            $isExpired = \Carbon\Carbon::parse($product->bid_end_datetime)->isPast();
            @endphp
            <tr class="bg-white hover:bg-gray-50 transition-colors group">
                <td class="px-4 py-3 text-center text-gray-400 font-medium">
                    {{ $loop->iteration }}
                </td>
                @if(Auth::user()->isAdmin())
                <td class="px-4 py-3 text-center text-xs font-bold text-blue-600">
                    {{ $bid->user->name ?? 'Unknown' }}
                </td>
                @endif
                <!-- Web Columns -->
                <td class="px-4 py-3 text-center">
                    <div class="font-bold text-gray-800">{{ $product->name }}</div>
                    <div class="text-xs text-gray-500 mt-1">{{ $product->category->name ?? 'Uncategorized' }}</div>
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="font-bold font-mono {{ $isLeading ? 'text-green-600' : 'text-gray-700' }}">
                        Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}
                    </span> <br>
                    @if(!$isExpired)
                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-100">
                        Bidding
                    </span>
                    @elseif($isLeading)
                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800 border border-green-200">
                        Winner
                    </span>
                    @endif
                </td>
                <td class="px-4 py-3 text-center">
                    <div class="text-xs text-gray-600 font-medium">
                        {{ \Carbon\Carbon::parse($bid->date_created)->format('d M Y') }}
                    </div>
                    <div class="text-[10px] text-gray-400">
                        {{ \Carbon\Carbon::parse($bid->date_created)->format('H:i') }}
                    </div>
                </td>
                <!-- Columns for Excel (Hidden via DataTables) -->
                <td>{{ $product->name }}</td>
                <td>{{ $product->description ?? $product->category->name ?? '-' }}</td>
                <td>Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($bid->date_created)->format('d M Y H:i') }}</td>
                <td>{{ strtoupper($isExpired ? ($isLeading ? 'Winner' : 'Ended') : 'Bidding') }}</td>
                <!-- Final Web/Excel Column -->
                <td class="px-4 py-3 text-center">
                    @if($isExpired)
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                        Ended
                    </span>
                    @else
                    <div class="text-xs font-semibold text-emerald-600">
                        {{ \Carbon\Carbon::parse($product->bid_end_datetime)->diffForHumans(null, true) }}
                    </div>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>