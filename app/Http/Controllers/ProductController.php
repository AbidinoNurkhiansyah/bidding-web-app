<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Bid;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    /**
     * Display a listing of active bidding products.
     */
    public function index()
    {
        $products = Product::with(['category', 'bids'])
            ->where('bid_end_datetime', '>', now())
            ->orderBy('bid_end_datetime', 'asc')
            ->get();

        $categories = \App\Models\Category::all();

        return view('products.index', compact('products', 'categories'));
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

        if ($product->start_bid == 0 || $newBidAmount < $product->start_bid) {
            $product->start_bid = $newBidAmount;
            $product->id_winner = Auth::id(); // Update pemenang sementara ke user ini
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
    public function myBids()
    {
        $userId = Auth::id();
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user && $user->isAdmin()) {
            // Admin sees history of all TYPE 2 users (Bidders)
            $bids = Bid::whereHas('user', function ($q) {
                $q->where('type', '2');
            })
                ->with(['product', 'user']) // Eager load user to display name
                ->orderBy('date_created', 'desc')
                ->limit(500)
                ->get();
        } else {
            // Regular user sees only their bids
            $bids = Bid::where('user_id', $userId)
                ->with(['product'])
                ->orderBy('date_created', 'desc')
                ->limit(500)
                ->get();
        }

        return view('my-bids', compact('bids'));
    }

    public function winProducts(Request $request)
    {
        $status = $request->query('status', 'waiting');
        $userId = Auth::id();
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $query = Product::with(['category', 'quotation', 'winner', 'bids'])
            ->where('bid_end_datetime', '<', now())
            ->whereNotNull('id_winner');

        if (!$user || !$user->isAdmin()) {
            // Regular user: Only their wins
            $query->where('id_winner', $userId);
        }
        // Admin: Sees All wins (no id_winner filter)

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
            'bid_start_datetime' => 'required|date',
            'bid_end_datetime' => 'required|date|after:bid_start_datetime',
            'start_bid' => 'required|numeric|min:0',
        ]);

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->item_name,
            'description' => $request->item_description,
            'NoIDPartNo' => $request->no_id_part_no,
            'qty' => $request->qty,
            'oem' => $request->oem,
            'date_created' => $request->bid_start_datetime,
            'bid_end_datetime' => $request->bid_end_datetime,
            'start_bid' => $request->start_bid,
            'status' => 'NEW', // Default status for new products
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    public function edit(Request $request, Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) abort(403);

        $categories = \App\Models\Category::all();
        if ($request->ajax()) {
            return view('products.edit_partial', compact('product', 'categories'));
        }

        return view('products.edit', compact('product', 'categories'));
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
            'bid_start_datetime' => 'required|date',
            'bid_end_datetime' => 'required|date|after:bid_start_datetime',
            // start_bid logic? Usually kept as is unless corrected
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->item_name,
            'description' => $request->item_description,
            'NoIDPartNo' => $request->no_id_part_no,
            'qty' => $request->qty,
            'oem' => $request->oem,
            'date_created' => $request->bid_start_datetime,
            'bid_end_datetime' => $request->bid_end_datetime,
            'start_bid' => $request->start_bid,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully');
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
