<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Auth;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductsExport implements FromQuery, WithHeadings, WithMapping, WithEvents, ShouldAutoSize
{
    protected $filter;
    protected $search;
    private $rowNumber = 0;

    /** @var \App\Models\User|null */
    protected $user;

    public function __construct($filter, $search)
    {
        $this->filter = $filter;
        $this->search = $search;
        $this->user = Auth::user();
    }

    public function query()
    {
        $query = Product::with(['category', 'bids', 'winner']);

        // --- Filter Logic ---
        if ($this->user && $this->user->isAdmin()) {
            if ($this->filter === 'finish') {
                $query->where('bid_end_datetime', '<=', now());
            } elseif ($this->filter === 'new') {
                $query->where('bid_end_datetime', '>', now());
            } elseif ($this->filter === 'all') {
                // No date filter
            } else {
                $query->where('bid_end_datetime', '>', now());
            }
        } else {
            $query->where('bid_end_datetime', '>', now());
        }

        // --- Search Logic ---
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('description', 'like', "%{$this->search}%")
                    ->orWhere('NoIDPartNo', 'like', "%{$this->search}%");
            });
        }

        // --- Sort Logic ---
        if ($this->filter === 'finish' || $this->filter === 'all') {
            $query->orderBy('bid_end_datetime', 'desc');
        } else {
            $query->orderBy('bid_end_datetime', 'asc');
        }

        return $query;
    }

    public function headings(): array
    {
        $headers = [
            'No',
            'Product Name',
            'Qty',
            'OEM',
        ];

        if ($this->user && $this->user->isAdmin()) {
            $headers[] = 'Date Created';
            $headers[] = 'Status';
            $headers[] = 'Current Bid';
            $headers[] = 'Regular Price';
        } else {
            $headers[] = 'Your Bid';
        }

        $headers[] = 'End Date';

        return $headers;
    }

    public function map($product): array
    {
        $this->rowNumber++;

        // Logic Price Display matched with blade
        if ($this->user && $this->user->isAdmin()) {
            // Admin melihat harga terendah aktual
            $displayPrice = $product->start_bid ?? 0;
            if ($displayPrice == 0 && $product->bids->isNotEmpty()) {
                $displayPrice = $product->bids->min('bid_amount');
            }
        } else {
            // User Biasa: Ambil bid TERAKHIR milik user ini
            $myLatestBid = $product->bids->where('user_id', $this->user->id)->sortByDesc('date_created')->first();
            $displayPrice = $myLatestBid ? $myLatestBid->bid_amount : 0;
        }

        $row = [
            $this->rowNumber,
            $product->name,
            $product->qty ?? '-',
            $product->oem ?? '-',
        ];

        if ($this->user && $this->user->isAdmin()) {
            $row[] = $product->date_created ? $product->date_created->format('d M Y') : '-';
            $row[] = $product->status ?? '-';
        }

        $val = $displayPrice ?? 0;
        $row[] = ($val === 0 || $val === '0' || $val === 0.0) ? '0' : $val;

        if ($this->user && $this->user->isAdmin()) {
            $reg = $product->regular_price ?? 0;
            $row[] = ($reg === 0 || $reg === '0' || $reg === 0.0) ? '0' : $reg;
        }

        $row[] = $product->bid_end_datetime ? $product->bid_end_datetime->format('d M Y H:i') : '-';

        return $row;
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange = $event->sheet->getDelegate()->calculateWorksheetDimension();
                $event->sheet->getDelegate()->getStyle($cellRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getDelegate()->getStyle($cellRange)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            },
        ];
    }
}
