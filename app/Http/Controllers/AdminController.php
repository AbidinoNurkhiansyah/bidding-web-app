<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Bid;
use App\Models\User;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'products_count' => Product::where('bid_end_datetime', '>', now())->count(), // Prodk yang sedang berjalan
            'bids_count' => Bid::whereHas('product', function ($q) {
                $q->where('bid_end_datetime', '>', now())
                    ->where('status', 'NEW');
            })->count(), // Bid pada produk yang sedang berjalan dan berstatus NEW
            'users_count' => User::count(),
            'categories_count' => Category::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
