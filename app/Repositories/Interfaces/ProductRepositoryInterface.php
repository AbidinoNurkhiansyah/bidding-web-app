<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    /**
     * Get paginated products for DataTables server-side processing.
     *
     * @param array $filters  ['filter', 'start_date', 'end_date', 'category', 'status']
     * @param string|null $searchValue
     * @param array|null $order  ['column' => index, 'dir' => 'asc'|'desc']
     * @param array $columnMap  mapping of column index to column name
     * @param int $start
     * @param int $length
     * @param bool $isAdmin
     * @return array ['data' => Collection, 'recordsTotal' => int, 'recordsFiltered' => int]
     */
    public function getForDataTables(
        array $filters,
        ?string $searchValue,
        ?array $order,
        array $columnMap,
        int $start,
        int $length,
        bool $isAdmin
    ): array;

    /**
     * Find a product by ID with relationships.
     */
    public function findWithRelations(int $id, array $relations = []): ?\App\Models\Product;

    /**
     * Create a new product.
     */
    public function create(array $data): \App\Models\Product;

    /**
     * Update a product.
     */
    public function update(\App\Models\Product $product, array $data): bool;

    /**
     * Delete a product.
     */
    public function delete(\App\Models\Product $product): bool;

    /**
     * Get all categories.
     */
    public function getAllCategories(): Collection;
}
