@props(['name', 'class' => 'h-5 w-5'])

@php
    $paths = [
        'search' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>',
        'cart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.5l1.2 10.2a2.25 2.25 0 0 0 2.24 2H18a2.25 2.25 0 0 0 2.2-1.76L21.75 7.5H5.1M9 20.25h.008M17.25 20.25h.008"/>',
        'user' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0"/>',
        'menu' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>',
        'x' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>',
        'chevron-down' => '<path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>',
        'chevron-right' => '<path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>',
        'chevron-left' => '<path stroke-linecap="round" stroke-linejoin="round" d="m15.75 19.5-7.5-7.5 7.5-7.5"/>',
        'arrow-right' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0-6-6m6 6-6 6"/>',
        'star' => '<path d="M11.48 3.5a.56.56 0 0 1 1.04 0l2.13 4.6 5.03.68c.49.07.68.68.33 1.02l-3.68 3.47.9 4.98a.56.56 0 0 1-.82.6L12 16.44l-4.4 2.4a.56.56 0 0 1-.83-.6l.9-4.98-3.68-3.47a.56.56 0 0 1 .33-1.02l5.03-.68 2.13-4.6Z"/>',
        'truck' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75h10.5v9H2.25v-9Zm10.5 3h3.3l2.7 3v3h-6v-6ZM6 19.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm10.5 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/>',
        'shield' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5.25 5.7v5.55c0 4.4 2.88 8.32 6.75 9.75 3.87-1.43 6.75-5.35 6.75-9.75V5.7L12 3Zm-2.6 8.7 1.9 1.9 3.4-3.4"/>',
        'refresh' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0 1 12.7-5.4L20 9.25M20 4.75v4.5h-4.5M19.5 12a7.5 7.5 0 0 1-12.7 5.4L4 15.25M4 19.75v-4.5h4.5"/>',
        'headset' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 13.5V12a7.5 7.5 0 0 1 15 0v1.5M4.5 12.75h1.8a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-.75.75H4.5a1.5 1.5 0 0 1-1.5-1.5v-2.1a1.5 1.5 0 0 1 1.5-1.65Zm15 0h-1.8a.75.75 0 0 0-.75.75v3.75c0 .41.34.75.75.75h1.8a1.5 1.5 0 0 0 1.5-1.5v-2.1a1.5 1.5 0 0 0-1.5-1.65ZM17.25 18v.75a2.25 2.25 0 0 1-2.25 2.25h-1.5"/>',
        'plus' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>',
        'minus' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/>',
        'trash' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9.75 14.25 19.5m-4.5 0-.49-9.75M4.5 6.75h15m-12.75 0 .6 12.1a2.25 2.25 0 0 0 2.24 2.15h4.82a2.25 2.25 0 0 0 2.24-2.15l.6-12.1M9 6.75V5.25A1.5 1.5 0 0 1 10.5 3.75h3A1.5 1.5 0 0 1 15 5.25v1.5"/>',
        'check' => '<path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>',
        'package' => '<path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8.25 4.5v9L12 21l-8.25-4.5v-9L12 3Zm0 0v18m8.25-13.5L12 12 3.75 7.5"/>',
        'map-pin' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 10.5-7.5 10.5S4.5 17.64 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>',
        'credit-card' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9v6a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 15V6.75A2.25 2.25 0 0 0 19.5 4.5h-15A2.25 2.25 0 0 0 2.25 6.75V9Zm3.75 6h3"/>',
        'banknote' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5v7.5H2.25v-7.5Zm9.75 3.75a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Z"/>',
        'sparkles' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.5 4.5 10.7 8l3.5 1.2-3.5 1.2L9.5 14l-1.2-3.6L4.8 9.2l3.5-1.2L9.5 4.5Zm8 8.5 1 2.6 2.5.9-2.5.9-1 2.6-1-2.6-2.5-.9 2.5-.9 1-2.6Z"/>',
        'headphones' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 14.25V12a7.5 7.5 0 0 1 15 0v2.25M6.75 20.25h1.5a1.5 1.5 0 0 0 1.5-1.5v-3a1.5 1.5 0 0 0-1.5-1.5h-1.5a1.5 1.5 0 0 0-1.5 1.5v3a1.5 1.5 0 0 0 1.5 1.5Zm10.5 0h-1.5a1.5 1.5 0 0 1-1.5-1.5v-3a1.5 1.5 0 0 1 1.5-1.5h1.5a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5Z"/>',
        'laptop' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 17.25h16.5M6 17.25V6.75A1.5 1.5 0 0 1 7.5 5.25h9A1.5 1.5 0 0 1 18 6.75v10.5M2.25 20.25h19.5"/>',
        'home' => '<path stroke-linecap="round" stroke-linejoin="round" d="m3 10.5 9-7.5 9 7.5V21H3v-10.5Zm6 10.5v-6.75h6V21"/>',
        'shirt' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3.75 3 6.75l1.5 4.5 2.25-1v10.5h10.5V10.25l2.25 1L21 6.75l-5.25-3a3 3 0 0 1-3.75 0 3 3 0 0 1-3.75 0Z"/>',
        'dumbbell' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 8.25v7.5M4.5 9.75v4.5m13.5-6v7.5m2.25-6v4.5M6.75 12h10.5"/>',
        'sparkle' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v4.5M12 16.5V21M4.5 12H9m6 0h4.5M6.7 6.7l3.2 3.2m4.2 4.2 3.2 3.2m0-10.6-3.2 3.2m-4.2 4.2-3.2 3.2"/>',
        'alert-triangle' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008ZM10.34 3.94 2.7 17.55A1.5 1.5 0 0 0 4 19.75h16a1.5 1.5 0 0 0 1.3-2.2L13.66 3.94a1.5 1.5 0 0 0-2.62 0Z"/>',
        'settings' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 3.94a1.66 1.66 0 0 1 3.32 0l.13.66a1.66 1.66 0 0 0 2.47 1.03l.58-.34a1.66 1.66 0 0 1 2.35 2.35l-.34.58a1.66 1.66 0 0 0 1.03 2.47l.66.13a1.66 1.66 0 0 1 0 3.32l-.66.13a1.66 1.66 0 0 0-1.03 2.47l.34.58a1.66 1.66 0 0 1-2.35 2.35l-.58-.34a1.66 1.66 0 0 0-2.47 1.03l-.13.66a1.66 1.66 0 0 1-3.32 0l-.13-.66a1.66 1.66 0 0 0-2.47-1.03l-.58.34a1.66 1.66 0 0 1-2.35-2.35l.34-.58a1.66 1.66 0 0 0-1.03-2.47l-.66-.13a1.66 1.66 0 0 1 0-3.32l.66-.13a1.66 1.66 0 0 0 1.03-2.47l-.34-.58a1.66 1.66 0 0 1 2.35-2.35l.58.34a1.66 1.66 0 0 0 2.47-1.03l.13-.66Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>',
        'sort' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 7.5h15m-15 4.5h10.5m-10.5 4.5h6"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $name === 'star' ? 'currentColor' : 'none' }}" stroke="{{ $name === 'star' ? 'none' : 'currentColor' }}" stroke-width="1.6" aria-hidden="true">
    {!! $paths[$name] ?? $paths['package'] !!}
</svg>
