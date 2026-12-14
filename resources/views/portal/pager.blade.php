@if ($paginator->hasPages())
    @php
        $page = $paginator->currentPage();
        $last = $paginator->lastPage();
        $numbers = $last <= 7 ? range(1, $last) : array_unique([1, ...range(max(1, min($page-1, $last-3)), min($last, max(4, $page+1))), $last]);
    @endphp
    <nav class="edu-pager" aria-label="Phân trang">
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước">‹</a>
        @else
            <span aria-disabled="true" aria-label="Trang trước">‹</span>
        @endif
        @foreach ($numbers as $number)
            @if (!$loop->first && $number > $previous+1)<span class="edu-gap">…</span>@endif
            @if ($page === $number)
                <span aria-current="page" aria-label="Trang {{ $number }}">{{ $number }}</span>
            @else
                <a href="{{ $paginator->url($number) }}" aria-label="Trang {{ $number }}">{{ $number }}</a>
            @endif
            @php($previous = $number)
        @endforeach
        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau">›</a>
        @else
            <span aria-disabled="true" aria-label="Trang sau">›</span>
        @endif
    </nav>
@endif
