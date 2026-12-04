@if ($paginator->hasPages())
<style>
    .pagination-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 16px;
    }
    .pagination-links {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .pagination-links a,
    .pagination-links span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border: 1px solid #edf2ee;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        transition: all 0.2s;
    }
    .pagination-links a:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
    }
    .pagination-links .pg-active {
        background-color: #406354;
        color: #ffffff;
        border-color: #406354;
        font-weight: 600;
    }
    .pagination-links .pg-disabled {
        color: #cbd5e1;
        cursor: default;
        pointer-events: none;
    }
    .pagination-info {
        font-size: 13px;
        color: #64748b;
    }
</style>
<div class="pagination-wrapper">
    <div class="pagination-info">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </div>
    <div class="pagination-links">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="pg-disabled">&laquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">&laquo;</a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pg-disabled">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pg-active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">&raquo;</a>
        @else
            <span class="pg-disabled">&raquo;</span>
        @endif
    </div>
</div>
@endif
