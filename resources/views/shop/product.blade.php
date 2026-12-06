@extends('layouts.shop')

@section('title', $item->item . ($item->brand ? ' by ' . $item->brand : ''))
@section('meta_description', Str::limit(strip_tags($item->description), 155))

@php
    $currency = config('shop.currency');
    $images = $item->images;
    $authenticity = config('shop.authenticity_note');
    $returns = config('shop.return_policy');
    $specs = array_filter([
        'Concentration' => $item->concentration_label,
        'Size' => $item->size_label,
        'Family' => $item->fragrance_family,
        'For' => $item->gender_label,
    ]);
    $facts = array_filter([
        'Fragrance family' => $item->fragrance_family,
        'Scent character' => $item->scent_character,
        'Longevity' => $item->longevity,
        'Sillage' => $item->sillage,
        'Best occasion' => $item->occasion,
        'Recommended season' => $item->season,
    ]);
    $tiers = [
        'top' => ['Top notes', 'The first impression, right after you spray.'],
        'heart' => ['Heart notes', 'The character of the fragrance as it settles.'],
        'base' => ['Base notes', 'The deeper trail that lingers over time.'],
    ];
    $hasNotes = $item->notesList('top') || $item->notesList('heart') || $item->notesList('base');
@endphp

@section('content')
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb" style="margin-top:28px">
            <a href="{{ route('index') }}">Home</a><span aria-hidden="true">/</span>
            <a href="{{ route('shop.catalog') }}">Shop</a><span aria-hidden="true">/</span>
            @if ($item->gender)
                <a href="{{ route('shop.catalog', ['gender' => [$item->gender]]) }}">{{ $item->gender_label }}</a><span aria-hidden="true">/</span>
            @endif
            <span>{{ $item->item }}</span>
        </nav>

        <div class="pdp">
            {{-- Gallery --}}
            <div class="gallery {{ count($images) > 1 ? '' : 'single' }}">
                @if (count($images) > 1)
                    <div class="gallery-thumbs">
                        @foreach ($images as $i => $src)
                            <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" data-gallery-thumb="{{ $src }}" aria-label="View image {{ $i + 1 }}">
                                <img src="{{ $src }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
                <div class="gallery-main" data-gallery-main title="Click to zoom">
                    <img src="{{ $images[0] }}" alt="{{ $item->item }}{{ $item->brand ? ' by ' . $item->brand : '' }}" width="640" height="800">
                    <span class="product-badges">
                        @if ($item->discount_percent)<span class="badge badge-sale">&minus;{{ $item->discount_percent }}%</span>@endif
                        @if ($item->is_exclusive)<span class="badge badge-dark">Exclusive</span>@endif
                    </span>
                </div>
            </div>

            {{-- Info & purchase --}}
            <div class="pdp-info">
                @if ($item->brand)
                    <a href="{{ route('shop.catalog', ['brand' => [$item->brand]]) }}" class="product-brand">{{ $item->brand }}</a>
                @endif
                <h1>{{ $item->item }}</h1>

                <div class="pdp-sub">
                    @if ($item->spec_line)
                        <span class="muted">{{ $item->spec_line }}</span>
                    @endif
                    @if ($item->review_total > 0)
                        <a href="#reviews" class="rating-line">@include('partials.shop.stars', ['rating' => $item->average_rating]) {{ number_format($item->average_rating, 1) }} · {{ $item->review_total }} {{ Str::plural('review', $item->review_total) }}</a>
                    @else
                        <a href="#reviews" class="rating-line">No reviews yet</a>
                    @endif
                </div>

                <div class="price">
                    <span class="now">{{ $currency }}{{ number_format((float) $item->price, 2) }}</span>
                    @if ($item->is_on_sale)
                        <span class="was">{{ $currency }}{{ number_format((float) $item->original_price, 2) }}</span>
                        <span class="off">You save {{ $currency }}{{ number_format((float) $item->original_price - (float) $item->price, 2) }} ({{ $item->discount_percent }}%)</span>
                    @endif
                </div>

                @if ($specs)
                    <div class="pdp-specs">
                        @foreach ($specs as $label => $value)
                            <div><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
                        @endforeach
                    </div>
                @else
                    <div style="height:24px"></div>
                @endif

                @if ($variants->isNotEmpty())
                    <div class="option-label"><span class="label" style="margin:0">Bottle size</span></div>
                    <div class="size-options">
                        @foreach ($variants as $variant)
                            <a href="{{ route('shop.product', $variant) }}" class="size-option {{ $variant->id === $item->id ? 'is-active' : '' }} {{ $variant->qty <= 0 ? 'is-out' : '' }}" aria-current="{{ $variant->id === $item->id ? 'true' : 'false' }}">
                                {{ $variant->size_ml }} ml
                                <small>{{ $currency }}{{ number_format((float) $variant->price) }}</small>
                            </a>
                        @endforeach
                    </div>
                @endif

                <p style="margin-bottom:22px"><span class="stock stock-{{ $item->stock_status }}">{{ $item->stock_label }}</span></p>

                @if ($item->in_stock)
                    <form action="{{ route('addToCart') }}" method="POST" data-cart-add data-qty-source="#pdp-qty">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        <div class="option-label"><label for="pdp-qty" class="label" style="margin:0">Quantity</label></div>
                        <div class="buy-row">
                            <div class="qty" data-qty>
                                <button type="button" data-qty-dec aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                                <input id="pdp-qty" type="number" name="qty" value="1" min="1" max="{{ $item->qty }}" inputmode="numeric">
                                <button type="button" data-qty-inc aria-label="Increase quantity"><i class="bi bi-plus"></i></button>
                            </div>
                            <button type="submit" class="btn btn-add"><i class="bi bi-bag btn-label-icon" aria-hidden="true"></i> Add to cart</button>
                            <button type="button" class="wish-btn {{ $inWishlist ? 'is-active' : '' }}" data-wishlist="{{ $item->id }}" data-url="{{ route('wishlist') }}" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}" aria-label="Save to wishlist">
                                <i class="bi {{ $inWishlist ? 'bi-heart-fill' : 'bi-heart' }}" aria-hidden="true"></i>
                            </button>
                        </div>
                        <button type="submit" class="btn btn-outline btn-block" data-buy-now>Buy now &amp; checkout</button>
                    </form>
                @else
                    <div class="alert alert-warning"><i class="bi bi-hourglass-split" aria-hidden="true"></i><div>This fragrance is currently out of stock. Save it to your wishlist and check back soon.</div></div>
                    <div class="buy-row">
                        <button type="button" class="btn btn-add" disabled>Sold out</button>
                        <button type="button" class="wish-btn {{ $inWishlist ? 'is-active' : '' }}" data-wishlist="{{ $item->id }}" data-url="{{ route('wishlist') }}" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}" aria-label="Save to wishlist">
                            <i class="bi {{ $inWishlist ? 'bi-heart-fill' : 'bi-heart' }}" aria-hidden="true"></i>
                        </button>
                    </div>
                @endif

                <div class="assurance">
                    <div><i class="bi bi-person-check" aria-hidden="true"></i><div><strong>No account needed to shop</strong><span class="muted small">Sign in only when you are ready to check out — your bag is kept.</span></div></div>
                    <div><i class="bi bi-cash-coin" aria-hidden="true"></i><div><strong>Payment</strong><span class="muted small">{{ collect(config('shop.payment_methods'))->pluck('label')->join(', ') }}</span></div></div>
                    @if ($authenticity)
                        <div><i class="bi bi-patch-check" aria-hidden="true"></i><div><strong>Authenticity</strong><span class="muted small">{{ $authenticity }}</span></div></div>
                    @endif
                </div>

                <div class="accordion">
                    <details open>
                        <summary>Description <i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                        <div class="content">{!! nl2br(e($item->description)) !!}</div>
                    </details>
                    @if ($item->origin || $item->brand)
                        <details>
                            <summary>Details <i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                            <div class="content">
                                <table class="table">
                                    @if ($item->brand)<tr><td class="muted">Brand</td><td>{{ $item->brand }}</td></tr>@endif
                                    @if ($item->origin)<tr><td class="muted">Origin</td><td>{{ $item->origin }}</td></tr>@endif
                                    @if ($item->concentration_label)<tr><td class="muted">Concentration</td><td>{{ $item->concentration_label }}</td></tr>@endif
                                    @if ($item->size_label)<tr><td class="muted">Size</td><td>{{ $item->size_label }}</td></tr>@endif
                                </table>
                            </div>
                        </details>
                    @endif
                    @if ($returns)
                        <details>
                            <summary>Returns &amp; warranty <i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                            <div class="content">{!! nl2br(e($returns)) !!}</div>
                        </details>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Fragrance profile --}}
    @if ($item->hasFragranceProfile())
        <section class="section section-alt" id="profile">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">The composition</span>
                        <h2>Fragrance profile</h2>
                        <p>How {{ $item->item }} unfolds on the skin.</p>
                    </div>
                </div>
                <div class="profile reveal" @if (!$hasNotes || !$facts) style="grid-template-columns:1fr" @endif>
                    @if ($hasNotes)
                        <div class="pyramid">
                            @foreach ($tiers as $tier => [$name, $hint])
                                @if ($notes = $item->notesList($tier))
                                    <div class="pyramid-tier">
                                        <div class="tier-name">{{ $name }}<small>{{ $hint }}</small></div>
                                        <div class="notes">
                                            @foreach ($notes as $note)
                                                <a class="note" href="{{ route('shop.catalog', ['q' => $note]) }}">{{ $note }}</a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                    @if ($facts)
                        <div class="profile-facts">
                            @foreach ($facts as $label => $value)
                                <div><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Reviews --}}
    <section class="section" id="reviews">
        <div class="container">
            <div class="reviews">
                <div class="review-summary">
                    <span class="eyebrow">Reviews</span>
                    @if ($item->review_total > 0)
                        <div class="big">{{ number_format($item->average_rating, 1) }}</div>
                        @include('partials.shop.stars', ['rating' => $item->average_rating])
                        <p class="muted small" style="margin-top:6px">Based on {{ $item->review_total }} {{ Str::plural('review', $item->review_total) }}</p>
                        <div class="review-bars">
                            @foreach ($distribution as $star => $count)
                                <div class="review-bar">
                                    <span>{{ $star }} <i class="bi bi-star-fill" style="font-size:10px"></i></span>
                                    <span class="track"><span class="fill" style="width: {{ $item->review_total ? round($count / $item->review_total * 100) : 0 }}%"></span></span>
                                    <span>{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <h3>No reviews yet</h3>
                        <p class="muted">Reviews are written by customers after their order has been delivered.</p>
                    @endif

                    @auth
                        @if ($canReview)
                            <details class="accordion" style="margin-top:20px" {{ $errors->hasAny(['rating', 'comment', 'title']) ? 'open' : '' }}>
                                <summary>{{ $userReview ? 'Edit your review' : 'Write a review' }} <i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                                <form action="{{ route('reviews.store', $item) }}" method="POST" class="content" data-loading>
                                    @csrf
                                    <div class="field">
                                        <span class="label">Your rating</span>
                                        <div class="star-input">
                                            @for ($s = 5; $s >= 1; $s--)
                                                <input type="radio" id="star-{{ $s }}" name="rating" value="{{ $s }}" @checked((int) old('rating', $userReview->rating ?? 0) === $s) required>
                                                <label for="star-{{ $s }}" title="{{ $s }} {{ Str::plural('star', $s) }}"><i class="bi bi-star-fill"></i><span class="sr-only">{{ $s }} stars</span></label>
                                            @endfor
                                        </div>
                                        @error('rating')<span class="field-error">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="field">
                                        <label for="review-title">Title <span class="optional">(optional)</span></label>
                                        <input id="review-title" class="input" name="title" maxlength="120" value="{{ old('title', $userReview->title ?? '') }}">
                                    </div>
                                    <div class="field">
                                        <label for="review-comment">Your review</label>
                                        <textarea id="review-comment" class="textarea @error('comment') is-invalid @enderror" name="comment" minlength="10" maxlength="2000" required>{{ old('comment', $userReview->comment ?? '') }}</textarea>
                                        @error('comment')<span class="field-error">{{ $message }}</span>@enderror
                                    </div>
                                    <button type="submit" class="btn btn-block">{{ $userReview ? 'Update review' : 'Submit review' }}</button>
                                </form>
                            </details>
                        @endif
                    @endauth
                </div>

                <div>
                    @forelse ($reviews as $review)
                        <article class="review">
                            <div class="review-head">
                                <div>
                                    @include('partials.shop.stars', ['rating' => $review->rating])
                                    @if ($review->title)<h4>{{ $review->title }}</h4>@endif
                                </div>
                                <span class="xsmall muted">{{ $review->created_at->format('M j, Y') }}</span>
                            </div>
                            <p style="margin-bottom:8px">{!! nl2br(e($review->comment)) !!}</p>
                            <span class="small" style="font-weight:500">{{ Str::of($review->user->name ?? 'Customer')->explode(' ')->first() }}</span>
                            @if ($review->verified_purchase)
                                &nbsp;<span class="verified"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Verified purchase</span>
                            @endif
                        </article>
                    @empty
                        <div class="empty" style="padding:48px 24px">
                            <i class="bi bi-chat-quote" aria-hidden="true"></i>
                            <p style="margin-bottom:0">Be the first to share your impression once your order arrives.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <section class="section section-alt">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">You may also like</span>
                        <h2>Related fragrances</h2>
                    </div>
                    <a href="{{ route('shop.catalog') }}" class="link-underline">Shop all</a>
                </div>
                <div class="product-grid">
                    @foreach ($related as $relatedItem)
                        @include('partials.shop.product-card', ['item' => $relatedItem])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
