<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'author' => $request->user()->name,
            'rating' => $data['rating'],
            'title' => $data['title'] ?? null,
            'body' => $data['body'],
        ]);

        $stats = Review::where('product_id', $product->id)
            ->selectRaw('avg(rating) as avg_rating, count(*) as total')
            ->first();

        $product->update([
            'rating' => round((float) $stats->avg_rating, 1),
            'reviews_count' => (int) $stats->total,
        ]);

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Grazie! La tua recensione è stata pubblicata.');
    }
}
