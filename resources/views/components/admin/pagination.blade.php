@props(['paginator', 'noun' => 'record'])
{{-- "Showing x–y of z", records-per-page selector and page links. --}}
@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $window = collect(range(max(1, $current - 1), min($last, $current + 1)))->merge([1, $last])->unique()->sort()->values();
@endphp
<div class="pager">
    <div class="pager-info">
        <span>
            @if ($paginator->total())
                Showing <strong class="num">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> of <strong class="num">{{ number_format($paginator->total()) }}</strong> {{ Str::plural($noun, $paginator->total()) }}
            @else
                No {{ Str::plural($noun) }}
            @endif
        </span>
        <label class="nowrap">
            <span class="sr-only">Rows per page</span>
            <select class="select" data-per-page aria-label="Rows per page">
                @foreach (\App\Http\Controllers\AdminController::PER_PAGE as $size)
                    <option value="{{ $size }}" @selected($paginator->perPage() == $size)>{{ $size }} per page</option>
                @endforeach
            </select>
        </label>
    </div>
    @if ($last > 1)
        <nav class="pager-links" aria-label="Pagination">
            <a class="page-link {{ $paginator->onFirstPage() ? 'disabled' : '' }}" href="{{ $paginator->previousPageUrl() ?? '#' }}" @if ($paginator->onFirstPage()) aria-disabled="true" tabindex="-1" @endif>
                <i class="bi bi-chevron-left" aria-hidden="true"></i><span class="sr-only">Previous page</span>
            </a>
            @foreach ($window as $i => $page)
                @if ($i > 0 && $page - $window[$i - 1] > 1)<span class="page-gap" aria-hidden="true">…</span>@endif
                <a class="page-link {{ $page === $current ? 'active' : '' }}" href="{{ $paginator->url($page) }}" @if ($page === $current) aria-current="page" @endif>
                    <span class="sr-only">Page </span>{{ $page }}
                </a>
            @endforeach
            <a class="page-link {{ $paginator->hasMorePages() ? '' : 'disabled' }}" href="{{ $paginator->nextPageUrl() ?? '#' }}" @unless ($paginator->hasMorePages()) aria-disabled="true" tabindex="-1" @endunless>
                <i class="bi bi-chevron-right" aria-hidden="true"></i><span class="sr-only">Next page</span>
            </a>
        </nav>
    @endif
</div>
