<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>
            @if(request('from') === 'my-bids')
            <a href="{{ route('my-bids') }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline flex items-center transition-colors">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Riwayat
            </a>
            @else
            <a href="{{ route('products.index') }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline flex items-center transition-colors">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Product Description & Details (Now without image) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <!-- Product Info Header -->
                        <div class="border-b border-gray-100 pb-6 mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                            <div class="flex flex-wrap gap-2 text-sm">
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full font-medium border border-blue-100">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full font-medium border border-gray-200">
                                    ID: {{ $product->id }}
                                </span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-8">
                            <h4 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi Produk</h4>
                            <div class="prose max-w-none text-gray-600 leading-relaxed bg-gray-50 p-6 rounded-xl border border-gray-100">
                                {{ $product->description }}
                            </div>
                        </div>

                        <!-- Technical Details Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-white p-4 rounded-lg border border-gray-100 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Status Barang</p>
                                <p class="font-bold text-gray-800">{{ $product->status }}</p>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-100 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Ketersediaan</p>
                                <p class="font-bold text-gray-800">{{ $product->qty }} {{ $product->oem }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bidding History -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Riwayat Penawaran</h3>
                            <span class="text-xs text-gray-500 font-medium bg-gray-100 px-2 py-1 rounded">
                                {{ $product->bids->count() }} Penawar
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b border-gray-100">
                                        <th class="pb-3 text-sm font-semibold text-gray-600 pl-2">User</th>
                                        <th class="pb-3 text-sm font-semibold text-gray-600 text-right">Jumlah Bid</th>
                                        <th class="pb-3 text-sm font-semibold text-gray-600 text-right pr-2">Waktu</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    @forelse($product->bids()->orderBy('bid_amount', 'desc')->get() as $bid)
                                    <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors">
                                        <td class="py-3 pl-2 text-gray-900 font-medium">
                                            {{ $bid->user->name }}
                                            @if($loop->first)
                                            <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-700 border border-green-200 uppercase tracking-wide">Tertinggi</span>
                                            @endif
                                        </td>
                                        <td class="py-3 text-right font-mono font-bold text-gray-800">
                                            Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 pr-2 text-right text-gray-500">
                                            {{ $bid->date_created->diffForHumans() }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="py-8 text-center text-gray-400 italic bg-gray-50 rounded-lg mt-2">
                                            Belum ada penawaran untuk produk ini. Jadilah yang pertama!
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bidding Panel sticky -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl p-6 border border-gray-200 sticky top-6">
                        <div class="mb-6 pb-6 border-b border-gray-100">
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">Waktu Tersisa</p>
                            @if(\Carbon\Carbon::parse($product->bid_end_datetime)->isPast())
                            <div class="flex items-center text-red-600 text-xl font-black bg-red-50 p-3 rounded-lg border border-red-100">
                                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>LELANG BERAKHIR</span>
                            </div>
                            @else
                            <div class="flex items-center text-emerald-600 text-xl font-black bg-emerald-50 p-3 rounded-lg border border-emerald-100">
                                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ \Carbon\Carbon::parse($product->bid_end_datetime)->diffForHumans(null, true) }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-2 text-center">Berakhir pada: {{ \Carbon\Carbon::parse($product->bid_end_datetime)->format('d M Y, H:i') }}</p>
                            @endif
                        </div>

                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between items-center p-3 rounded-lg border border-gray-100 shadow-sm">
                                <span class="text-gray-500 text-sm font-medium">Harga Awal</span>
                                <span class="font-bold text-gray-700 font-mono">Rp {{ number_format($product->start_bid, 0, ',', '.') }}</span>
                            </div>

                            <div class="p-4 bg-gray-900 rounded-xl text-center shadow-lg relative overflow-hidden group">
                                <div class="absolute inset-0 bg-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                                <span class="text-gray-400 text-xs font-bold uppercase tracking-wider block mb-1">Penawaran Tertinggi</span>
                                <span class="text-3xl font-black text-white italic font-mono tracking-tight">
                                    Rp {{ number_format($current_bid, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Bidding Form -->
                        @if(!\Carbon\Carbon::parse($product->bid_end_datetime)->isPast())
                        @auth
                        <form action="{{ route('products.bid', $product) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="bid_amount" class="block text-sm font-bold text-gray-700 mb-2">Masukan Jumlah Bid</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-lg font-bold">Rp</span>
                                    </div>
                                    <input type="number" name="bid_amount" id="bid_amount" min="{{ $current_bid + 1 }}" required
                                        class="focus:ring-gray-900 focus:border-gray-900 block w-full pl-12 pr-4 py-3 sm:text-lg border-gray-300 rounded-xl font-mono font-bold text-gray-900 bg-white"
                                        placeholder="{{ $current_bid + 1 }}">
                                </div>
                                <p class="mt-2 text-xs text-gray-500 font-medium">Minimum Bid: <span class="font-bold text-gray-800">Rp {{ number_format($current_bid + 1, 0, ',', '.') }}</span></p>
                            </div>

                            <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 text-lg flex items-center justify-center">
                                <span>Kirim Penawaran</span>
                                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </button>
                        </form>
                        @else
                        <div class="bg-gray-100 p-4 rounded-xl border border-gray-200 text-center">
                            <p class="text-gray-600 text-sm">
                                Silakan <a href="{{ route('login') }}" class="font-bold text-blue-600 underline">Login</a> untuk ikut lelang.
                            </p>
                        </div>
                        @endauth
                        @else
                        <button disabled class="w-full bg-gray-200 text-gray-400 font-bold py-4 rounded-xl cursor-not-allowed text-lg border border-gray-300">
                            Lelang Berakhir
                        </button>
                        @endif

                        @if(session('success'))
                        <div class="mt-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm font-bold shadow-sm flex items-start">
                            <svg class="w-5 h-5 mr-2 text-green-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ session('success') }}
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="mt-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-sm font-bold shadow-sm flex items-start">
                            <svg class="w-5 h-5 mr-2 text-red-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ session('error') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>