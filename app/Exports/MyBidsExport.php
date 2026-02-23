<?php

namespace App\Exports;

use App\Models\Bid;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class MyBidsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected $search;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = Bid::query();

        // Ensure only bids with valid products are exported
        if ($user && $user->isAdmin()) {
            $query->whereHas('product')->whereHas('user', function ($q) {
                $q->where('type', '2');
            })->with(['product', 'user']);
        } else {
            $query->whereHas('product')->where('user_id', $user->id)->with(['product']);
        }

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('product', function ($p) use ($search) {
                    $p->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
                // Allow admin to search by user name
                /** @var \App\Models\User $currentUser */
                $currentUser = Auth::user();
                if ($currentUser && $currentUser->isAdmin()) {
                    $q->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->orderBy('date_created', 'desc')->get();
    }

    public function headings(): array
    {
        $headers = [
            'No',
            'Product Name',
            'Category',
            'Your Bid',
            'Bid Date',
            'Status',
            'Time Left/Ended'
        ];

        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user && $user->isAdmin()) {
            array_splice($headers, 1, 0, 'User');
        }

        return $headers;
    }

    public function map($bid): array
    {
        $product = $bid->product;
        // Logic status
        $realLowestBid = $product->start_bid;
        $isLeading = $bid->bid_amount == $realLowestBid;
        $isExpired = \Carbon\Carbon::parse($product->bid_end_datetime)->isPast();

        $status = 'Bidding';
        if ($isExpired) {
            $status = $isLeading ? 'Winner' : 'Ended';
        } elseif ($isLeading) {
            $status = 'Winning';
        }

        $row = [
            $bid->id, // Placeholder for No loop iteration, handled in collection usually or just ID
            $product->name,
            $product->category?->name ?? '-',
            $bid->bid_amount,
            \Carbon\Carbon::parse($bid->date_created)->format('d M Y H:i'),
            $status,
            $isExpired ? 'Ended' : \Carbon\Carbon::parse($product->bid_end_datetime)->diffForHumans(null, true)
        ];

        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user && $user->isAdmin()) {
            array_splice($row, 1, 0, $bid->user->name ?? 'Unknown');
        }

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        // Admin: Product Name is Col C, Bid is Col E
        // User: Product Name is Col B, Bid is Col D
        $productCol = $isAdmin ? 'C' : 'B';
        $bidCol = $isAdmin ? 'E' : 'D';

        return [
            // Center align all columns by default
            'A:Z' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
            // Product Name Left
            $productCol => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
            // Bid Amount Right
            $bidCol => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
            // Bold & Centered Header (Default)
            1 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
            // Product Name Header Left
            $productCol . '1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                ],
            ],
            // Bid Amount Header Right
            $bidCol . '1' => [
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                ],
            ],
        ];
    }

    public function columnFormats(): array
    {
        $format = '#,##0';
        /** @var \App\Models\User $user */
        $user = Auth::user();
        // Admin: Col E (Bid), User: Col D (Bid)
        $column = ($user && $user->isAdmin()) ? 'E' : 'D';

        return [
            $column => $format,
        ];
    }
}
