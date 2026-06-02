@if ($paginator->hasPages())
<nav class="lakost-pagination" role="navigation" aria-label="Pagination">

    {{-- Info --}}
    <div class="pagination-info">
        Menampilkan
        <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        dari <strong>{{ $paginator->total() }}</strong> data
    </div>

    {{-- Links --}}
    <ul class="pagination-list">

        {{-- Prev --}}
        <li>
            @if ($paginator->onFirstPage())
                <span class="page-item disabled" aria-disabled="true">
                    <i class="fas fa-chevron-left"></i>
                </span>
            @else
                <a class="page-item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif
        </li>

        {{-- Nomor halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li><span class="page-item dots">{{ $element }}</span></li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li><span class="page-item active" aria-current="page">{{ $page }}</span></li>
                    @else
                        <li><a class="page-item" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        <li>
            @if ($paginator->hasMorePages())
                <a class="page-item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <span class="page-item disabled" aria-disabled="true">
                    <i class="fas fa-chevron-right"></i>
                </span>
            @endif
        </li>

    </ul>
</nav>
@endif
