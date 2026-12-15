@extends('layouts.admin')

@section('title', 'Ordine '.$order->number)
@section('heading', 'Ordine '.$order->number)

@section('content')
    <nav class="mb-4 flex items-center gap-1.5 text-xs text-gray-500" aria-label="Percorso">
        <a href="{{ route('admin.orders.index') }}" class="link">Ordini</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="font-medium text-gray-700">{{ $order->number }}</span>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            @include('admin.orders.partials.status-badge', ['status' => $order->status])
            <p class="text-sm text-gray-500">Effettuato il {{ $order->created_at->format('d/m/Y \a\l\l\e H:i') }}</p>
        </div>
        <p class="text-xl font-extrabold">{{ \App\Support\Money::format($order->total) }}</p>
    </div>

    <div class="mt-4 grid gap-4 xl:grid-cols-[minmax(0,1fr)_360px]">
        <div class="space-y-4">
            <section class="card overflow-hidden">
                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="text-sm font-bold">Articoli ({{ $order->items->sum('quantity') }})</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-3 px-5 py-3">
                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-gray-50">
                                @if ($item->image)
                                    <img src="{{ asset('images/products/'.$item->image) }}" alt="" class="h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium">{{ $item->product_name }}</p>
                                <p class="text-xs text-gray-500">Q.tà {{ $item->quantity }} · {{ \App\Support\Money::format($item->unit_price) }} cad.</p>
                            </div>
                            <p class="text-sm font-semibold">{{ \App\Support\Money::format($item->line_total) }}</p>
                        </div>
                    @endforeach
                </div>
                <dl class="space-y-2 border-t border-gray-100 px-5 py-4 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-600">Subtotale</dt><dd class="font-medium">{{ \App\Support\Money::format($order->subtotal) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-600">Spedizione</dt><dd class="font-medium">{{ (float) $order->shipping_cost > 0 ? \App\Support\Money::format($order->shipping_cost) : 'Gratuita' }}</dd></div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 text-base"><dt class="font-semibold">Totale</dt><dd class="font-extrabold">{{ \App\Support\Money::format($order->total) }}</dd></div>
                </dl>
            </section>

            <section class="card p-5">
                <h2 class="text-sm font-bold">Aggiorna stato</h2>
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-3 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')
                    <div class="min-w-[200px] flex-1">
                        <label for="status" class="field-label text-xs">Stato dell'ordine</label>
                        <select id="status" name="status" class="field py-2 pr-8 text-sm">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status')<p class="mt-1 text-xs text-sale">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-buy py-2.5 text-sm">Salva stato</button>
                </form>
                <p class="mt-2 text-xs text-gray-500">Il cliente vede lo stato nella pagina dei suoi ordini.</p>
            </section>
        </div>

        <div class="space-y-4">
            <section class="card p-5">
                <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Cliente</h2>
                <p class="mt-3 text-sm font-semibold">{{ $order->full_name }}</p>
                <p class="mt-1 text-sm text-gray-600">{{ $order->email }}</p>
                <p class="text-sm text-gray-600">{{ $order->phone }}</p>
                @if ($order->user_id)
                    <p class="mt-2 text-xs text-gray-500">Account registrato #{{ $order->user_id }}</p>
                @else
                    <p class="mt-2 text-xs text-gray-500">Acquisto come ospite</p>
                @endif
            </section>

            <section class="card p-5">
                <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Consegna</h2>
                <p class="mt-3 text-sm leading-relaxed text-gray-600">
                    {{ $order->address }}<br>
                    {{ $order->postal_code }} {{ $order->city }}<br>
                    {{ $order->country }}
                </p>
                @if ($order->notes)
                    <p class="mt-3 rounded-lg bg-gray-50 p-2.5 text-xs text-gray-600">Note: {{ $order->notes }}</p>
                @endif
            </section>

            <section class="card p-5">
                <h2 class="text-sm font-bold uppercase tracking-wide text-gray-500">Pagamento</h2>
                <p class="mt-3 flex items-center gap-2 text-sm text-gray-700">
                    <x-icon name="credit-card" class="h-4 w-4 text-gray-400" /> {{ $order->payment_method }}
                </p>
            </section>

            <a href="{{ route('admin.orders.index') }}" class="btn-outline w-full py-2.5 text-sm">Torna agli ordini</a>
        </div>
    </div>
@endsection
