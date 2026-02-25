<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        $filter = $this->productService->resolveFilter(
            $request->input('filter'),
            $request->filled('start_date') || $request->filled('end_date')
        );
        $search = $request->input('search');

        // Initial View Load (Non-AJAX)
        if (!$request->ajax()) {
            $products = collect([]);
            $categories = $this->productService->getAllCategories();
            return view('products.index', compact('products', 'categories', 'filter', 'search'));
        }

        // --- DataTables Server-Side Processing ---
        $filters = [
            'filter' => $filter,
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'category' => $request->input('category'),
            'status' => $request->input('status'),
        ];

        $result = $this->productService->getProductsForDataTables(
            $filters,
            $request->input('search.value'),
            $request->input('order.0'),
            (int) $request->input('start', 0),
            (int) $request->input('length', 10)
        );

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => $result['data'],
        ]);
    }

    /**
     * Export products to Excel.
     */
    public function export(Request $request)
    {
        $filter = $this->productService->resolveFilter(
            $request->input('filter'),
            $request->filled('start_date') || $request->filled('end_date')
        );

        $fileName = 'Bidding Product List - ' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(
            new ProductsExport($filter, $request->input('search'), $request->input('start_date'), $request->input('end_date')),
            $fileName
        );
    }

    /**
     * Import products from Excel.
     */
    public function import(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new \App\Imports\ProductsImport, $request->file('excel_file'));
            return redirect()->route('products.index')->with('success', 'Products imported successfully!');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error', 'Error importing data: ' . $e->getMessage());
        }
    }

    public function show(Product $product)
    {
        $data = $this->productService->getProductForShow($product);
        return view('products.show', $data);
    }


    public function storeBid(Request $request, Product $product)
    {
        $request->validate([
            'bid_amount' => 'required|numeric|min:0',
        ]);

        try {
            $message = $this->productService->submitBid(
                $product,
                (float) $request->bid_amount,
                Auth::id()
            );
            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function myBids(Request $request)
    {
        // Server-Side DataTables
        if ($request->ajax()) {
            $result = $this->productService->getMyBidsForDataTables($request->all(), Auth::id());
            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => $result['recordsTotal'],
                'recordsFiltered' => $result['recordsFiltered'],
                'data' => $result['data'],
            ]);
        }

        $search = $request->input('search');

        // Handle Export
        if ($request->has('export') && $request->export == 'excel') {
            $timestamp = now()->format('Y-m-d_H-i-s');
            return Excel::download(new \App\Exports\MyBidsExport($search), "my-bids-{$timestamp}.xlsx");
        }

        return view('my-bids');
    }

    /**
     * Display won products.
     */
    public function winProducts(Request $request)
    {
        $status = $request->query('status', 'waiting');

        if ($request->ajax()) {
            $input = $request->all();

            $result = $this->productService->getWinProductsForDataTables($input, Auth::id());
            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => $result['recordsTotal'],
                'recordsFiltered' => $result['recordsFiltered'],
                'data' => $result['data'],
            ]);
        }

        return view('products.win', ['products' => collect(), 'status' => $status]);
    }

    public function exportWinProducts(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');

        $timestamp = now()->format('Y-m-d_H-i-s');
        return Excel::download(new \App\Exports\WinProductsExport($status, $search), "win-products-{$timestamp}.xlsx");
    }

    // CRUD (Admin Only)
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $categories = $this->productService->getAllCategories();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $request->validate([
            'category_id' => 'required',
            'item_name' => 'required',
            'item_description' => 'required',
            'no_id_part_no' => 'required',
            'qty' => 'required|numeric|min:1',
            'bid_end_datetime' => 'required|date|after:now',
        ]);

        $this->productService->storeProduct($request->all());

        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    public function edit(Request $request, Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $categories = $this->productService->getAllCategories();
        $filter = $request->query('filter', 'new');

        if ($request->ajax()) {
            return view('products.edit_partial', compact('product', 'categories', 'filter'));
        }

        return view('products.edit', compact('product', 'categories', 'filter'));
    }

    public function update(Request $request, Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $request->validate([
            'category_id' => 'required',
            'item_name' => 'required',
            'item_description' => 'required',
            'no_id_part_no' => 'nullable',
            'qty' => 'required|numeric|min:1',
            'bid_end_datetime' => 'required|date',
            'status' => 'nullable|in:NEW,OK,CLOSED',
            'quotation_no' => 'nullable|string',
            'id_winner' => 'nullable|string',
            'quo_temp' => 'nullable|file|mimes:pdf|max:10240',
            'start_bid' => 'nullable|numeric|min:0',
            'regular_price' => 'nullable|numeric|min:0',
        ]);

        $this->productService->updateProduct(
            $product,
            $request->all(),
            $request->file('quo_temp')
        );

        $redirectParams = [];
        if ($request->filled('filter')) {
            $redirectParams['filter'] = $request->filter;
        }

        return redirect()->route('products.index', $redirectParams)->with('success', 'Product updated successfully');
    }

    public function duplicate(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $this->productService->duplicateProduct($product);

        return redirect()->route('products.index', ['filter' => 'finish'])->with('success', 'Product repeated for bidding successfully');
    }

    public function destroy(Request $request, Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $this->productService->deleteProduct($product);

        $redirectParams = [];
        if ($request->filled('filter')) {
            $redirectParams['filter'] = $request->filter;
        }

        return redirect()->route('products.index', $redirectParams)->with('success', 'Product deleted successfully');
    }
}
