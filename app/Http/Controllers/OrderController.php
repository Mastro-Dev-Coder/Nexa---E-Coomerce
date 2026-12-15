<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::withCount('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $isOwner = $order->user_id !== null && $request->user()?->id === $order->user_id;
        $hasSessionAccess = (bool) session('order_access.'.$order->number);

        abort_unless($isOwner || $hasSessionAccess, 403);

        $order->load('items');

        return view('orders.show', [
            'order' => $order,
            'justPlaced' => $hasSessionAccess && session()->has('success'),
        ]);
    }
}
