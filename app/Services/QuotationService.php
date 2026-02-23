<?php

namespace App\Services;

use App\Models\Quotation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class QuotationService
{
    /**
     * Get quotations for DataTables (Server-Side).
     */
    public function getQuotationsForDataTables(array $input, int $userId): array
    {
        $viewType = $input['filter'] ?? 'open';
        $start = $input['start'] ?? 0;
        $length = $input['length'] ?? 10;
        $searchValue = $input['search']['value'] ?? null;
        $orderColumnIndex = $input['order'][0]['column'] ?? 0;
        $orderDir = $input['order'][0]['dir'] ?? 'desc';

        // Special handling for legacy admin IDs that view all quotations
        $user = Auth::user();
        $isAdmin = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');

        $query = Quotation::query()->with(['user', 'products']);

        // Filter by User Logic
        if (!$isAdmin) {
            $query->where('Id_user', $userId);
        }

        // Filter by ViewType
        if ($viewType === 'open') {
            $query->where(function ($q) {
                $q->whereRaw('UPPER(status) != ?', ['CLOSED'])
                    ->orWhereNull('status');
            });
        } elseif ($viewType === 'closed') {
            $query->whereRaw('UPPER(status) = ?', ['CLOSED']);
        }

        // Count Total (Before Search, After Type Filters)
        $recordsTotal = $query->count();

        // Search logic
        if ($searchValue) {
            $query->where(function ($q) use ($searchValue, $isAdmin) {
                $q->where('quotation_no', 'like', "%{$searchValue}%")
                    ->orWhere('po_no', 'like', "%{$searchValue}%")
                    ->orWhere('status', 'like', "%{$searchValue}%");

                if ($isAdmin) {
                    $q->orWhereHas('user', function ($u) use ($searchValue) {
                        $u->where('name', 'like', "%{$searchValue}%")
                            ->orWhere('kode', 'like', "%{$searchValue}%");
                    });
                }
            });
        }

        $recordsFiltered = $query->count();

        // Order
        $columnsMap = [
            0 => 'date_created',
        ];

        $colIndex = 1;
        if ($isAdmin) {
            $columnsMap[$colIndex++] = 'Id_user';
        }
        $columnsMap[$colIndex++] = 'Id_user'; // Kode
        $columnsMap[$colIndex++] = 'quotation_no';
        $columnsMap[$colIndex++] = 'status';
        $columnsMap[$colIndex++] = 'po_no';

        $sortColumn = $columnsMap[$orderColumnIndex] ?? 'date_created';

        $query->orderBy($sortColumn, $orderDir);

        // Pagination
        if ($length != -1) {
            $query->skip($start)->take($length);
        }

        $quotations = $query->get();

        // Transform Data
        $data = [];
        $no = $start + 1;

        foreach ($quotations as $quo) {
            // --- Build HTML ---

            // 1. Date
            $dateHtml = '<div class="font-medium text-gray-400">' . $quo->date_created->format('d-M-y') . '</div>';

            // 2. User (Admin Only)
            $userHtml = '';
            if ($isAdmin) {
                $userHtml = '<div class="font-bold text-gray-700 text-xs">' . e($quo->user->name ?? '-') . '</div>';
            }

            // 3. Kode
            $kodeHtml = '<span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-[11px] font-bold">' .
                e($quo->user->kode ?? '-') .
                '</span>';

            // 4. Quotation No
            $quoLink = asset('quotation/' . $quo->u_files);
            $quoHtml = '<div class="flex flex-col">' .
                '<a href="' . $quoLink . '" target="_blank" class="font-bold text-blue-600 hover:text-blue-800 hover:underline">' .
                e($quo->quotation_no) .
                '</a></div>';

            // 5. Status
            $status = strtoupper($quo->status);
            $color = match ($status) {
                'NEW' => 'bg-blue-50 text-blue-600 border-blue-100',
                'CLOSED' => 'bg-gray-100 text-gray-600 border-gray-200',
                'PR' => 'bg-purple-50 text-purple-600 border-purple-100',
                default => 'bg-amber-50 text-amber-600 border-amber-100',
            };
            $statusHtml = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border ' . $color . '">' .
                e($quo->status) .
                '</span>';

            // 6. PO No
            $poHtml = '';
            if ($quo->poFiles) {
                $poLink = asset('po/' . $quo->poFiles);
                $poHtml = '<a href="' . $poLink . '" target="_blank" class="inline-flex items-center text-emerald-600 font-bold hover:underline">' .
                    '<svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>' .
                    e($quo->po_no ?? 'Download PO') .
                    '</a>';
            } else {
                $poHtml = '<span class="text-gray-400 font-medium italic">' . e($quo->po_no ?? '---') . '</span>';
            }

            // 7. Action
            $actionsHtml = '<div class="flex justify-center gap-2">';

            // Edit Button logic
            $canEdit = $isAdmin || $status === 'NEW';
            if ($canEdit) {
                // Pass data via attributes for JS handler
                $productIds = json_encode($quo->products->pluck('id'));
                $actionsHtml .= '<button class="p-1 text-blue-600 edit-btn" ' .
                    'data-id="' . $quo->Id . '" ' .
                    'data-no="' . e($quo->quotation_no) . '" ' .
                    'data-file="' . e($quo->u_files) . '" ' .
                    'data-status="' . e($quo->status) . '" ' .
                    'data-po_no="' . e($quo->po_no) . '" ' .
                    'data-pr_no="' . e($quo->PR_No) . '" ' .
                    "data-product-ids='" . $productIds . "' " .
                    'title="Edit">' .
                    '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>' .
                    '</button>';
            }

            // Delete Button logic (Admin Only in view code, but controller logic differs)
            // View code: @if(Auth::user()->isAdmin()) -> Delete Form
            if ($isAdmin) {
                $deleteUrl = route('quotations.destroy', $quo->Id);
                $csrf = csrf_field();
                $method = method_field('DELETE');
                $actionsHtml .= '<form action="' . $deleteUrl . '" method="POST" class="delete-quotation-form inline">' .
                    $csrf . $method .
                    '<button type="button" class="p-1 text-red-600 delete-btn" title="Delete">' .
                    '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>' .
                    '</button></form>';
            }

            // Lock Icon (Not Admin & Not New)
            if (!$isAdmin && $status !== 'NEW') {
                $actionsHtml .= '<span class="text-gray-300" title="Processed (Locked)">' .
                    '<svg class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>' .
                    '</span>';
            }

            $actionsHtml .= '</div>';

            $row = [
                'DT_RowIndex' => $no++,
                'user_html' => $userHtml,
                'kode_html' => $kodeHtml,
                'date_html' => $dateHtml,
                'quo_html' => $quoHtml,
                'status_html' => $statusHtml,
                'po_html' => $poHtml,
                'action_html' => $actionsHtml,
            ];
            $data[] = $row;
        }

        return [
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ];
    }
}
