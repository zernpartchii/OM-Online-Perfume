@extends('layouts.shop')

@section('title', 'Shopping bag')

@php $currency = config('shop.currency'); @endphp

@section('content')
    <section class="page-head" style="padding-bottom:32px">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a><span aria-hidden="true">/</span><span>Shopping bag</span>
            </nav>
            <h1>Shopping bag</h1>
            @if ($lines->isNotEmpty())
                <p><span data-summary="count">{{ $totals['count'] }}</span> {{ Str::plural('item', $totals['count']) }} in your bag</p>
            @endif
        </div>
    </section>

    <div class="container">
        @if ($lines->isEmpty())
            <div class="section-sm">
                <div class="empty">
                    <i class="bi bi-bag" aria-hidden="true"></i>
                    <h3>Your bag is empty</h3>
                    <p>Discover a fragrance you love — you can add to your bag without an account and sign in when you check out.</p>
                    <a href="{{ route('shop.catalog') }}" class="btn">Explore fragrances</a>
                </div>
            </div>
        @else
            <div class="cart-layout" data-cart-page>
                <div>
                    <div class="cart-lines">
                        @foreach ($lines as $line)
                            @php $item = $line->item; @endphp
                            <div class="cart-line" data-line="{{ $item->id }}" data-update-url="{{ route('cart.update', $item) }}">
                                <a href="{{ route('shop.product', $item) }}" class="thumb">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->item }}" loading="lazy">
                                </a>
                                <div>
                                    @if ($item->brand)<span class="product-brand">{{ $item->brand }}</span>@endif
                                    <h3 class="name"><a href="{{ route('shop.product', $item) }}">{{ $item->item }}</a></h3>
                                    @if ($item->spec_line)<span class="small muted">{{ $item->spec_line }}</span>@endif
                                    <div class="controls">
                                        @if ($item->in_stock)
                                            <div class="qty qty-sm" data-qty>
                                                <button type="button" data-qty-dec aria-label="Decrease quantity of {{ $item->item }}"><i class="bi bi-dash"></i></button>
                                                <input type="number" value="{{ min($line->qty, max(1, $line->max)) }}" min="1" max="{{ max(1, $line->max) }}" data-line-qty aria-label="Quantity of {{ $item->item }}" inputmode="numeric">
                                                <button type="button" data-qty-inc aria-label="Increase quantity of {{ $item->item }}"><i class="bi bi-plus"></i></button>
                                            </div>
                                        @endif
                                        <form action="{{ route('deleteCartItem', $item->id) }}" method="POST" data-line-remove>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-text btn-sm"><i class="bi bi-x-lg" aria-hidden="true"></i> Remove</button>
                                        </form>
                                    </div>
                                    <div class="warn {{ $line->available ? 'hidden' : '' }}" data-line-warn>
                                        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                                        {{ $item->qty > 0 ? 'Only ' . $item->qty . ' available — quantity adjusted.' : 'Out of stock — please remove to continue.' }}
                                    </div>
                                </div>
                                <div class="line-total">
                                    <span data-line-total>{{ $currency }}{{ number_format($line->line_total, 2) }}</span>
                                    <span class="unit">{{ $currency }}{{ number_format($line->unit_price, 2) }} each</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div style="margin-top:28px">
                        <a href="{{ route('shop.catalog') }}" class="link-underline"><i class="bi bi-arrow-left" aria-hidden="true"></i> Continue shopping</a>
                    </div>
                </div>

                <aside class="summary" aria-label="Order summary">
                    <h2>Order summary</h2>
                    <div class="summary-row"><span>Subtotal</span><span data-summary="subtotal">{{ $currency }}{{ number_format($totals['subtotal'], 2) }}</span></div>
                    <div class="summary-row"><span>Shipping</span><span data-summary="shipping">{{ $totals['shipping'] > 0 ? $currency . number_format($totals['shipping'], 2) : 'Free' }}</span></div>
                    <div class="summary-row total"><span>Total</span><span data-summary="total">{{ $currency }}{{ number_format($totals['total'], 2) }}</span></div>

                    <div class="alert alert-warning {{ $totals['has_unavailable'] ? '' : 'hidden' }}" data-unavailable-note style="margin-top:16px">
                        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i><div>Some items are unavailable in the quantity selected. Update or remove them to continue.</div>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-block {{ $totals['has_unavailable'] ? 'is-disabled' : '' }}" data-checkout>
                        Proceed to checkout <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    @guest
                        <p class="note-text"><i class="bi bi-info-circle" aria-hidden="true"></i> You'll be asked to sign in or create an account. Your bag stays exactly as it is.</p>
                    @endguest
                    <p class="note-text"><i class="bi bi-cash-coin" aria-hidden="true"></i> {{ collect(config('shop.payment_methods'))->pluck('label')->join(', ') }} available at checkout.</p>
                </aside>
            </div>
        @endif
    </div>
@endsection
