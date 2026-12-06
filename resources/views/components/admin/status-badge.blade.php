@props(['status'])
@php
    $key = $status === 'process' ? 'processed' : $status;
    $label = \App\Http\Controllers\AdminController::STATUSES[$key] ?? ucfirst((string) $status);
@endphp
<span {{ $attributes->merge(['class' => 'badge badge-' . $key]) }}>{{ $label }}</span>
