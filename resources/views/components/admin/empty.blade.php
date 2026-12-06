@props(['icon' => 'bi-inbox', 'title', 'compact' => false])
<div class="empty {{ $compact ? 'compact' : '' }}">
    <div class="empty-icon" aria-hidden="true"><i class="bi {{ $icon }}"></i></div>
    <h3>{{ $title }}</h3>
    @if (trim($slot) !== '')<p>{{ $slot }}</p>@endif
    {{ $action ?? '' }}
</div>
