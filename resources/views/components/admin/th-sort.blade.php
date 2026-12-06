@props(['label', 'asc', 'desc', 'current' => null, 'default' => 'desc'])
{{-- Sortable column heading: toggles between the asc and desc sort values. --}}
@php
    $active = in_array($current, [$asc, $desc], true);
    $next = $current === $desc ? $asc : ($current === $asc ? $desc : ($default === 'asc' ? $asc : $desc));
    $icon = !$active ? 'bi-chevron-expand' : ($current === $asc ? 'bi-chevron-up' : 'bi-chevron-down');
@endphp
<th scope="col" {{ $attributes }} @if ($active) aria-sort="{{ $current === $asc ? 'ascending' : 'descending' }}" @endif>
    <a href="{{ request()->fullUrlWithQuery(['sort' => $next, 'page' => null]) }}" class="th-sort {{ $active ? 'active' : '' }}">
        {{ $label }} <i class="bi {{ $icon }}" aria-hidden="true"></i>
    </a>
</th>
