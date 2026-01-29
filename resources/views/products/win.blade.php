<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 md:gap-16">
            <h2 class="font-bold text-xl text-gray-900 leading-tight tracking-tight">
                {{ __('Win Products') }}
            </h2>

            <!-- Filters -->
            <div class="w-full md:w-auto flex justify-center">
                <div class="inline-flex bg-white border border-gray-200 rounded-xl p-1 shadow-md">
                    <a href="{{ route('win-products', ['status' => 'all']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-300 {{ $status === 'all' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 scale-105' : 'text-gray-400 hover:text-gray-700 hover:bg-gray-50' }}">
                        All
                    </a>
                    <a href="{{ route('win-products', ['status' => 'waiting']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-300 {{ $status === 'waiting' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 scale-105' : 'text-gray-400 hover:text-gray-700 hover:bg-gray-50' }}">
                        Waiting
                    </a>
                    <a href="{{ route('win-products', ['status' => 'complete']) }}"
                        class="px-5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-widest transition-all duration-300 {{ $status === 'complete' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 scale-105' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                        Complete
                    </a>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-4">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-200">
                <div class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
                                    <th class="px-6 py-4 font-bold text-center w-16">No</th>
                                    <th class="px-6 py-4 font-bold">Description</th>
                                    <th class="px-6 py-4 font-bold text-center">Product Details</th>
                                    <th class="px-6 py-4 font-bold text-center">Info</th>
                                    <th class="px-6 py-4 font-bold text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($products as $product)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-5 text-center text-gray-500 font-medium">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-gray-900 mb-1">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500 line-clamp-2 leading-relaxed" title="{{ $product->description }}">
                                            {{ $product->description ?: 'No description' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col items-center gap-1.5">
                                            <div class="flex items-center gap-2">
                                                <!-- <span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded text-[12px] font-bold">ID: {{ $product->id }}</span> -->
                                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[12px] font-bold">QTY: {{ $product->qty }}</span>
                                            </div>
                                            <div class="text-[10px] font-medium text-gray-400">
                                                Quo Temp:
                                                @if($product->quotation_no)
                                                <a href="{{ asset('quotation/' . $product->quotation_no) }}" target="_blank" class="text-blue-600 hover:underline font-bold transition-colors">
                                                    {{ $product->quo_temp }}
                                                </a>
                                                @else
                                                <span class="text-gray-600">{{ $product->quo_temp ?: '-' }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <div class="flex flex-col gap-1">
                                            <div class="text-xs text-gray-500 font-medium">
                                                Price: <span class="font-mono text-gray-900 font-bold">Rp {{ number_format($product->start_bid, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="pt-1 mt-1 border-t border-gray-50">
                                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Total Amount</span>
                                                <div class="text-sm font-black text-emerald-600 font-mono">
                                                    Rp {{ number_format($product->start_bid * ($product->qty ?: 1), 0, ',', '.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        @php
                                        $isComplete = $product->quotation;
                                        $statusLabel = $isComplete ? 'complete' : 'waiting';
                                        $statusColor = $isComplete ? 'bg-green-100 text-green-700 border-green-200' : 'bg-amber-100 text-amber-700 border-amber-200';
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="p-4 bg-gray-50 rounded-full mb-4">
                                                <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-gray-900">No Win Products Found</h3>
                                            <p class="text-gray-500 mt-1">You haven't won any bids in this category yet.</p>
                                        </div>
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
</x-app-layout>