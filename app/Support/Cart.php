<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    public const FREE_SHIPPING_THRESHOLD = 49.00;

    public const SHIPPING_COST = 4.90;

    public const SESSION_KEY = 'cart';

    /** @return array<int, int> */
    public function raw(): array
    {
        $items = session(self::SESSION_KEY, []);

        return is_array($items) ? $items : [];
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $product = Product::find($productId);

        if (! $product || $product->stock < 1) {
            return;
        }

        $items = $this->raw();
        $current = (int) ($items[$productId] ?? 0);
        $items[$productId] = max(1, min($current + max(1, $quantity), $product->stock));

        session()->put(self::SESSION_KEY, $items);
    }

    public function update(int $productId, int $quantity): void
    {
        $items = $this->raw();

        if (! array_key_exists($productId, $items)) {
            return;
        }

        if ($quantity < 1) {
            unset($items[$productId]);
            session()->put(self::SESSION_KEY, $items);

            return;
        }

        $product = Product::find($productId);
        $items[$productId] = min($quantity, max(1, (int) ($product->stock ?? 1)));

        session()->put(self::SESSION_KEY, $items);
    }

    public function remove(int $productId): void
    {
        $items = $this->raw();
        unset($items[$productId]);
        session()->put(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: float}>
     */
    public function lines(): Collection
    {
        $items = $this->raw();

        if ($items === []) {
            return collect();
        }

        $products = Product::with('category')->whereIn('id', array_keys($items))->get()->keyBy('id');

        return collect($items)
            ->map(function ($quantity, $productId) use ($products) {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                $quantity = (int) $quantity;

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => round((float) $product->price * $quantity, 2),
                ];
            })
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function subtotal(): float
    {
        return round($this->lines()->sum('line_total'), 2);
    }

    public function shipping(): float
    {
        $subtotal = $this->subtotal();

        if ($subtotal <= 0 || $subtotal >= self::FREE_SHIPPING_THRESHOLD) {
            return 0.0;
        }

        return self::SHIPPING_COST;
    }

    public function total(): float
    {
        return round($this->subtotal() + $this->shipping(), 2);
    }

    public function isEmpty(): bool
    {
        return $this->lines()->isEmpty();
    }

    public function remainingForFreeShipping(): float
    {
        return max(0, round(self::FREE_SHIPPING_THRESHOLD - $this->subtotal(), 2));
    }
}
