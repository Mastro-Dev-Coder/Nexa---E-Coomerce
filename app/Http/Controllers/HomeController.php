<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->get();

        $featured = Product::with('category')
            ->available()
            ->where('is_featured', true)
            ->orderByDesc('rating')
            ->take(8)
            ->get();

        $deals = Product::with('category')
            ->available()
            ->where('is_deal', true)
            ->orderByDesc('rating')
            ->take(4)
            ->get();

        $newArrivals = Product::with('category')
            ->available()
            ->latest()
            ->take(4)
            ->get();

        $heroProduct = Product::available()->onSale()->orderByDesc('rating')->first();

        return view('home', compact('categories', 'featured', 'deals', 'newArrivals', 'heroProduct'));
    }
}
