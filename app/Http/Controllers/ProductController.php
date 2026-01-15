<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Bid;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of active bidding products.
     */
    public function index()
    {
        $products = Product::with(['category', 'bids'])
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

        $current_bid = $product->bids()->max('bid_amount') ?? $product->start_bid;

        return view('products.show', compact('product', 'current_bid'));
    }

    /**
     * Submit a new bid.
     */
    public function storeBid(Request $request, Product $product)
    {
        $request->validate([
            'bid_amount' => 'required|numeric',
        ]);

        $min_bid = ($product->bids()->max('bid_amount') ?? $product->start_bid) + 0.01;

        if ($request->bid_amount < $min_bid) {
            return back()->with('error', 'Bid Anda harus lebih besar dari penawaran saat ini (min: ' . number_format($min_bid, 2) . ').');
        }

        if (Carbon::parse($product->bid_end_datetime)->isPast()) {
            return back()->with('error', 'Bidding untuk produk ini sudah berakhir.');
        }

        // Check if user already has a bid for this product
        $existingBid = Bid::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingBid) {
            $existingBid->update([
                'bid_amount' => $request->bid_amount,
                // optionally update updated_at if you want to track when they changed it, Laravel does this automatically
            ]);
            $message = 'Penawaran Anda berhasil diperbarui!';
        } else {
            Bid::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'bid_amount' => $request->bid_amount,
                'status' => 1, // 1=bid
            ]);
            $message = 'Penawaran Anda berhasil dikirim!';
        }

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
}
