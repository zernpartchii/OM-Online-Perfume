@extends('layouts.shop')

@section('title', 'Order confirmed')

@php $currency = config('shop.currency'); @endphp

@section('content')
    <div class="container">
        <div class="confirm">
            <div class="confirm-icon"><i class="bi bi-check2" aria-hidden="true"></i></div>
            <span class="eyebrow">Order {{ $order->number }}</span>
            <h1 style="font-size:clamp(2.2rem,4vw,3.2rem)">Thank you, {{ Str::of($order->name)->explode(' ')->first() }}</h1>
            <p class="muted" style="max-width:520px;margin:0 auto">Your order has been placed and is now awaiting processing. You can follow its progress from your account at any time.</p>

            <div class="confirm-card">
                <div class="confirm-grid">
                    <div>
                        <span class="label">Deliver to</span>
                        <p style="margin:0">{{ $order->name }}<br>{{ $order->address }}<br>{{ $order->phone }}</p>
                        @if ($order->delivery_notes)
                            <p class="small muted" style="margin:8px 0 0">Note: {{ $order->delivery_notes }}</p>
                        @endif
                    </div>
                    <div>
                        <span class="label">Payment</span>
                        <p style="margin:0 0 14px">{{ $order->payment_label }}</p>
                        <span class="label">Status</span>
                        <span class="status status-{{ $order->normalized_status }}">{{ $order->status_label }}</span>
                    </div>
                </div>

                <div class="summary-items" style="max-height:none">
                    @foreach ($order->customerOrders as $line)
                        <div class="summary-item">
                            <div class="thumb">
                                <img src="{{ $line->item->image_url ?? '' }}" alt="" loading="lazy">
                                <span class="qty-badge">{{ $line->quantity }}</span>
                            </div>
                            <div>
                                <strong>{{ $line->item->item ?? 'Product' }}</strong>
                                <span>{{ $line->item ? implode(' · ', array_filter([$line->item->brand, $line->item->spec_line])) : '' }}</span>
                            </div>
                            <span class="small">{{ $currency }}{{ number_format((float) $line->total_price, 2) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="summary-row"><span>Subtotal</span><span>{{ $currency }}{{ number_format((float) ($order->subtotal ?? $order->total_price), 2) }}</span></div>
                <div class="summary-row"><span>Shipping</span><span>{{ (float) $order->shipping_fee > 0 ? $currency . number_format((float) $order->shipping_fee, 2) : 'Free' }}</span></div>
                <div class="summary-row total"><span>Total</span><span>{{ $currency }}{{ number_format((float) $order->total_price, 2) }}</span></div>
            </div>

            <div class="hero-actions" style="justify-content:center;margin-top:36px">
                <a href="{{ route('account.orders.show', $order) }}" class="btn">Track this order</a>
                <a href="{{ route('shop.catalog') }}" class="btn btn-outline">Continue shopping</a>
            </div>
        </div>
    </div>
@endsection
