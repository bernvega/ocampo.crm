@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="custom-pagination">
        
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="pag-btn pag-btn-disabled" disabled><i data-lucide="chevron-left"></i> Anterior</span>
        @else
            <a class="pag-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i data-lucide="chevron-left"></i> Anterior</a>
        @endif

        {{-- Pagination Elements (Page Numbers) --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="disabled-btn">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pag-btn pag-btn-active">{{ $page }}</span>
                    @else
                        <a class="pag-btn" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="pag-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente <i data-lucide="chevron-right"></i></a>
        @else
            <span class="pag-btn pag-btn-disabled"class="disabled-btn">Siguiente <i data-lucide="chevron-right"></i></span>
        @endif

    </nav>
@endif