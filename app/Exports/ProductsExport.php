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
    protected $startDate;
    protected $endDate;

    /** @var \App\Models\User|null */
    protected $user;

    public function __construct($filter, $search, $startDate = null, $endDate = null)
    {
        $this->filter = $filter;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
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

        // --- Date Logic ---
        if ($this->startDate) {
            $query->whereDate('date_created', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('date_created', '<=', $this->endDate);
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
            'Product Name',
            'Description',
            'Category',
            'Qty',
            'OEM',
            'No ID/Part No',
            'Status',
            'Start Bid',
            'Regular Price',
            'Bid End Date',
            'Created Date'
        ];

        return $headers;
    }

    public function map($product): array
    {
        $startBid = $product->start_bid;
        if ($startBid === 0 || $startBid === '0' || $startBid === 0.0) {
            $startBid = '0';
        }

        $regPrice = $product->regular_price;
        if ($regPrice === 0 || $regPrice === '0' || $regPrice === 0.0) {
            $regPrice = '0';
        }

        $row = [
            $product->name,
            $product->description,
            $product->category ? $product->category->name : '-',
            $product->qty,
            $product->oem,
            $product->NoIDPartNo,
            $product->status,
            $startBid,
            $regPrice,
            $product->bid_end_datetime ? $product->bid_end_datetime->format('Y-m-d H:i:s') : '',
            $product->date_created ? $product->date_created->format('Y-m-d H:i:s') : '',
        ];

        if ($this->user && $this->user->isAdmin()) {
            $currentBid = $product->start_bid;
            if ($currentBid == 0 && $product->bids->isNotEmpty()) {
                $currentBid = $product->bids->min('bid_amount');
            }
            if ($currentBid === 0 || $currentBid === '0' || $currentBid === 0.0) {
                $currentBid = '0';
            }
        }

        return $row;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Set default alignment for all cells to CENTER
                $cellRange = $event->sheet->getDelegate()->calculateWorksheetDimension();
                $event->sheet->getDelegate()->getStyle($cellRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $event->sheet->getDelegate()->getStyle($cellRange)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                // Product Name (Column A) = LEFT
                $lastRow = $event->sheet->getDelegate()->getHighestRow();
                $event->sheet->getDelegate()->getStyle('A1:A' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

                // Start Bid (Column H) and Regular Price (Column I) = RIGHT
                $event->sheet->getDelegate()->getStyle('H1:I' . $lastRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

                // Make Header Bold
                $event->sheet->getDelegate()->getStyle('A1:K1')->getFont()->setBold(true);

                // Reset specific Headers back to CENTER (if needed since they were affected by column rules)
                $event->sheet->getDelegate()->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                $event->sheet->getDelegate()->getStyle('H1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }
}
