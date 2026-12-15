<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestockController extends Controller
{
    public function index(): View
    {
        $threshold = Settings::lowStockThreshold();
        $target = Settings::restockTarget();

        $products = Product::with('category')
            ->lowStock()
            ->orderBy('stock')
            ->orderBy('name')
            ->get();

        $suggestedPieces = $products->sum(fn (Product $product) => $product->reorderQuantity());

        return view('admin.restock.index', [
            'products' => $products,
            'threshold' => $threshold,
            'target' => $target,
            'suggestedPieces' => $suggestedPieces,
            'outOfStock' => $products->where('stock', 0)->count(),
            'customThresholds' => Product::whereNotNull('low_stock_threshold')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $quantities = collect($data['quantities'])
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn (int $quantity) => $quantity > 0);

        if ($quantities->isEmpty()) {
            return back()->with('error', 'Inserisci almeno una quantità da riordinare.');
        }

        $products = Product::whereIn('id', $quantities->keys())->get()->keyBy('id');

        DB::transaction(function () use ($quantities, $products) {
            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if ($product) {
                    $product->increment('stock', $quantity);
                }
            }
        });

        $pieces = $quantities->sum();
        $count = $products->count();

        return redirect()
            ->route('admin.restock.index')
            ->with('success', "Riordino registrato: {$pieces} pezzi aggiunti a {$count} prodotti.");
    }
}
