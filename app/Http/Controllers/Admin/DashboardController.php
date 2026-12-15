<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Support\Settings;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $threshold = Settings::lowStockThreshold();

        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'revenue' => (float) Order::where('status', '!=', 'Annullato')->sum('total'),
            'pending' => Order::whereIn('status', ['In lavorazione', 'Spedito'])->count(),
            'low_stock' => Product::lowStock()->count(),
        ];

        $recentOrders = Order::withCount('items')->latest()->take(6)->get();
        $lowStock = Product::with('category')->lowStock()->orderBy('stock')->take(5)->get();
        $topProducts = Product::with('category')->orderByDesc('reviews_count')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock', 'topProducts', 'threshold'));
    }
}
