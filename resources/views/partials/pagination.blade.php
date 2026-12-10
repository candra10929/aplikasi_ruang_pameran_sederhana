{{-- Pagination bergaya KitaPamer. Param: $paginator --}}
@if ($paginator->hasPages())
    @php($sekarang = $paginator->currentPage())
    <nav class="kp-pagination" aria-label="Halaman">
        <a class="page-btn {{ $paginator->onFirstPage() ? 'disabled' : '' }}" href="{{ $paginator->previousPageUrl() ?? '#' }}" aria-label="Sebelumnya">
            <svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg>
        </a>
        @for ($i = max(1, $sekarang - 2); $i <= min($paginator->lastPage(), $sekarang + 2); $i++)
            <a class="page-btn {{ $i === $sekarang ? 'active' : '' }}" href="{{ $paginator->url($i) }}" @if ($i === $sekarang) aria-current="page" @endif>{{ $i }}</a>
        @endfor
        <a class="page-btn {{ $paginator->hasMorePages() ? '' : 'disabled' }}" href="{{ $paginator->nextPageUrl() ?? '#' }}" aria-label="Berikutnya">
            <svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg>
        </a>
    </nav>
@endif
