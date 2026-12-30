<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->get();

        $categories = Category::where('status', 1)
            ->withCount('products')
            ->get();

        $featuredProducts = Product::with(['category', 'images'])
            ->where('status', 1)
            ->where('is_featured', 1)
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with(['category', 'images'])
            ->where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('banners', 'categories', 'featuredProducts', 'latestProducts'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:20',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        ContactInquiry::create($validated);

        return back()->with('success', 'Thank you! Your inquiry has been submitted. Our team will contact you shortly.');
    }
}
