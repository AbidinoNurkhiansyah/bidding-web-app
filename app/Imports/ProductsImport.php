<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Log;

class ProductsImport implements ToModel, WithHeadingRow, WithBatchInserts
{
    private $categories;

    public function __construct()
    {
        // Preheat categories to minimize DB calls
        $this->categories = Category::all()->pluck('id', 'name')->mapWithKeys(function ($item, $key) {
            return [strtolower(trim($key)) => $item];
        });
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip empty rows (must have a name)
        if (!isset($row['name']) || empty(trim($row['name']))) {
            return null;
        }

        // Parse Category
        $categoryId = null;
        $categoryInput = !empty($row['category']) ? trim($row['category']) : 'Uncategorized';

        $catName = strtolower($categoryInput);
        if (isset($this->categories[$catName])) {
            $categoryId = $this->categories[$catName];
        } else {
            // Auto create new category if it doesn't exist
            $newCat = Category::create(['name' => $categoryInput]);
            $this->categories[$catName] = $newCat->id;
            $categoryId = $newCat->id;
        }

        // Parse Bid End Date
        $bidEndDate = null;
        if (!empty($row['bid_end_datetime'])) {
            try {
                if (is_numeric($row['bid_end_datetime'])) {
                    // Excel Date Format handling
                    $bidEndDate = Date::excelToDateTimeObject($row['bid_end_datetime']);
                } else {
                    // Normal text parsing
                    $bidEndDate = Carbon::parse($row['bid_end_datetime']);
                }
            } catch (\Exception $e) {
                // If it fails to parse, it remains null
                Log::warning("Could not parse bid_end_datetime for product " . $row['name']);
            }
        }

        return new Product([
            'date_created'      => now(),
            'category_id'       => $categoryId,
            'name'              => $row['name'],
            'qty'               => isset($row['qty']) ? (int) $row['qty'] : 1,
            'oem'               => $row['oem'] ?? null,
            'description'       => $row['description'] ?? null,
            'start_bid'         => isset($row['start_bid']) ? (float) $row['start_bid'] : 0,
            'regular_price'     => isset($row['regular_price']) ? (float) $row['regular_price'] : 0,
            'bid_end_datetime'  => $bidEndDate,
            'status'            => 'NEW',
            'editor'            => Auth::user() ? Auth::user()->name : 'System Import',
        ]);
    }

    public function batchSize(): int
    {
        return 500;
    }
}
