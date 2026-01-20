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
                Back to History
            </a>
            @else
            <a href="{{ route('products.index') }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline flex items-center transition-colors">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to List
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Product Description & Details (Now without image) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <!-- Product Info Header -->
                        <div class="border-b border-gray-100 pb-6 mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                            <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full font-medium border border-blue-100">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>
                        </div>

                        <!-- Description -->
                        <div class="mb-8">
                            <h4 class="text-lg font-semibold text-gray-800 mb-3">Maker</h4>
                            <div class="prose max-w-none text-gray-600 leading-relaxed bg-gray-50 p-6 rounded-xl border border-gray-100">
                                {{ $product->description }}
                            </div>
                        </div>

                        <!-- Technical Details Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if(Auth::check() && Auth::user()->isAdmin())
                            <div class="bg-white p-4 rounded-lg border border-gray-100 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Product Status</p>
                                <p class="font-bold text-gray-800">{{ $product->status }}</p>
                            </div>
                            @endif
                            <div class="bg-white p-4 rounded-lg border border-gray-100 shadow-sm">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">QTY</p>
                                <p class="font-bold text-gray-800">{{ $product->qty }} {{ $product->oem }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bidding History -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Bidding History</h3>

                        <div class="overflow-x-auto max-h-[300px] overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b border-gray-100">
                                        <th class="pb-3 text-sm font-semibold text-gray-600 pl-2">User</th>
                                        <th class="pb-3 text-sm font-semibold text-gray-600 text-right">Bid Amount</th>
                                        <th class="pb-3 text-sm font-semibold text-gray-600 text-right pr-2">Time</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    @php
                                    $bidsQuery = $product->bids()->orderBy('bid_amount', 'asc');

                                    // Jika bukan Admin, hanya tampilkan bid milik user yang sedang login
                                    if(Auth::check() && !Auth::user()->isAdmin()) {
                                    $bidsQuery->where('user_id', Auth::id());
                                    }

                                    $visibleBids = $bidsQuery->get();
                                    @endphp

                                    @forelse($visibleBids as $bid)
                                    <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-colors">
                                        <td class="py-3 pl-2 text-gray-900 font-medium">
                                            {{ $bid->user->name }}
                                            <!-- @if($loop->first)
                                            <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-700 border border-green-200 uppercase tracking-wide">Terendah</span>
                                            @endif -->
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
                                            Start bidding for this product.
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
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2">time remaining</p>
                            @if(\Carbon\Carbon::parse($product->bid_end_datetime)->isPast())
                            <div class="flex items-center text-red-600 text-xl font-black bg-red-50 p-3 rounded-lg border border-red-100">
                                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Bidding Ended</span>
                            </div>
                            @else
                            <div class="flex items-center text-emerald-600 text-xl font-black bg-emerald-50 p-3 rounded-lg border border-emerald-100">
                                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ \Carbon\Carbon::parse($product->bid_end_datetime)->diffForHumans(null, true) }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mt-2 text-center">End at: {{ \Carbon\Carbon::parse($product->bid_end_datetime)->format('d M Y, H:i') }}</p>
                            @endif
                        </div>

                        <!-- Bidding Form -->
                        @if(!\Carbon\Carbon::parse($product->bid_end_datetime)->isPast())
                        @auth
                        <form action="{{ route('products.bid', $product) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="bid_amount" class="block text-sm font-bold text-gray-700 mb-2">Enter the price offer</label>
                                <div class="relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-lg font-bold">Rp</span>
                                    </div>
                                    <input type="text" id="bid_amount_display" required
                                        class="focus:ring-gray-900 focus:border-gray-900 block w-full pl-12 pr-4 py-3 sm:text-lg border-gray-300 rounded-xl font-mono font-bold text-gray-900 bg-white"
                                        placeholder="0">
                                    <input type="hidden" name="bid_amount" id="bid_amount_hidden">
                                </div>
                                <p class="mt-2 text-xs text-gray-500">You can enter any bid price.</p>

                                <script>
                                    (function() {
                                        const displayInput = document.getElementById('bid_amount_display');
                                        const hiddenInput = document.getElementById('bid_amount_hidden');

                                        if (!displayInput || !hiddenInput) return;

                                        displayInput.addEventListener('input', function(e) {
                                            // Remove non-digits
                                            let value = this.value.replace(/\D/g, '');

                                            // Update hidden input with raw number
                                            hiddenInput.value = value;

                                            // Format with dots/commas
                                            if (value !== '') {
                                                this.value = new Intl.NumberFormat('id-ID').format(value);
                                            } else {
                                                this.value = '';
                                            }
                                        });

                                        // Set initial value if any
                                        if (hiddenInput.value) {
                                            displayInput.value = new Intl.NumberFormat('id-ID').format(hiddenInput.value);
                                        }
                                    })();
                                </script>
                            </div>

                            <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 text-lg flex items-center justify-center">
                                <span>Start Bidding</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="w-5 h-5 ml-2 bi bi-hand-index-thumb" viewBox="0 0 16 16">
                                    <path d="M6.75 1a.75.75 0 0 1 .75.75V8a.5.5 0 0 0 1 0V5.467l.086-.004c.317-.012.637-.008.816.027.134.027.294.096.448.182.077.042.15.147.15.314V8a.5.5 0 0 0 1 0V6.435l.106-.01c.316-.024.584-.01.708.04.118.046.3.207.486.43.081.096.15.19.2.259V8.5a.5.5 0 1 0 1 0v-1h.342a1 1 0 0 1 .995 1.1l-.271 2.715a2.5 2.5 0 0 1-.317.991l-1.395 2.442a.5.5 0 0 1-.434.252H6.118a.5.5 0 0 1-.447-.276l-1.232-2.465-2.512-4.185a.517.517 0 0 1 .809-.631l2.41 2.41A.5.5 0 0 0 6 9.5V1.75A.75.75 0 0 1 6.75 1M8.5 4.466V1.75a1.75 1.75 0 1 0-3.5 0v6.543L3.443 6.736A1.517 1.517 0 0 0 1.07 8.588l2.491 4.153 1.215 2.43A1.5 1.5 0 0 0 6.118 16h6.302a1.5 1.5 0 0 0 1.302-.756l1.395-2.441a3.5 3.5 0 0 0 .444-1.389l.271-2.715a2 2 0 0 0-1.99-2.199h-.581a5 5 0 0 0-.195-.248c-.191-.229-.51-.568-.88-.716-.364-.146-.846-.132-1.158-.108l-.132.012a1.26 1.26 0 0 0-.56-.642 2.6 2.6 0 0 0-.738-.288c-.31-.062-.739-.058-1.05-.046zm2.094 2.025" />
                                </svg>
                            </button>
                        </form>
                        @else
                        <div class="bg-gray-100 p-4 rounded-xl border border-gray-200 text-center">
                            <p class="text-gray-600 text-sm">
                                Please <a href="{{ route('login') }}" class="font-bold text-blue-600 underline">Login</a> to bid.
                            </p>
                        </div>
                        @endauth
                        @else
                        <button disabled class="w-full bg-gray-200 text-gray-400 font-bold py-4 rounded-xl cursor-not-allowed text-lg border border-gray-300">
                            Bidding ended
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