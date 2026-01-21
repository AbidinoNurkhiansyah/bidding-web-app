<x-app-layout>

    <div class="py-4 bg-gray-50 min-h-screen">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-5 border border-gray-100">
                <div class="mb-4">
                    <h3 class="text-xl font-bold text-gray-800">My Bidding Activities</h3>
                    <p class="text-xs text-gray-500 mt-1">Monitor the status of the bids you have made.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-600 uppercase bg-gray-100 tracking-wider">
                            <tr>
                                <th class="px-4 py-3 font-semibold rounded-tl-lg">Product</th>
                                <th class="px-4 py-3 font-semibold text-right">Your Bid</th>
                                <th class="px-4 py-3 font-semibold text-center">Time Status</th>

                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($bids as $bid)
                            @php
                            $product = $bid->product;
                            // Real lowest bid (Winning bid) used for status check
                            $realLowestBid = ($product->regular_price > 0) ? $product->regular_price : $product->bids()->min('bid_amount');

                            // Logika Tampilan Bid Awal (Sinkron dengan halaman lain)
                            if ($product->start_bid > 0) {
                            $displayBid = $product->start_bid;
                            } else {
                            // Jika start_bid 0 (Open Bid), cari bid pertama (First Bid) sbg patokan
                            $firstBid = $product->bids()->orderBy('date_created', 'asc')->first();
                            $displayBid = $firstBid ? $firstBid->bid_amount : 0;
                            }

                            // Status logic: Winning if user's bid == real lowest bid
                            $isLeading = $bid->bid_amount == $realLowestBid;
                            $isExpired = \Carbon\Carbon::parse($product->bid_end_datetime)->isPast();
                            @endphp
                            <tr data-href="{{ route('products.show', ['product' => $product, 'from' => 'my-bids']) }}" class="clickable-row bg-white hover:bg-gray-50 transition-colors cursor-pointer group">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-800">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $product->category->name ?? 'Uncategorized' }}</div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="font-bold font-mono {{ $isLeading ? 'text-green-600' : 'text-gray-700' }}">
                                        Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}
                                    </span>
                                    @if($isLeading)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800 border border-green-200">
                                        Leading
                                    </span>
                                    @endif
                                </td>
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
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    You haven't made any offers yet. <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline">Start Bidding Now</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

    @include('products.modal_partial')

    @push('scripts')
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script>
        (function($) {
            $(document).ready(function() {
                const modal = $('#bidModal');
                const modalContent = $('#modalContent');
                const modalSpinner = `<div class="flex flex-col justify-center items-center h-full py-20">
                                    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-gray-900 mb-4"></div>
                                    <p class="text-gray-500 font-medium">Loading product details...</p>
                                </div>`;

                // Function to close modal
                function closeModal() {
                    modal.addClass('hidden');
                    modalContent.html(modalSpinner); // Reset content
                }

                // Clickable Row Handler
                $(document).on('click', ".clickable-row", function(e) {
                    e.preventDefault();
                    let url = $(this).data("href");

                    // Show Modal
                    modal.removeClass('hidden');

                    // AJAX Fetch
                    $.get(url, function(data) {
                        // Extract the main grid content
                        let content = $(data).find('.grid.grid-cols-1.lg\\:grid-cols-3');

                        if (content.length > 0) {
                            modalContent.html(content);
                        } else {
                            modalContent.html('<p class="text-center text-red-500 py-10">Failed to load content.</p>');
                        }
                    }).fail(function() {
                        modalContent.html('<p class="text-center text-red-500 py-10">Network error.</p>');
                    });
                });

                // Close Button Handler
                $('#closeModalBtn, #modalBackdrop').on('click', closeModal);

                // Esc key handler
                $(document).on('keydown', function(e) {
                    if (e.key === "Escape" && !modal.hasClass('hidden')) {
                        closeModal();
                    }
                });
            });
        })(jQuery);
    </script>
    @endpush
</x-app-layout>