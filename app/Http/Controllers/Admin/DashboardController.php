<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Cart;
use App\Models\Category;
use App\Models\ContactInquiry;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('status', 1)->count(),
            'total_categories' => Category::count(),
            'active_banners' => Banner::where('status', 1)->count(),
            'total_customers' => User::where('is_admin', 0)->count(),
            'active_cart_users' => Cart::distinct('user_id')->count('user_id'),
            'total_inquiries' => ContactInquiry::count(),
            'low_stock_count' => Product::where('stock_qty', '<=', 15)->count(),
        ];

        $lowStockProducts = Product::with('category')
            ->where('stock_qty', '<=', 15)
            ->orderBy('stock_qty', 'asc')
            ->take(5)
            ->get();

        $recentProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        $recentInquiries = ContactInquiry::latest()
            ->take(5)
            ->get();

        $categorySummary = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'lowStockProducts',
            'recentProducts',
            'recentInquiries',
            'categorySummary'
        ));
    }
}
