@extends('layouts.app')

@section('title', 'Ordine '.$order->number.' — Nexa')

@section('content')
    <div class="container-page py-8">
        @if ($justPlaced)
            <div class="mb-6 flex flex-col items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 sm:flex-row sm:items-center">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-emerald-600 text-white"><x-icon name="check" class="h-5 w-5" /></span>
                <div>
                    <h1 class="text-lg font-bold text-emerald-900">Grazie! Il tuo ordine è confermato.</h1>
                    <p class="text-sm text-emerald-800">Ti abbiamo inviato una email di riepilogo a {{ $order->email }}. Riceverai il pacco entro {{ $order->created_at->copy()->addDays(2)->format('d/m') }}.</p>
                </div>
            </div>
        @endif

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Ordine {{ $order->number }}</h2>
                <p class="mt-1 text-sm text-gray-500">Effettuato il {{ $order->created_at->format('d/m/Y \a\l\l\e H:i') }} · {{ $order->items->sum('quantity') }} articoli</p>
            </div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $order->status }}</span>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
            <div class="card divide-y divide-gray-100">
                @foreach ($order->items as $item)
                    <div class="flex items-center gap-4 p-4 sm:p-5">
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-gray-50">
                            @if ($item->image)
                                <img src="{{ asset('images/products/'.$item->image) }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold leading-snug">{{ $item->product_name }}</p>
                            <p class="mt-0.5 text-xs text-gray-500">Q.tà {{ $item->quantity }} · {{ \App\Support\Money::format($item->unit_price) }} cad.</p>
                        </div>
                        <p class="text-sm font-bold">{{ \App\Support\Money::format($item->line_total) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="space-y-4">
                <div class="card p-5">
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-600">Subtotale</dt><dd class="font-medium">{{ \App\Support\Money::format($order->subtotal) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-600">Spedizione</dt><dd class="font-medium">{{ (float) $order->shipping_cost > 0 ? \App\Support\Money::format($order->shipping_cost) : 'Gratuita' }}</dd></div>
                        <div class="flex justify-between border-t border-gray-100 pt-3 text-base">
                            <dt class="font-semibold">Totale</dt>
                            <dd class="font-extrabold">{{ \App\Support\Money::format($order->total) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="card p-5">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-500">Consegna</h3>
                    <p class="mt-2 text-sm font-semibold">{{ $order->full_name }}</p>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">
                        {{ $order->address }}<br>
                        {{ $order->postal_code }} {{ $order->city }}, {{ $order->country }}<br>
                        {{ $order->phone }}
                    </p>
                    @if ($order->notes)
                        <p class="mt-2 rounded-lg bg-gray-50 p-2 text-xs text-gray-600">Note: {{ $order->notes }}</p>
                    @endif
                </div>

                <div class="card p-5">
                    <h3 class="text-sm font-bold uppercase tracking-wide text-gray-500">Pagamento</h3>
                    <p class="mt-2 flex items-center gap-2 text-sm text-gray-700">
                        <x-icon name="credit-card" class="h-4 w-4 text-gray-400" />
                        {{ $order->payment_method }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">Nessun addebito reale: ordine dimostrativo.</p>
                </div>

                <div class="flex flex-col gap-2">
                    <a href="{{ route('products.index') }}" class="btn-buy w-full py-2.5 text-sm">Continua lo shopping</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="btn-outline w-full py-2.5 text-sm">Tutti i miei ordini</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
