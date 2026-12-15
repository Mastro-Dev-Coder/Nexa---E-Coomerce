<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly Cart $cart)
    {
    }

    public function index(): View
    {
        $lines = $this->cart->lines();

        $suggestions = Product::with('category')
            ->available()
            ->whereNotIn('id', $lines->pluck('product.id')->all() ?: [0])
            ->orderByDesc('rating')
            ->take(4)
            ->get();

        return view('cart.index', [
            'lines' => $lines,
            'suggestions' => $suggestions,
            'remaining' => $this->cart->remainingForFreeShipping(),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if (! $product->inStock()) {
            return back()->with('error', 'Questo prodotto non è disponibile al momento.');
        }

        $this->cart->add($product->id, (int) ($data['quantity'] ?? 1));

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', "«{$product->name}» è stato aggiunto al carrello.");
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $this->cart->update($productId, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('success', 'Carrello aggiornato.');
    }

    public function remove(int $productId): RedirectResponse
    {
        $this->cart->remove($productId);

        return redirect()->route('cart.index')->with('success', 'Prodotto rimosso dal carrello.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('success', 'Carrello svuotato.');
    }
}
