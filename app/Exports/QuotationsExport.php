<?php

namespace App\Exports;

use App\Models\Quotation;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuotationsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $viewType;
    protected $search;

    public function __construct($viewType = 'open', $search = null)
    {
        $this->viewType = $viewType;
        $this->search = $search;
    }

    public function collection()
    {
        $userId = Auth::id();
        $user = Auth::user();
        $isAdmin = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');

        $query = Quotation::with(['user', 'products']);

        if (!$isAdmin) {
            $query->where('Id_user', $userId);
        }

        if ($this->viewType === 'open') {
            $query->where(function ($q) {
                $q->whereRaw('UPPER(status) != ?', ['CLOSED'])
                    ->orWhereNull('status');
            });
        } elseif ($this->viewType === 'closed') {
            $query->whereRaw('UPPER(status) = ?', ['CLOSED']);
        }

        if ($this->search) {
            $searchValue = $this->search;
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

        return $query->orderBy('date_created', 'desc')->get();
    }

    public function headings(): array
    {
        $userId = Auth::id();
        $user = Auth::user();
        $isAdmin = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');

        $headings = [
            'Date Created'
        ];

        if ($isAdmin) {
            $headings[] = 'User Name';
        }

        return array_merge($headings, [
            'Vendor Code',
            'Quotation No',
            'Status',
            'PO No'
        ]);
    }

    public function map($quotation): array
    {
        $userId = Auth::id();
        $user = Auth::user();
        $isAdmin = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');

        $row = [
            $quotation->date_created ? $quotation->date_created->format('Y-m-d H:i:s') : '',
        ];

        if ($isAdmin) {
            $row[] = $quotation->user ? $quotation->user->name : '-';
        }

        return array_merge($row, [
            $quotation->user ? $quotation->user->kode : '-',
            $quotation->quotation_no ?: '-',
            $quotation->status ?: 'NEW',
            $quotation->po_no ?: '-'
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $userId = Auth::id();
        $user = Auth::user();
        $isAdmin = in_array($userId, [9, 106, 108]) || ($user && $user->type === '1');

        $userNameCol = $isAdmin ? 'B' : null;
        $quoNoCol = $isAdmin ? 'D' : 'C';

        $styles = [
            // Center align all columns by default
            'A:Z' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
            // Header styling
            1 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];

        if ($userNameCol) {
            $styles[$userNameCol] = [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ]
            ];
            $styles[$userNameCol . '1'] = [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ]
            ];
        }

        $styles[$quoNoCol] = [
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
            ]
        ];
        $styles[$quoNoCol . '1'] = [
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
            ]
        ];

        return $styles;
    }
}
