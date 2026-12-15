@php
    $classes = match ($status) {
        'Spedito' => 'bg-blue-50 text-blue-700',
        'Consegnato' => 'bg-emerald-50 text-emerald-700',
        'Annullato' => 'bg-red-50 text-sale',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<span class="whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $classes }}">{{ $status }}</span>
