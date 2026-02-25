<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Category;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Get paginated products for DataTables server-side processing.
     */
    public function getForDataTables(
        array $filters,
        ?string $searchValue,
        ?array $order,
        array $columnMap,
        int $start,
        int $length,
        bool $isAdmin
    ): array {
        $query = Product::with(['category', 'bids']);

        // 1. Base filter (bid status: active/finish/all)
        $filter = $filters['filter'] ?? 'active';

        if ($isAdmin) {
            if ($filter === 'finish') {
                $query->where('bid_end_datetime', '<=', now());
            } elseif ($filter === 'new') {
                $query->where('bid_end_datetime', '>', now());
            } elseif ($filter === 'all') {
                // No filter
            } else {
                $query->where('bid_end_datetime', '>', now());
            }
        } else {
            $query->where('bid_end_datetime', '>', now());
        }

        // 2. Extra filters
        if (!empty($filters['start_date'])) {
            $query->whereDate('date_created', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $query->whereDate('date_created', '<=', $filters['end_date']);
        }
        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Count BEFORE search
        $recordsTotal = $query->count();

        // 3. Search
        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('description', 'like', "%{$searchValue}%")
                    ->orWhere('NoIDPartNo', 'like', "%{$searchValue}%");
            });
        }

        $recordsFiltered = $query->count();

        // 4. Sorting - prioritize name matches when searching
        if ($searchValue) {
            $query->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END ASC", ["%{$searchValue}%"]);
        }

        if ($order) {
            $columnIndex = $order['column'];
            $columnDir = $order['dir'];
            $columnName = $columnMap[$columnIndex] ?? null;

            $sortable = ['name', 'qty', 'oem', 'date_created', 'status', 'regular_price', 'bid_end_datetime', 'start_bid'];
            if ($columnName && in_array($columnName, $sortable)) {
                $query->orderBy($columnName, $columnDir);
            } else {
                // Default sorting if order parameter is invalid/not sortable
                if ($filter === 'finish') {
                    $query->orderBy('date_created', 'desc');
                } elseif ($filter === 'all') {
                    $query->orderBy('bid_end_datetime', 'desc');
                } else {
                    $query->orderBy('bid_end_datetime', 'asc');
                }
            }
        } else {
            if ($filter === 'finish') {
                $query->orderBy('date_created', 'desc');
            } elseif ($filter === 'all') {
                $query->orderBy('bid_end_datetime', 'desc');
            } else {
                $query->orderBy('bid_end_datetime', 'asc');
            }
        }

        // 5. Pagination
        if ($length != -1) {
            $query->skip($start)->take($length);
        }

        return [
            'data' => $query->get(),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
        ];
    }

    /**
     * Find a product by ID with relationships.
     */
    public function findWithRelations(int $id, array $relations = []): ?Product
    {
        return Product::with($relations)->find($id);
    }

    /**
     * Create a new product.
     */
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Update a product.
     */
    public function update(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    /**
     * Delete a product.
     */
    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Get all categories.
     */
    public function getAllCategories(): Collection
    {
        return Category::all();
    }
}
