<div class="overflow-x-auto p-4">
    <table id="quotationsTable" class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 uppercase text-[11px] tracking-wider">
                <th class="px-6 py-4 font-bold text-center w-32">Date</th>
                @if(Auth::user()->isAdmin())
                <th class="px-6 py-4 font-bold text-center">User</th>
                @endif
                <th class="px-6 py-4 font-bold text-center">Kode</th>
                <th class="px-6 py-4 font-bold text-center">Quotation No</th>
                <th class="px-6 py-4 font-bold text-center">Status</th>
                <th class="px-6 py-4 font-bold text-center">PO No</th>
                <th class="px-6 py-4 font-bold text-center w-24">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($quotations as $quo)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 text-center font-medium text-gray-400">
                    {{ $quo->date_created->format('d-M-y') }}
                </td>
                @if(Auth::user()->isAdmin())
                <td class="px-6 py-4 text-center font-bold text-gray-700 text-xs">
                    {{ $quo->user->name ?? '-' }}
                </td>
                @endif
                <td class="px-6 py-4 text-center">
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-[11px] font-bold">
                        {{ $quo->user->kode ?? '-' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex flex-col">
                        <a href="{{ asset('quotation/' . $quo->u_files) }}" target="_blank" class="font-bold text-blue-600 hover:text-blue-800 hover:underline">
                            {{ $quo->quotation_no }}
                        </a>
                    </div>
                </td>
                <td class="px-6 py-4 text-center">
                    @php
                    $color = match(strtoupper($quo->status)) {
                    'NEW' => 'bg-blue-50 text-blue-600 border-blue-100',
                    'CLOSED' => 'bg-gray-100 text-gray-600 border-gray-200',
                    'PR' => 'bg-purple-50 text-purple-600 border-purple-100',
                    default => 'bg-amber-50 text-amber-600 border-amber-100',
                    };
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $color }}">
                        {{ $quo->status }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    @if($quo->poFiles)
                    <a href="{{ asset('po/' . $quo->poFiles) }}" target="_blank" class="inline-flex items-center text-emerald-600 font-bold hover:underline">
                        <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        {{ $quo->po_no ?? 'Download PO' }}
                    </a>
                    @else
                    <span class="text-gray-400 font-medium italic">{{ $quo->po_no ?? '---' }}</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        @if(Auth::user()->isAdmin() || strtoupper($quo->status) === 'NEW')
                        <button
                            x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'edit-quotation'); $dispatch('set-edit-data', { 
                                id: {{ $quo->Id }}, 
                                no: '{{ $quo->quotation_no }}', 
                                file: '{{ $quo->u_files }}',
                                productIds: {{ json_encode($quo->products->pluck('id')) }},
                                status: '{{ $quo->status }}',
                                po_no: '{{ $quo->po_no }}'
                            })"
                            class="p-1 text-blue-600"
                            title="Edit">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>
                        @endif

                        @if(Auth::user()->isAdmin())
                        <form action="{{ route('quotations.destroy', $quo->Id) }}" method="POST" class="delete-quotation-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="p-1 text-red-600 delete-btn" title="Delete">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                        @endif

                        @if(!Auth::user()->isAdmin() && strtoupper($quo->status) !== 'NEW')
                        <span class="text-gray-300" title="Processed (Locked)">
                            <svg class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>