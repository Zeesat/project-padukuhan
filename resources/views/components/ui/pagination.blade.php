@props([
    'paginator',
])

@if ($paginator->hasPages())
    <nav class="pagination-bar" aria-label="Navigasi halaman">
        <span>
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
            dari {{ number_format($paginator->total(), 0, ',', '.') }} data
        </span>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-btn is-disabled" aria-disabled="true">Sebelumnya</span>
            @else
                <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif

            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();
                $start = max(1, $current - 2);
                $end = min($last, $current + 2);
            @endphp

            @for ($page = $start; $page <= $end; $page++)
                @if ($page === $current)
                    <span class="page-btn is-active" aria-current="page">{{ $page }}</span>
                @else
                    <a class="page-btn" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="page-btn is-disabled" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
