@if ($paginator->hasPages())
    <nav class="kc-pagination-bar" role="navigation" aria-label="Navigasi halaman">
        <div>
            Menampilkan {{ $paginator->firstItem() ?? 0 }}&ndash;{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} pengiriman
        </div>

        <div class="kc-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="kc-page-btn kc-page-btn--disabled">&larr; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="kc-page-btn">&larr; Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="kc-page-btn kc-page-btn--disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="kc-page-btn kc-page-btn--active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="kc-page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="kc-page-btn">Berikutnya &rarr;</a>
            @else
                <span class="kc-page-btn kc-page-btn--disabled">Berikutnya &rarr;</span>
            @endif
        </div>
    </nav>
@endif
