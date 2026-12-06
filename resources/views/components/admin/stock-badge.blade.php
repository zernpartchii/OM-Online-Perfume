@props(['item'])
@php
    $status = $item->stock_status;
    $label = ['out' => 'Out of stock', 'low' => 'Low stock', 'in' => 'In stock'][$status];
@endphp
<span {{ $attributes->merge(['class' => 'badge badge-' . $status]) }}>{{ $label }}</span>
