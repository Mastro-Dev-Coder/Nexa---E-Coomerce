<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(private readonly Cart $cart)
    {
    }

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Il carrello è vuoto. Aggiungi un prodotto prima di procedere.');
        }

        $user = auth()->user();

        return view('checkout.index', [
            'lines' => $this->cart->lines(),
            'user' => $user,
            'remaining' => $this->cart->remainingForFreeShipping(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Il carrello è vuoto.');
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:60'],
            'payment_method' => ['required', 'in:card,cod'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $lines = $this->cart->lines();

        $order = DB::transaction(function () use ($data, $lines, $request) {
            $subtotal = 0;

            foreach ($lines as $line) {
                $product = Product::lockForUpdate()->find($line['product']->id);

                if (! $product || $product->stock < $line['quantity']) {
                    throw new \RuntimeException('Scorte insufficienti per «'.($product->name ?? 'un prodotto').'». Aggiorna il carrello.');
                }

                $subtotal += (float) $product->price * $line['quantity'];
            }

            $subtotal = round($subtotal, 2);
            $shipping = ($subtotal <= 0 || $subtotal >= Cart::FREE_SHIPPING_THRESHOLD) ? 0.0 : Cart::SHIPPING_COST;

            $order = Order::create([
                'user_id' => $request->user()?->id,
                'number' => $this->generateNumber(),
                'status' => 'In lavorazione',
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'],
                'country' => $data['country'],
                'payment_method' => $data['payment_method'] === 'card' ? 'Carta di credito' : 'Pagamento alla consegna',
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => round($subtotal + $shipping, 2),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                $product = Product::lockForUpdate()->find($line['product']->id);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'image' => $product->image,
                    'unit_price' => $product->price,
                    'quantity' => $line['quantity'],
                    'line_total' => round((float) $product->price * $line['quantity'], 2),
                ]);

                $product->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        $this->cart->clear();
        session()->put('order_access.'.$order->number, true);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Ordine confermato! Ti abbiamo inviato un riepilogo via email.');
    }

    private function generateNumber(): string
    {
        do {
            $number = 'NX-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
