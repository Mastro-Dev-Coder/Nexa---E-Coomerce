<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'in_stock' => ['nullable', 'in:1'],
            'sort' => ['nullable', 'in:featured,price_asc,price_desc,rating,newest,discount'],
        ]);

        $query = Product::with('category')
            ->search($filters['q'] ?? null)
            ->inCategory($filters['category'] ?? null);

        if (isset($filters['min'])) {
            $query->where('price', '>=', $filters['min']);
        }

        if (isset($filters['max'])) {
            $query->where('price', '<=', $filters['max']);
        }

        if (isset($filters['rating'])) {
            $query->where('rating', '>=', $filters['rating']);
        }

        if (! empty($filters['in_stock'])) {
            $query->available();
        }

        match ($filters['sort'] ?? 'featured') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('reviews_count'),
            'newest' => $query->latest(),
            'discount' => $query->onSale()->orderByRaw('(compare_price - price) / compare_price desc'),
            default => $query->orderByDesc('is_featured')->orderByDesc('rating'),
        };

        $products = $query->paginate(9)->withQueryString();
        $categories = Category::withCount('products')->orderBy('sort_order')->get();
        $activeCategory = $categories->firstWhere('slug', $filters['category'] ?? null);

        return view('products.index', compact('products', 'categories', 'filters', 'activeCategory'));
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'reviews' => fn ($q) => $q->latest()->take(10)]);

        $related = Product::with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->available()
            ->orderByDesc('rating')
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $related = $related->concat(
                Product::with('category')
                    ->where('category_id', '!=', $product->category_id)
                    ->whereKeyNot($product->id)
                    ->available()
                    ->orderByDesc('rating')
                    ->take(4 - $related->count())
                    ->get()
            );
        }

        $distribution = $product->reviews()
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        return view('products.show', compact('product', 'related', 'distribution'));
    }
}
