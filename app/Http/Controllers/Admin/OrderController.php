<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:'.implode(',', Order::STATUSES)],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $orders = Order::query()
            ->withCount('items')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['q'] ?? null, function ($q, $term) {
                $like = '%'.mb_strtolower($term).'%';

                $q->where(function ($inner) use ($like) {
                    $inner->whereRaw('lower(number) like ?', [$like])
                        ->orWhereRaw('lower(email) like ?', [$like])
                        ->orWhereRaw('lower(full_name) like ?', [$like]);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => $filters,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load('items');

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Order::STATUSES)],
        ]);

        $order->load('items');
        $previous = $order->status;
        $status = $data['status'];

        DB::transaction(function () use ($order, $previous, $status) {
            if ($previous === $status) {
                return;
            }

            if ($status === 'Annullato') {
                $this->restoreStock($order);
            } elseif ($previous === 'Annullato') {
                $this->removeStock($order);
            }

            $order->update(['status' => $status]);
        });

        $message = "Stato dell'ordine {$order->number} aggiornato: {$status}.";

        if ($status === 'Annullato' && $previous !== 'Annullato') {
            $message .= ' Le scorte sono tornate in magazzino.';
        }

        if ($previous === 'Annullato' && $status !== 'Annullato') {
            $message .= " Le scorte sono state scalate di nuovo dall'ordine.";
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', $message);
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->product_id) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }
        }
    }

    private function removeStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $product = Product::lockForUpdate()->find($item->product_id);

            if (! $product) {
                continue;
            }

            if ($product->stock < $item->quantity) {
                throw ValidationException::withMessages([
                    'status' => "Scorte insufficienti per «{$product->name}»: servono {$item->quantity} pezzi, ne restano {$product->stock}.",
                ]);
            }

            $product->decrement('stock', $item->quantity);
        }
    }
}
