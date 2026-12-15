@if ($paginator->hasPages())
    <nav class="mt-8 flex items-center justify-between gap-3" aria-label="Paginazione">
        <div class="text-xs text-gray-500 sm:text-sm">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} di {{ $paginator->total() }} risultati
        </div>
        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="grid h-9 w-9 place-items-center rounded-lg border border-gray-200 text-gray-300"><x-icon name="chevron-left" class="h-4 w-4" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="grid h-9 w-9 place-items-center rounded-lg border border-gray-200 bg-white text-ink transition hover:border-gray-400" aria-label="Pagina precedente">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="grid h-9 w-9 place-items-center text-sm text-gray-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="grid h-9 min-w-9 place-items-center rounded-lg bg-ink px-2 text-sm font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="grid h-9 min-w-9 place-items-center rounded-lg border border-gray-200 bg-white px-2 text-sm transition hover:border-gray-400">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="grid h-9 w-9 place-items-center rounded-lg border border-gray-200 bg-white text-ink transition hover:border-gray-400" aria-label="Pagina successiva">
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span class="grid h-9 w-9 place-items-center rounded-lg border border-gray-200 text-gray-300"><x-icon name="chevron-right" class="h-4 w-4" /></span>
            @endif
        </div>
    </nav>
@endif
