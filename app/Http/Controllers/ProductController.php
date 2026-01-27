<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Bid;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of active bidding products.
     */
    public function index()
    {
        $products = Product::with(['category', 'bids'])
            ->where('bid_end_datetime', '>', now())
            ->orderBy('bid_end_datetime', 'desc')
            ->get();

        return view('products.index', compact('products'));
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
            // Admin: Melihat harga terendah aktual (Regular Price) atau Start Bid
            $current_bid = ($product->regular_price > 0) ? $product->regular_price : $product->start_bid;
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
        // Update HANYA jika bid baru LEBIH KECIL dari start_bid saat ini.
        $newBidAmount = $request->bid_amount;

        if ($newBidAmount < $product->start_bid) {
            $product->start_bid = $newBidAmount;
            $product->id_winner = Auth::id(); // Update pemenang sementara ke user ini
            $product->save();
        }

        // Note: Data bid tetap tersimpan di tabel `bids` sebagai history walau tidak mengupdate regular_price

        return back()->with('success', $message);
    }
    /**
     * Display a listing of the authenticated user's bids.
     */
    public function myBids()
    {
        $bids = Bid::where('user_id', Auth::id())
            ->with(['product' => function ($query) {
                // Ensure we call the accessor or select necessary fields if needed
                // But normally 'product' relation is enough.
                // We might want to compute status expiration here or in view.
            }])
            ->orderBy('date_created', 'desc')
            ->get();

        return view('my-bids', compact('bids'));
    }

    public function winProducts(Request $request)
    {
        $status = $request->query('status', 'all');
        $userId = Auth::id();

        // Ambil produk yang:
        // 1. Sudah habis waktunya (CLOSE)
        // 2. Anda tercatat sebagai Pemenang (id_winner)
        $query = Product::with(['category'])
            ->where('bid_end_datetime', '<', now())
            ->where('id_winner', $userId);

        // Terapkan Filter Status (Waiting/Complete)
        if ($status === 'complete') {
            $query->where(function ($q) {
                $q->whereNotNull('quo_temp')->where('quo_temp', '!=', '')
                    ->orWhereNotNull('quotation_no')->where('quotation_no', '!=', '');
            });
        } elseif ($status === 'waiting') {
            $query->where(function ($q) {
                $q->where(function ($sq) {
                    $sq->whereNull('quo_temp')->orWhere('quo_temp', '=', '');
                })->where(function ($sq) {
                    $sq->whereNull('quotation_no')->orWhere('quotation_no', '=', '');
                });
            });
        }

        $products = $query->orderBy('bid_end_datetime', 'desc')->get();

        return view('products.win', compact('products', 'status'));
    }
}
