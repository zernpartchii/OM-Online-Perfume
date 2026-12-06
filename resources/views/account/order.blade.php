@extends('account.layout')

@section('title', 'Order ' . $order->number)
@section('heading', 'Order ' . $order->number)
@section('crumb', 'Order ' . $order->number)

@php
    $currency = config('shop.currency');
    $step = $order->status_step;
@endphp

@section('account')
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>{{ $order->status_label }}</h2>
                <span class="small muted">Placed {{ $order->created_at?->format('F j, Y \a\t g:i A') }} · Last updated {{ $order->updated_at?->diffForHumans() }}</span>
            </div>
            <span class="status status-{{ $order->normalized_status }}">{{ $order->status_label }}</span>
        </div>
        <div class="timeline" aria-label="Order progress">
            @foreach (\App\Models\Order::STATUS_FLOW as $i => $key)
                <div class="timeline-step {{ $i <= $step ? 'is-done' : '' }} {{ $i === $step ? 'is-current' : '' }}">
                    <span class="dot">@if ($i <= $step)<i class="bi bi-check" aria-hidden="true"></i>@else{{ $i + 1 }}@endif</span>
                    {{ config('shop.order_statuses.' . $key) }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Items</h2></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Fragrance</th><th class="num">Qty</th><th class="num">Total</th></tr></thead>
                <tbody>
                    @foreach ($order->customerOrders as $line)
                        <tr>
                            <td>
                                <div style="display:flex;gap:14px;align-items:center">
                                    @if ($line->item)
                                        <img src="{{ $line->item->image_url }}" alt="" width="52" height="64" style="object-fit:contain;background:var(--ivory);border-radius:2px;padding:3px" loading="lazy">
                                        <div>
                                            <a href="{{ route('shop.product', $line->item) }}" style="font-weight:500">{{ $line->item->item }}</a>
                                            <span class="small muted" style="display:block">{{ implode(' · ', array_filter([$line->item->brand, $line->item->spec_line])) }}</span>
                                            @if (in_array($order->normalized_status, ['delivered', 'completed']))
                                                <a href="{{ route('shop.product', $line->item) }}#reviews" class="xsmall" style="border-bottom:1px solid currentColor">Write a review</a>
                                            @endif
                                        </div>
                                    @else
                                        <span class="muted">Product no longer available</span>
                                    @endif
                                </div>
                            </td>
                            <td class="num">{{ $line->quantity }}</td>
                            <td class="num">{{ $currency }}{{ number_format((float) $line->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="max-width:340px;margin-left:auto;margin-top:16px">
            <div class="summary-row"><span>Subtotal</span><span>{{ $currency }}{{ number_format((float) ($order->subtotal ?? $order->total_price), 2) }}</span></div>
            <div class="summary-row"><span>Shipping</span><span>{{ (float) $order->shipping_fee > 0 ? $currency . number_format((float) $order->shipping_fee, 2) : 'Free' }}</span></div>
            <div class="summary-row total"><span>Total</span><span>{{ $currency }}{{ number_format((float) $order->total_price, 2) }}</span></div>
        </div>
    </div>

    <div class="form-grid" style="gap:24px">
        <div class="panel" style="margin:0">
            <div class="panel-head"><h2>Delivery</h2></div>
            <p style="margin:0">{{ $order->name }}<br><span class="muted">{{ $order->address }}</span><br><span class="muted">{{ $order->phone }} · {{ $order->email }}</span></p>
            @if ($order->delivery_notes)
                <p class="small muted" style="margin:12px 0 0"><strong>Instructions:</strong> {{ $order->delivery_notes }}</p>
            @endif
        </div>
        <div class="panel" style="margin:0">
            <div class="panel-head"><h2>Payment</h2></div>
            <p style="margin:0">{{ $order->payment_label }}</p>
        </div>
    </div>

    <div class="order-actions" style="margin-top:24px">
        <a href="{{ route('account.orders') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> All orders</a>
        @if (in_array($order->normalized_status, ['delivered', 'completed']))
            <form action="{{ route('buyAgain', $order) }}" method="POST">
                @csrf
                <button type="submit" class="btn">Buy again</button>
            </form>
        @endif
        @if ($order->can_cancel)
            <form action="{{ route('cancelOrder', $order) }}" method="POST" data-confirm="Cancel order {{ $order->number }}? This cannot be undone.">
                @csrf
                <button type="submit" class="btn btn-outline">Cancel order</button>
            </form>
        @endif
    </div>
@endsection
