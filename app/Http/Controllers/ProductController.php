<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Bid;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;

class ProductController extends Controller
{
    /**
     * Display a listing of active bidding products.
     */
    public function index(Request $request)
    {
        // Default filter: 'active' (New/Running)
        $filter = $request->input('filter', 'active');
        $search = $request->input('search'); // Initialize search variable

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Product::with(['category', 'bids']);

        // Admin Filter Logic
        if ($user && $user->isAdmin()) {
            if ($filter === 'finish') {
                $query->where('bid_end_datetime', '<=', now());
            } elseif ($filter === 'new') { // 'new' here means Active/Running
                $query->where('bid_end_datetime', '>', now());
            } elseif ($filter === 'all') {
                // No date filter, show everything
            } else {
                // Default fallback if invalid filter, show active
                $query->where('bid_end_datetime', '>', now());
            }
        } else {
            // Non-admin always sees active only
            $query->where('bid_end_datetime', '>', now());
        }

        // Search Logic
        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('NoIDPartNo', 'like', "%{$search}%");
            });
        }

        // Dynamic Sorting based on filter
        if ($filter === 'finish' || $filter === 'all') {
            $query->orderBy('bid_end_datetime', 'desc'); // History: Show recent first
        } else {
            $query->orderBy('bid_end_datetime', 'asc'); // Active: Show ending soonest first
        }

        $products = $query->paginate(50);
        $categories = \App\Models\Category::all();

        return view('products.index', compact('products', 'categories', 'filter', 'search'));
    }

    /**
     * Export products to Excel.
     */
    public function export(Request $request)
    {
        $filter = $request->input('filter', 'active');
        $search = $request->input('search');

        $fileName = 'Bidding Product List - ' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        return Excel::download(new ProductsExport($filter, $search), $fileName);
    }

    /**
     * Display the specified product and its bidding status.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'bids.user']);

        // Logic Price Display
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user && !$user->isAdmin()) {
            // User/Supplier: HANYA melihat bid mereka sendiri
            $myBid = $product->bids->where('user_id', Auth::id())->first();
            $current_bid = $myBid ? $myBid->bid_amount : 0;
        } else {
            // Admin: Melihat harga terendah aktual (Start Bid menyimpan harga terendah saat ini)
            // SELF-HEALING: Disabled sementara karena menyebabkan Network Error pada GET request
            /*
            if ($product->start_bid > 0 && $product->bids()->count() == 0) {
                try {
                    $product->start_bid = 0;
                    // $product->id_winner = null; 
                    $product->save();
                } catch (\Exception $e) {
                }
            }
            */
            $current_bid = $product->start_bid;
        }

        return view('products.show', compact('product', 'current_bid'));
    }

    /**
     * Submit a new bid.
     */
    public function storeBid(Request $request, Product $product)
    {
        $request->validate([
            'bid_amount' => 'required|numeric|min:0',
        ]);

        // Logic Reverse Auction: User bebas input berapapun.
        // Tidak ada batasan harus lebih kecil (sesuai request user "supplier lain bisa mengisi bid brp saja")
        // Tapi "yang paling kecil yang ditampilkan".

        if (Carbon::parse($product->bid_end_datetime)->isPast()) {
            return back()->with('error', 'Bidding for this product has ended.');
        }

        Bid::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'bid_amount' => $request->bid_amount,
            'status' => 1, // 1=bid
        ]);
        $message = 'Your offer has been successfully sent!';

        // Logika Update Start Bid (Acuan Harga Terendah)
        // Jika start_bid 0 (belum ada bid), bid berapapun akan menjadi start_bid.
        // Jika sudah ada (start_bid > 0), hanya update jika bid baru LEBIH KECIL.
        $newBidAmount = $request->bid_amount;

        $currentStartBid = (float) $product->start_bid;
        $newBidVal = (float) $request->bid_amount;

        // Logika Reverse Auction (Cari Terendah):
        // Update jika: Start Bid masih 0 (belum ada) ATAU Bid Baru < Start Bid Sekarang
        if ($currentStartBid == 0 || $newBidVal < $currentStartBid) {
            $product->start_bid = $newBidVal;
            $product->id_winner = Auth::id(); // Update pemenang sementara ke user ini
            $product->save();
        } elseif ($currentStartBid == 0 && $product->bids()->exists()) {
            // SELF-HEALING: Jika logic gagal sebelumnya tapi ada bid dalam history
            $minBid = $product->bids()->min('bid_amount');
            $product->start_bid = $minBid;

            // Update winner dari user pemilik min bid
            $winnerBid = $product->bids()->orderBy('bid_amount', 'asc')->first();
            if ($winnerBid) {
                $product->id_winner = $winnerBid->user_id;
            }
            $product->save();
        }

        // Note: Data bid tetap tersimpan di tabel `bids` sebagai history walau tidak mengupdate regular_price

        // Clear navigation cache for the user
        Cache::forget('unbidden_count_' . Auth::id());

        return back()->with('success', $message);
    }
    /**
     * Display a listing of the authenticated user's bids.
     */
    public function myBids(Request $request)
    {
        $userId = Auth::id();
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $search = $request->input('search');

        $query = Bid::query();

        if ($user && $user->isAdmin()) {
            // Admin sees history of all TYPE 2 users (Bidders)
            $query->whereHas('user', function ($q) {
                $q->where('type', '2');
            })->with(['product', 'user']);
        } else {
            // Regular user sees only their bids
            $query->where('user_id', $userId)->with(['product']);
        }

        // Apply Search Logic
        if ($search) {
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

        // Handle Export
        if ($request->has('export') && $request->export == 'excel') {
            $timestamp = now()->format('Y-m-d_H-i-s');
            return Excel::download(new \App\Exports\MyBidsExport($search), "my-bids-{$timestamp}.xlsx");
        }

        $bids = $query->orderBy('date_created', 'desc')->paginate(50);

        return view('my-bids', compact('bids', 'search'));
    }

    public function winProducts(Request $request)
    {
        $status = $request->query('status', 'waiting');
        $userId = Auth::id();
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Product::with(['category', 'quotation', 'winner', 'bids'])
            ->where('bid_end_datetime', '<', now())
            ->whereNotNull('id_winner')
            ->where('id_winner', '!=', '');

        if (!$user || !$user->isAdmin()) {
            // Regular user: Only their VALID wins (Status OK)
            $query->where('id_winner', $userId)
                ->where('status', 'OK');
        }
        // Admin: Sees All wins (to validate/change status)

        // Terapkan Filter Status (Waiting/Complete)
        if ($status === 'complete') {
            $query->whereNotNull('quotation_no')->where('quotation_no', '!=', '');
        } elseif ($status === 'waiting') {
            $query->where(function ($q) {
                $q->whereNull('quotation_no')->orWhere('quotation_no', '');
            });
        }

        $products = $query->orderBy('bid_end_datetime', 'desc')
            ->limit(500)
            ->get();

        return view('products.win', compact('products', 'status'));
    }

    // CRUD Methods for Admin
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $categories = \App\Models\Category::all(); // Assuming Category model exists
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

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->item_name,
            'description' => $request->item_description,
            'NoIDPartNo' => $request->no_id_part_no,
            'qty' => $request->qty,
            'oem' => $request->oem,
            'date_created' => now(),
            'bid_end_datetime' => $request->bid_end_datetime,
            'start_bid' => 0,
            'status' => 'NEW',
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    public function edit(Request $request, Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $categories = \App\Models\Category::all();
        $filter = $request->query('filter', 'new'); // Default to 'new' if not present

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
            'no_id_part_no' => 'required',
            'qty' => 'required|numeric|min:1',
            'bid_end_datetime' => 'required|date',
            'status' => 'nullable|in:NEW,OK,CLOSED',
            'quotation_no' => 'nullable|string',
            'quo_temp' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
        ]);

        $updateData = [
            'category_id' => $request->category_id,
            'name' => $request->item_name,
            'description' => $request->item_description,
            'NoIDPartNo' => $request->no_id_part_no,
            'qty' => $request->qty,
            'oem' => $request->oem,
            'bid_end_datetime' => $request->bid_end_datetime,
        ];

        // Add admin-only fields if provided
        if ($request->has('status')) {
            $updateData['status'] = $request->status;
        }
        if ($request->filled('quotation_no')) {
            $updateData['quotation_no'] = $request->quotation_no;
        } elseif ($request->has('quotation_no')) {
            // If field exists but empty, set to empty string instead of null
            $updateData['quotation_no'] = '';
        }


        // Handle quo_temp file upload
        if ($request->hasFile('quo_temp')) {
            $file = $request->file('quo_temp');

            // Delete old file if exists
            if ($product->quo_temp) {
                $oldPath = public_path('quotation/' . $product->quo_temp);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Generate unique filename
            $extension = $file->getClientOriginalExtension();
            $fileName = 'QUO-TEMP-' . time() . '-' . \Illuminate\Support\Str::random(10) . '.' . $extension;

            // Move file to public/quotation
            $file->move(public_path('quotation'), $fileName);

            $updateData['quo_temp'] = $fileName;
        }

        $product->update($updateData);

        $redirectParams = [];
        if ($request->filled('filter')) {
            $redirectParams['filter'] = $request->filter;
        }

        return redirect()->route('products.index', $redirectParams)->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }
}
