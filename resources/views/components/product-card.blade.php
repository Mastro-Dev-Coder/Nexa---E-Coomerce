@props(['product'])

<article class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200/80 bg-white transition duration-200 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-gray-300/40">
    <a href="{{ route('products.show', $product) }}" class="relative block p-4" tabindex="-1" aria-hidden="true">
        <div class="absolute left-3 top-3 z-10 flex flex-col items-start gap-1.5">
            @if ($product->hasDiscount())
                <span class="rounded-full bg-sale px-2 py-0.5 text-[11px] font-bold text-white">-{{ $product->discountPercent() }}%</span>
            @endif
            @if ($product->is_featured)
                <span class="rounded-full bg-ink/90 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-accent">Scelta Nexa</span>
            @endif
        </div>
        <div class="aspect-square overflow-hidden rounded-xl bg-gray-50">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]">
        </div>
    </a>

    <div class="flex flex-1 flex-col gap-2 px-4 pb-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">{{ $product->brand }}</p>
        <h3 class="line-clamp-2 text-sm font-semibold leading-snug text-ink">
            <a href="{{ route('products.show', $product) }}" class="hover:underline">{{ $product->name }}</a>
        </h3>
        <x-stars :rating="$product->rating" :count="$product->reviews_count" />

        <div class="mt-auto pt-1">
            <div class="flex flex-wrap items-baseline gap-1.5">
                <span class="text-lg font-bold tracking-tight">{{ \App\Support\Money::format($product->price) }}</span>
                @if ($product->hasDiscount())
                    <span class="text-xs text-gray-500 line-through">{{ \App\Support\Money::format($product->compare_price) }}</span>
                @endif
            </div>
            <p class="mt-1 text-[11px] text-gray-500">
                @if ($product->inStock())
                    @if ($product->stock <= 10)
                        <span class="font-medium text-sale">Ultimi {{ $product->stock }} pezzi</span>
                    @else
                        Disponibile
                    @endif
                    · <span class="text-emerald-700">Spedizione gratuita</span>
                @else
                    <span class="font-medium text-gray-500">Non disponibile</span>
                @endif
            </p>
        </div>

        <form action="{{ route('cart.add') }}" method="POST" class="mt-2">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="btn-buy w-full py-2 text-xs" @disabled(! $product->inStock())>
                <x-icon name="cart" class="h-4 w-4" />
                {{ $product->inStock() ? 'Aggiungi al carrello' : 'Non disponibile' }}
            </button>
        </form>
    </div>
</article>
