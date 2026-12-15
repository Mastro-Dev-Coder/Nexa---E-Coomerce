@extends('layouts.admin')

@section('title', 'Ordini')
@section('heading', 'Ordini')

@section('content')
    <form action="{{ route('admin.orders.index') }}" method="GET" class="card flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="field-label text-xs">Cerca</label>
            <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Numero ordine, nome o email" class="field py-2 text-sm">
        </div>
        <div>
            <label for="status" class="field-label text-xs">Stato</label>
            <select id="status" name="status" data-auto-submit class="field py-2 pr-8 text-sm">
                <option value="">Tutti</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? null) === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-buy py-2 text-sm">Filtra</button>
        @if (array_filter($filters))
            <a href="{{ route('admin.orders.index') }}" class="btn-outline py-2 text-sm">Azzera</a>
        @endif
    </form>

    <div class="card mt-4 overflow-hidden">
        @if ($orders->isEmpty())
            <p class="px-5 py-12 text-center text-sm text-gray-500">Nessun ordine trovato.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-sm">
                    <thead class="border-b border-gray-100 bg-gray-50 text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Ordine</th>
                            <th class="px-4 py-3 font-semibold">Cliente</th>
                            <th class="px-4 py-3 font-semibold">Data</th>
                            <th class="px-4 py-3 font-semibold">Articoli</th>
                            <th class="px-4 py-3 font-semibold">Totale</th>
                            <th class="px-4 py-3 font-semibold">Stato</th>
                            <th class="px-4 py-3 text-right font-semibold">Azioni</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-gray-50/70">
                                <td class="px-4 py-3 font-semibold">{{ $order->number }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium">{{ $order->full_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->email }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $order->items_count }}</td>
                                <td class="px-4 py-3 font-semibold">{{ \App\Support\Money::format($order->total) }}</td>
                                <td class="px-4 py-3">@include('admin.orders.partials.status-badge', ['status' => $order->status])</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-semibold hover:border-gray-400">Dettagli</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $orders->links('partials.pagination') }}
@endsection
