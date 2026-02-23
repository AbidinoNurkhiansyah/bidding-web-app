<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WinProductsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected $status;
    protected $search;

    public function __construct($status = 'all', $search = null)
    {
        $this->status = $status;
        $this->search = $search;
    }

    public function collection()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $query = Product::with(['category', 'quotation', 'winner', 'bids'])
            ->where('bid_end_datetime', '<', now())
            ->whereNotNull('id_winner')
            ->where('id_winner', '!=', '')
            ->where('status', 'OK');

        if (!$isAdmin) {
            $query->where('id_winner', $user->id);
        }

        if ($this->status === 'complete') {
            $query->whereNotNull('quotation_no')->where('quotation_no', '!=', '');
        } elseif ($this->status === 'waiting') {
            $query->where(function ($q) {
                $q->whereNull('quotation_no')->orWhere('quotation_no', '');
            });
        }

        if ($this->search) {
            $searchValue = $this->search;
            $query->where(function ($q) use ($searchValue, $isAdmin) {
                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('description', 'like', "%{$searchValue}%")
                    ->orWhere('NoIDPartNo', 'like', "%{$searchValue}%");

                if ($isAdmin) {
                    $q->orWhereHas('winner', function ($w) use ($searchValue) {
                        $w->where('name', 'like', "%{$searchValue}%");
                    });
                }
            });
        }

        return $query->orderBy('bid_end_datetime', 'desc')->get();
    }

    public function headings(): array
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $headings = [];

        if ($isAdmin) {
            $headings[] = 'Winner';
        }

        return array_merge($headings, [
            'Product Name',
            'Description',
            'Qty',
            'Winning Bid',
            'Total Amount',
            'Regular Price',
            'Bid End Date',
            'Status'
        ]);
    }

    public function map($product): array
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $winnerBid = $product->bids->firstWhere('user_id', $product->id_winner);
        $winningAmount = $winnerBid ? $winnerBid->bid_amount : ($product->start_bid ?: ($product->regular_price ?: 0));
        $totalAmount = $winningAmount * ($product->qty ?: 1);

        $statusText = 'WAITING';
        $quoNoText = '';
        if ($product->quotation) {
            $statusText = strtoupper($product->quotation->status ?? 'PROCESSED');
            $quoNoText = $product->quo_temp ?: $product->quotation->quotation_no;
        } elseif ($product->quotation_no) {
            $statusText = 'PROCESSED';
            $quoNoText = $product->quo_temp ?: $product->quotation_no;
        }

        $row = [];

        if ($isAdmin) {
            $row[] = $product->winner ? $product->winner->name : '-';
        }

        $row = array_merge($row, [
            $product->name,
            $product->description ?: '-',
            $product->qty,
            $winningAmount,
            $totalAmount,
            $product->regular_price ?: 0,
            $product->bid_end_datetime ? $product->bid_end_datetime->format('Y-m-d H:i:s') : '',
            $statusText . ($quoNoText ? "\n(" . $quoNoText . ")" : '')
        ]);

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $winnerCol  = $isAdmin ? 'A' : null;
        $productNameCol = $isAdmin ? 'B' : 'A';
        $descCol = $isAdmin ? 'C' : 'B';
        $itemBidCol = $isAdmin ? 'E' : 'D';
        $totalAmountCol = $isAdmin ? 'F' : 'E';
        $regPriceCol = $isAdmin ? 'G' : 'F';

        $sheet->getStyle('A:Z')->getAlignment()->setWrapText(true);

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
            // Left Align Arrays
            $productNameCol => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
            $productNameCol . '1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
            $descCol => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
            $descCol . '1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
            // Right align prices
            $itemBidCol => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            // Override header for Right Prices
            $itemBidCol . '1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            $totalAmountCol => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            $totalAmountCol . '1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            $regPriceCol => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            $regPriceCol . '1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
        ];

        if ($winnerCol) {
            $styles[$winnerCol] = [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ];
            $styles[$winnerCol . '1'] = [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ];
        }

        return $styles;
    }
    public function columnFormats(): array
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $format = '#,##0';
        $itemBidCol = $isAdmin ? 'E' : 'D';
        $totalAmountCol = $isAdmin ? 'F' : 'E';
        $regPriceCol = $isAdmin ? 'G' : 'F';

        return [
            $itemBidCol => $format,
            $totalAmountCol => $format,
            $regPriceCol => $format,
        ];
    }
}
