@props(['rating' => 0, 'size' => 'h-4 w-4', 'count' => null])

@php
    $rating = (float) $rating;
    $percent = max(0, min(100, ($rating / 5) * 100));
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5']) }}>
    <div class="relative inline-flex" aria-label="Valutazione {{ number_format($rating, 1, ',', '.') }} su 5">
        <div class="flex text-gray-300">
            @for ($i = 0; $i < 5; $i++)
                <x-icon name="star" :class="$size" />
            @endfor
        </div>
        <div class="absolute inset-0 flex overflow-hidden text-amber-400" style="width: {{ $percent }}%">
            @for ($i = 0; $i < 5; $i++)
                <x-icon name="star" :class="$size" />
            @endfor
        </div>
    </div>
    @if ($count !== null)
        <span class="text-xs text-gray-500">({{ $count }})</span>
    @endif
</div>
