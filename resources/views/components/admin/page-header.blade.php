@props(['title', 'description' => null, 'breadcrumbs' => []])
{{-- Page title, optional description, breadcrumbs ([label => url|null]) and an actions slot. --}}
<div class="page-header">
    <div>
        @if ($breadcrumbs)
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}">Admin</a>
                @foreach ($breadcrumbs as $label => $url)
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    @if ($url && !$loop->last)
                        <a href="{{ $url }}">{{ $label }}</a>
                    @else
                        <span @if ($loop->last) aria-current="page" @endif>{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1 class="page-title">{{ $title }}{{ $badge ?? '' }}</h1>
        @if ($description)
            <p class="page-desc">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="page-actions">{{ $actions }}</div>
    @endisset
</div>
