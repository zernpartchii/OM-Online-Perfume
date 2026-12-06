{{-- Product card. Expects $item (ideally loaded with withRatings()). --}}
@php
    $currency = config('shop.currency');
    $images = $item->images;
    $alt = $images[1] ?? null;
    $url = route('shop.product', $item);
@endphp
<article class="product-card {{ $alt ? 'has-alt' : '' }}">
    <a href="{{ $url }}" class="product-media" aria-label="{{ $item->item }}">
        <span class="product-badges">
            @if ($item->discount_percent)
                <span class="badge badge-sale">&minus;{{ $item->discount_percent }}%</span>
            @endif
            @if ($item->is_exclusive)
                <span class="badge badge-dark">Exclusive</span>
            @elseif ($item->is_featured)
                <span class="badge badge-gold">Featured</span>
            @endif
            @if (!$item->in_stock)
                <span class="badge badge-outline">Sold out</span>
            @endif
        </span>
        <img class="primary" src="{{ $item->image_url }}" alt="{{ $item->item }}{{ $item->brand ? ' by ' . $item->brand : '' }}" loading="lazy" decoding="async" width="400" height="500">
        @if ($alt)
            <img class="alt" src="{{ $alt }}" alt="" loading="lazy" decoding="async" width="400" height="500">
        @endif
    </a>
    <div class="product-quick">
        <a href="{{ $url }}" class="btn btn-light">View details</a>
        @if ($item->in_stock)
            <form action="{{ route('addToCart') }}" method="POST" data-cart-add>
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->id }}">
                <input type="hidden" name="qty" value="1">
                <button type="submit" class="btn">Add to cart</button>
            </form>
        @endif
    </div>
    <div class="product-info">
        @if ($item->brand)
            <span class="product-brand">{{ $item->brand }}</span>
        @endif
        <h3 class="product-name"><a href="{{ $url }}">{{ $item->item }}</a></h3>
        @php
            $spec = array_filter([$item->concentration, $item->size_label, $item->fragrance_family, $item->gender_label]);
        @endphp
        @if ($spec)
            <span class="product-spec">{{ implode(' · ', $spec) }}</span>
        @endif
        <div class="price">
            <span class="now">{{ $currency }}{{ number_format((float) $item->price, 2) }}</span>
            @if ($item->is_on_sale)
                <span class="was">{{ $currency }}{{ number_format((float) $item->original_price, 2) }}</span>
                <span class="off">Save {{ $item->discount_percent }}%</span>
            @endif
        </div>
        <div class="product-meta">
            @if ($item->review_total > 0)
                <span class="rating-line">@include('partials.shop.stars', ['rating' => $item->average_rating]) {{ number_format($item->average_rating, 1) }} ({{ $item->review_total }})</span>
            @else
                <span class="xsmall muted">No reviews yet</span>
            @endif
            <span class="stock stock-{{ $item->stock_status }}">{{ $item->stock_label }}</span>
        </div>
        <div class="product-actions-mobile">
            <a href="{{ $url }}" class="btn btn-outline">Details</a>
            @if ($item->in_stock)
                <form action="{{ route('addToCart') }}" method="POST" data-cart-add>
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" class="btn">Add</button>
                </form>
            @endif
        </div>
    </div>
</article>
