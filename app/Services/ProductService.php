<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Bid;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProductService
{
    protected ProductRepositoryInterface $repository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    // =========================================================================
    // INDEX (DataTables Server-Side)
    // =========================================================================

    /**
     * Resolve filter value from request parameters.
     */
    public function resolveFilter(?string $filter, bool $hasDateRange): string
    {
        if ($filter) {
            return $filter;
        }
        return $hasDateRange ? 'all' : 'active';
    }

    /**
     * Get column map based on user role.
     */
    public function getColumnMap(bool $isAdmin): array
    {
        if ($isAdmin) {
            // Admin: No, Name, Qty, OEM, DateCreated, Status, BidAmount, RegularPrice, EndDate, Action
            return ['id', 'name', 'qty', 'oem', 'date_created', 'status', 'start_bid', 'regular_price', 'bid_end_datetime', 'action'];
        }
        // User: No, Name, Qty, OEM, BidAmount, EndDate
        return ['id', 'name', 'qty', 'oem', 'start_bid', 'bid_end_datetime'];
    }

    /**
     * Get products for DataTables with transformed data.
     */
    public function getProductsForDataTables(array $filters, ?string $searchValue, ?array $order, int $start, int $length): array
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        $columnMap = $this->getColumnMap($isAdmin);

        $result = $this->repository->getForDataTables(
            $filters,
            $searchValue,
            $order,
            $columnMap,
            $start,
            $length,
            $isAdmin
        );

        // Transform data for DataTables response
        $data = $result['data']->map(function ($product) use ($user, $isAdmin) {
            return $this->transformProductForTable($product, $user, $isAdmin);
        });

        return [
            'data' => $data,
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
        ];
    }

    /**
     * Transform a single product for DataTables row.
     */
    private function transformProductForTable(Product $product, $user, bool $isAdmin): array
    {
        $displayPrice = $this->calculateDisplayPrice($product, $user, $isAdmin);
        $statusHtml = $this->buildStatusTimerHtml($product);
        $statusBadge = $this->buildStatusBadgeHtml($product);

        return [
            'id' => $product->id,
            'DT_RowId' => 'row_' . $product->id,
            'DT_RowClass' => 'clickable-row bg-white hover:bg-gray-50 transition-colors duration-200 cursor-pointer group',
            'DT_RowAttr' => ['data-href' => route('products.show', $product)],
            'no' => '-',
            'name' => '<div class="font-medium text-gray-800 line-clamp-1 max-w-xs group-hover:text-blue-600 transition-colors">' . e($product->name) . '</div>',
            'qty' => '<span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">' . ($product->qty ?? '-') . '</span>',
            'oem' => '<span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium text-gray-600">' . ($product->oem ?? '-') . '</span>',
            'date_created' => '<span class="text-[10px] text-gray-500 whitespace-nowrap">' . ($product->date_created ? Carbon::parse($product->date_created)->format('d M Y') : '-') . '</span>',
            'status' => $statusBadge,
            'bid_amount' => '<span class="font-bold font-mono text-slate-700">' . number_format($displayPrice, 0, ',', '.') . '</span>',
            'regular_price' => '<span class="font-mono font-bold text-slate-700">' . number_format($product->regular_price, 0, ',', '.') . '</span>',
            'end_date' => '<div class="flex flex-col items-center">' . $statusHtml . '</div>',
            'action' => '',
            'can_edit' => $isAdmin,
            'edit_url' => route('products.edit', $product),
            'delete_url' => route('products.destroy', $product),
            'csrf_token' => csrf_token(),
        ];
    }

    /**
     * Calculate display price based on user role.
     */
    private function calculateDisplayPrice(Product $product, $user, bool $isAdmin): float
    {
        if ($isAdmin) {
            $price = (float) $product->start_bid;
            if ($price == 0 && $product->bids->isNotEmpty()) {
                $price = $product->bids->min('bid_amount');
            }
            return $price;
        }

        $myLatestBid = $product->bids->where('user_id', $user->id)->sortByDesc('date_created')->first();
        return $myLatestBid ? (float) $myLatestBid->bid_amount : 0;
    }

    /**
     * Build status timer HTML (countdown or "Ended").
     */
    private function buildStatusTimerHtml(Product $product): string
    {
        $bidEnd = Carbon::parse($product->bid_end_datetime);

        if ($bidEnd->isPast()) {
            return '<span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">Ended</span>';
        }

        $diffInHours = now()->diffInHours($bidEnd);
        if ($diffInHours < 24) {
            return '<span class="text-[10px] font-semibold text-rose-600 animate-pulse">' . $bidEnd->diff(now())->format('%Hh %Im') . '</span>';
        }

        $days = (int) now()->diffInDays($bidEnd);
        return '<span class="text-[10px] font-semibold text-emerald-600">' . $days . ' days</span>';
    }

    /**
     * Build status badge HTML (NEW/OK/NG).
     */
    private function buildStatusBadgeHtml(Product $product): string
    {
        $colorClass = match ($product->status) {
            'OK' => 'bg-green-100 text-green-800',
            'NEW' => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800',
        };

        return '<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium ' . $colorClass . '">' . ($product->status ?? '-') . '</span>';
    }

    // =========================================================================
    // SHOW
    // =========================================================================

    /**
     * Get product details for show page.
     */
    public function getProductForShow(Product $product): array
    {
        $product->load(['category', 'bids.user']);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        if (!$isAdmin) {
            $myBid = $product->bids->where('user_id', Auth::id())->first();
            $currentBid = $myBid ? $myBid->bid_amount : 0;
        } else {
            $currentBid = $product->start_bid;
        }

        return [
            'product' => $product,
            'current_bid' => $currentBid,
        ];
    }

    // =========================================================================
    // STORE BID (Reverse Auction Logic)
    // =========================================================================

    /**
     * Submit a new bid with reverse auction logic.
     *
     * @return string Success message
     * @throws \Exception If bidding has ended
     */
    public function submitBid(Product $product, float $bidAmount, int $userId): string
    {
        if (Carbon::parse($product->bid_end_datetime)->isPast()) {
            throw new \Exception('Bidding for this product has ended.');
        }

        // Create bid record
        Bid::create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'bid_amount' => $bidAmount,
            'status' => 1,
        ]);

        // Reverse auction: update start_bid if new bid is lower
        $currentStartBid = (float) $product->start_bid;

        if ($currentStartBid == 0 || $bidAmount < $currentStartBid) {
            $product->start_bid = $bidAmount;
            $product->id_winner = $userId;
            $product->save();
        } elseif ($currentStartBid == 0 && $product->bids()->exists()) {
            // Self-healing: recalculate from history
            $minBid = $product->bids()->min('bid_amount');
            $product->start_bid = $minBid;
            $winnerBid = $product->bids()->orderBy('bid_amount', 'asc')->first();
            if ($winnerBid) {
                $product->id_winner = $winnerBid->user_id;
            }
            $product->save();
        }

        // Clear cache
        Cache::forget('unbidden_count_' . $userId);

        return 'Your offer has been successfully sent!';
    }

    // =========================================================================
    // CRUD
    // =========================================================================

    /**
     * Store a new product.
     */
    public function storeProduct(array $data): Product
    {
        return $this->repository->create([
            'category_id' => $data['category_id'],
            'name' => $data['item_name'],
            'description' => $data['item_description'],
            'NoIDPartNo' => $data['no_id_part_no'],
            'qty' => $data['qty'],
            'oem' => $data['oem'] ?? null,
            'date_created' => now(),
            'bid_end_datetime' => $data['bid_end_datetime'],
            'start_bid' => 0,
            'status' => 'NEW',
        ]);
    }

    /**
     * Update existing product (including file upload handling).
     */
    public function updateProduct(Product $product, array $data, $file = null): bool
    {
        $updateData = [
            'category_id' => $data['category_id'],
            'name' => $data['item_name'],
            'description' => $data['item_description'],
            'NoIDPartNo' => $data['no_id_part_no'],
            'qty' => $data['qty'],
            'oem' => $data['oem'] ?? null,
            'bid_end_datetime' => $data['bid_end_datetime'],
        ];

        // Admin-only fields
        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
        }
        if (isset($data['quotation_no'])) {
            $updateData['quotation_no'] = $data['quotation_no'] ?: '';
        }
        if (array_key_exists('id_winner', $data)) {
            $updateData['id_winner'] = $data['id_winner'] ?: null;
        }

        // Handle file upload
        if ($file) {
            // Delete old file
            if ($product->quo_temp) {
                $oldPath = public_path('quotation/' . $product->quo_temp);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $extension = $file->getClientOriginalExtension();
            $fileName = 'QUO-TEMP-' . time() . '-' . Str::random(10) . '.' . $extension;
            $file->move(public_path('quotation'), $fileName);
            $updateData['quo_temp'] = $fileName;
        }

        return $this->repository->update($product, $updateData);
    }

    /**
     * Delete a product.
     */
    public function deleteProduct(Product $product): bool
    {
        return $this->repository->delete($product);
    }

    /**
     * Get all categories.
     */
    public function getAllCategories()
    {
        return $this->repository->getAllCategories();
    }

    // =========================================================================
    // MY BIDS
    // =========================================================================

    /**
     * Get paginated bids for the authenticated user (or all for admin).
     */
    public function getMyBids(?string $search, int $userId): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Bid::query();

        if ($user && $user->isAdmin()) {
            $query->whereHas('user', function ($q) {
                $q->where('type', '2');
            })->with(['product', 'user']);
        } else {
            $query->where('user_id', $userId)->with(['product']);
        }

        if ($search) {
            $query->where(function ($q) use ($search, $user) {
                $q->whereHas('product', function ($p) use ($search) {
                    $p->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
                if ($user && $user->isAdmin()) {
                    $q->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }

        return $query->orderBy('date_created', 'desc')->paginate(50);
    }

    // =========================================================================
    // WIN PRODUCTS
    // =========================================================================

    /**
     * Get won products filtered by status (waiting/complete/all).
     */
    public function getWinProducts(string $status, int $userId): \Illuminate\Database\Eloquent\Collection
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Product::with(['category', 'quotation', 'winner', 'bids'])
            ->where('bid_end_datetime', '<', now())
            ->whereNotNull('id_winner')
            ->where('id_winner', '!=', '');

        if (!$user || !$user->isAdmin()) {
            $query->where('id_winner', $userId)->where('status', 'OK');
        }

        if ($status === 'complete') {
            $query->whereNotNull('quotation_no')->where('quotation_no', '!=', '');
        } elseif ($status === 'waiting') {
            $query->where(function ($q) {
                $q->whereNull('quotation_no')->orWhere('quotation_no', '');
            });
        }

        return $query->orderBy('bid_end_datetime', 'desc')->limit(500)->get();
    }
}
