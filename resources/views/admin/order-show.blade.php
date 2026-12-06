@extends('layouts.admin')

@section('title', 'Order ' . $order->number)

@php
    $c = config('shop.currency');
    $next = $order->next_status;
    $step = $order->status_step;
    $icons = ['pending' => 'bi-receipt', 'processed' => 'bi-box-seam', 'shipped' => 'bi-truck', 'delivered' => 'bi-house-check', 'completed' => 'bi-check2'];
    $subtotal = $order->subtotal ?? $order->customerOrders->sum('total_price');
@endphp

@section('content')
    <x-admin.page-header :title="'Order ' . $order->number"
        :description="'Placed ' . $order->created_at?->format('F j, Y \a\t g:i A') . ' · last updated ' . $order->updated_at?->diffForHumans()"
        :breadcrumbs="['Sales' => route('orders'), 'Orders' => route('orders'), $order->number => null]">
        <x-slot:badge><x-admin.status-badge :status="$order->status" /></x-slot:badge>
        <x-slot:actions>
            <a href="{{ url()->previous() !== url()->current() && str_contains(url()->previous(), '/admin/orders') ? url()->previous() : route('orders') }}" class="btn btn-ghost"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to orders</a>
            @if ($next)
                <form action="{{ route('editOrder', $order->id) }}" method="POST"
                    data-confirm="The order will move from {{ $statuses[$order->normalized_status] ?? $order->status }} to {{ $statuses[$next] }}."
                    data-confirm-title="Mark as {{ strtolower($statuses[$next]) }}?" data-confirm-button="Mark as {{ strtolower($statuses[$next]) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary"><i class="bi bi-arrow-right-circle" aria-hidden="true"></i> Mark as {{ strtolower($statuses[$next]) }}</button>
                </form>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Progress --}}
    <section class="card mb-section">
        <div class="card-body">
            <ol class="timeline" aria-label="Order progress">
                @foreach ($statuses as $key => $label)
                    <li class="{{ $loop->index <= $step ? 'done' : '' }} {{ $loop->index === $step ? 'current' : '' }}" @if ($loop->index === $step) aria-current="step" @endif>
                        <span class="step-dot" aria-hidden="true"><i class="bi {{ $loop->index < $step ? 'bi-check2' : $icons[$key] }}"></i></span>
                        {{ $label }}
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <div class="grid grid-main-side">
        {{-- Items --}}
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Items <span class="muted">({{ $order->total_items }})</span></h2>
            </div>
            @if ($order->customerOrders->isEmpty())
                <x-admin.empty icon="bi-box" title="No item lines recorded" :compact="true">This order has no product lines (they may have been removed together with a deleted product).</x-admin.empty>
            @else
                <div class="table-wrap">
                    <table class="table responsive">
                        <thead>
                            <tr><th scope="col">Product</th><th scope="col" class="text-right">Unit price</th><th scope="col" class="text-right">Qty</th><th scope="col" class="text-right">Line total</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($order->customerOrders as $line)
                                <tr>
                                    <td class="cell-primary">
                                        <div class="cell-main">
                                            @if ($line->item)<img src="{{ $line->item->image_url }}" alt="" class="cell-thumb" loading="lazy">@endif
                                            <div style="min-width:0">
                                                @if ($line->item)
                                                    <a href="{{ route('editItem', $line->item->id) }}" class="cell-title">{{ $line->item->item }}</a>
                                                    <span class="cell-sub">{{ implode(' · ', array_filter([$line->item->brand, $line->item->spec_line])) ?: '#' . $line->item->id }}</span>
                                                @else
                                                    <span class="cell-title">Product #{{ $line->item_id }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Unit price" class="text-right num nowrap">{{ $c }}{{ number_format($line->quantity ? $line->total_price / $line->quantity : 0, 2) }}</td>
                                    <td data-label="Qty" class="text-right num">{{ $line->quantity }}</td>
                                    <td data-label="Line total" class="text-right num nowrap">{{ $c }}{{ number_format($line->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <div class="totals">
                <div><span class="muted">Subtotal</span><span class="num">{{ $c }}{{ number_format($subtotal, 2) }}</span></div>
                <div><span class="muted">Shipping</span><span class="num">{{ (float) $order->shipping_fee > 0 ? $c . number_format($order->shipping_fee, 2) : 'Free' }}</span></div>
                <div class="grand"><span>Total</span><span class="num">{{ $c }}{{ number_format($order->total_price, 2) }}</span></div>
            </div>
        </section>

        <div class="stack">
            <section class="card">
                <div class="card-header"><h2 class="card-title">Customer</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Name</dt><dd>{{ $order->name }}</dd>
                        <dt>Email</dt><dd><a href="mailto:{{ $order->email }}" class="card-link">{{ $order->email }}</a></dd>
                        <dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $order->phone) }}">{{ $order->phone }}</a></dd>
                        <dt>Account</dt><dd>{{ $order->user ? 'Registered' . ($order->user->created_at ? ' since ' . $order->user->created_at->format('M Y') : '') : 'Account removed' }}</dd>
                    </dl>
                </div>
            </section>

            <section class="card">
                <div class="card-header"><h2 class="card-title">Delivery</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Address</dt><dd>{{ $order->address }}</dd>
                        @if ($order->city)<dt>City</dt><dd>{{ $order->city }}</dd>@endif
                        @if ($order->province)<dt>Province</dt><dd>{{ $order->province }}</dd>@endif
                        @if ($order->postal_code)<dt>Postal code</dt><dd>{{ $order->postal_code }}</dd>@endif
                        @if ($order->delivery_notes)<dt>Instructions</dt><dd>{{ $order->delivery_notes }}</dd>@endif
                    </dl>
                </div>
            </section>

            <section class="card">
                <div class="card-header"><h2 class="card-title">Payment</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Method</dt><dd>{{ $order->payment_label }}</dd>
                        <dt>Amount</dt><dd class="num">{{ $c }}{{ number_format($order->total_price, 2) }}</dd>
                    </dl>
                </div>
            </section>
        </div>
    </div>
@endsection
