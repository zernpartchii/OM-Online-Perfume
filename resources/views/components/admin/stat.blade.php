@props(['label', 'value', 'icon' => null, 'tone' => '', 'href' => null])
{{-- KPI card. Put supporting text (trend, comparison) in the default slot. --}}
@php $tag = $href ? 'a' : 'div'; @endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'card stat']) }}>
    <div class="stat-top">
        <span class="stat-label">{{ $label }}</span>
        @if ($icon)<span class="stat-icon {{ $tone }}" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>@endif
    </div>
    <div class="stat-value">{{ $value }}</div>
    @if (trim($slot) !== '')
        <div class="stat-hint">{{ $slot }}</div>
    @endif
</{{ $tag }}>
