<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * All Products listing with Search, Category, Weight Unit & Sort filters
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images'])->where('status', 1);

        // Keyword search (matches product name, description, packing label, SKU, or category)
        if ($request->filled('q')) {
            $searchTerm = trim($request->q);
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('short_description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('packing_label', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('weight_unit', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('category', function ($catQ) use ($searchTerm) {
                      $catQ->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // Filter by category slug
        if ($request->filled('category')) {
            $query->whereHas('category', function ($catQ) use ($request) {
                $catQ->where('slug', $request->category);
            });
        }

        // Filter by packing unit (kg, g, ltr, ml, pcs)
        if ($request->filled('unit')) {
            $query->where('weight_unit', $request->unit);
        }

        // Sorting
        switch ($request->get('sort')) {
            case 'price_low':
                $query->orderBy('sale_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('sale_price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', 1)->withCount('products')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Live AJAX Search Suggestions for Navbar Search Bar
     */
    public function suggestions(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $products = Product::where('status', 1)
            ->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                      ->orWhere('packing_label', 'LIKE', "%{$q}%");
            })
            ->select('id', 'name', 'slug', 'packing_label', 'sale_price', 'thumbnail')
            ->take(6)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'packing' => $item->formatted_packing,
                    'price' => number_format($item->sale_price, 2),
                    'url' => route('products.details', $item->slug),
                    'image' => $item->thumbnail_url,
                ];
            });

        return response()->json($products);
    }

    /**
     * Category-Specific Products Page
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->where('status', 1)->firstOrFail();

        $products = Product::with(['category', 'images'])
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->latest()
            ->paginate(12);

        $categories = Category::where('status', 1)->withCount('products')->get();

        return view('products.category', compact('category', 'products', 'categories'));
    }

    /**
     * Single Product Details Page with Multiple Images Slider
     */
    public function show($slug)
    {
        $product = Product::with(['category', 'images'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $relatedProducts = Product::with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->take(4)
            ->get();

        return view('products.details', compact('product', 'relatedProducts'));
    }
}
