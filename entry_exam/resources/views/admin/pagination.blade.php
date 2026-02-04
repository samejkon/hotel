<style>
    .admin-pagination {
        margin: 20px 0;
        gap: 6px;
        justify-content: center;
    }

    .admin-pagination a,
    .admin-pagination span {
        padding: 4px 8px;
        border: 1px solid #ccc;
        text-decoration: none;
    }

    .admin-pagination .active {
        background: #666;
        color: #fff;
    }

    .admin-pagination .disabled {
        opacity: .4;
    }
</style>
@if ($paginator->hasPages())
    <div class="admin-pagination">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="disabled"><</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"><</a>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">></a>
        @else
            <span class="disabled">></span>
        @endif
    </div>
@endif
