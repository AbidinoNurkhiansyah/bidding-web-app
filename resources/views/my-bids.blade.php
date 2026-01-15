<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Penawaran Saya') }}
        </h2>
    </x-slot>

    <div class="py-4 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-5 border border-gray-100">
                <div class="mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Aktivitas Bidding</h3>
                    <p class="text-xs text-gray-500 mt-1">Pantau status penawaran yang telah Anda lakukan.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-600 uppercase bg-gray-100 tracking-wider">
                            <tr>
                                <th class="px-4 py-3 font-semibold rounded-tl-lg">Produk</th>
                                <th class="px-4 py-3 font-semibold text-right">Bid Anda</th>
                                <th class="px-4 py-3 font-semibold text-right">Bid Tertinggi Saat Ini</th>
                                <th class="px-4 py-3 font-semibold text-center">Status Waktu</th>
                                <th class="px-4 py-3 font-semibold text-center rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($bids as $bid)
                            @php
                            $product = $bid->product;
                            $highestBid = $product->bids()->max('bid_amount');
                            $isHighest = $bid->bid_amount == $highestBid;
                            $isExpired = \Carbon\Carbon::parse($product->bid_end_datetime)->isPast();
                            @endphp
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-800">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $product->category->name ?? 'Uncategorized' }}</div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="font-bold font-mono {{ $isHighest ? 'text-green-600' : 'text-gray-700' }}">
                                        Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}
                                    </span>
                                    @if($isHighest)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800 border border-green-200">
                                        Leading
                                    </span>
                                    @else
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-red-100 text-red-800 border border-red-200">
                                        Outbid
                                    </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-gray-500">
                                    Rp {{ number_format($highestBid, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($isExpired)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                        Berakhir
                                    </span>
                                    @else
                                    <div class="text-xs font-semibold text-emerald-600">
                                        {{ \Carbon\Carbon::parse($product->bid_end_datetime)->diffForHumans(null, true) }}
                                    </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('products.show', ['product' => $product, 'from' => 'my-bids']) }}" class="text-blue-600 hover:text-blue-800 font-medium underline">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    Anda belum melakukan penawaran apapun. <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline">Mulai Bidding Sekarang</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>