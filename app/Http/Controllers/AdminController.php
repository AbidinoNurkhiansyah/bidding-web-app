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
            'products_count' => Product::count(),
            'bids_count' => Bid::count(),
            'users_count' => User::count(),
            'categories_count' => Category::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
