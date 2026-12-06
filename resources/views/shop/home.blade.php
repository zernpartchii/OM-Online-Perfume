@extends('layouts.shop')

@section('title', 'Fragrance Boutique')

@section('content')
    @php $currency = config('shop.currency'); @endphp

    {{-- Hero --}}
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-copy">
                <span class="eyebrow">The Fragrance Boutique</span>
                <h1>Find the scent that <em>stays with you</em></h1>
                <p class="lead">Explore fragrances for women, men and everyone in between. Read the notes, compare sizes, and choose the one that feels like yours.</p>
                <div class="hero-actions">
                    <a href="{{ route('shop.catalog') }}" class="btn">Explore the collection</a>
                    <a href="{{ route('shop.catalog', ['sort' => 'newest']) }}" class="btn btn-outline">New arrivals</a>
                </div>
                <div class="hero-meta">
                    <div><strong>{{ $stats['fragrances'] }}</strong>{{ Str::plural('Fragrance', $stats['fragrances']) }}</div>
                    @if ($stats['brands'])
                        <div><strong>{{ $stats['brands'] }}</strong>{{ Str::plural('House', $stats['brands']) }}</div>
                    @endif
                    <div><strong>3</strong>Collections</div>
                </div>
            </div>

            <div class="hero-visual">
                <span class="hero-ring" aria-hidden="true"></span>
                <div class="hero-arch">
                    @if ($hero)
                        <img src="{{ $hero->image_url }}" alt="{{ $hero->item }}" fetchpriority="high" width="440" height="550">
                    @else
                        <img src="{{ asset('assets/image/slider/slider1.jpg') }}" alt="" fetchpriority="high">
                    @endif
                </div>
                @if ($hero)
                    <a href="{{ route('shop.product', $hero) }}" class="hero-tag">
                        <span class="eyebrow">{{ $hero->is_featured ? 'Featured' : 'Just in' }}</span>
                        <strong>{{ $hero->item }}</strong>
                        <span class="small muted">{{ $hero->spec_line ?: $hero->brand }}{{ ($hero->spec_line || $hero->brand) ? ' · ' : '' }}{{ $currency }}{{ number_format((float) $hero->price, 2) }}</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Service values --}}
    <section class="container">
        <div class="values">
            <div class="value"><i class="bi bi-bag-heart" aria-hidden="true"></i><div><strong>Shop freely</strong><span>Browse and fill your bag — no account needed until checkout.</span></div></div>
            <div class="value"><i class="bi bi-droplet-half" aria-hidden="true"></i><div><strong>Know the scent</strong><span>Top, heart and base notes wherever the house provides them.</span></div></div>
            <div class="value"><i class="bi bi-truck" aria-hidden="true"></i><div><strong>Track every order</strong><span>Follow your order from placement to your door.</span></div></div>
            <div class="value"><i class="bi bi-cash-coin" aria-hidden="true"></i><div><strong>{{ collect(config('shop.payment_methods'))->pluck('label')->join(', ') }}</strong><span>Simple, familiar payment.</span></div></div>
        </div>
    </section>

    {{-- Featured --}}
    @if ($featured->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">Curated</span>
                        <h2>Featured fragrances</h2>
                        <p>Hand-picked from the boutique this season.</p>
                    </div>
                    <a href="{{ route('shop.catalog', ['collection' => 'featured']) }}" class="link-underline">View all</a>
                </div>
                <div class="product-grid">
                    @foreach ($featured->take(4) as $item)
                        @include('partials.shop.product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Collections --}}
    <section class="section {{ $featured->isNotEmpty() ? 'section-alt' : '' }}">
        <div class="container">
            <div class="section-head centered reveal">
                <span class="eyebrow">Collections</span>
                <h2>Shop by collection</h2>
            </div>

            <div class="tiles reveal" style="margin-bottom:72px">
                @foreach ($collections as $key => $collection)
                    @php $cover = $collection['items']->first(); @endphp
                    <a href="{{ route('shop.catalog', ['gender' => [$key]]) }}" class="tile {{ $cover ? '' : 'tile-plain' }}">
                        @if ($cover)
                            <img src="{{ $cover->image_url }}" alt="" loading="lazy">
                        @endif
                        <span class="eyebrow">{{ $collection['count'] ? $collection['count'] . ' ' . Str::plural('fragrance', $collection['count']) : 'Coming soon' }}</span>
                        <h3>{{ $key === 'unisex' ? 'Unisex' : ($key === 'women' ? "Women's" : "Men's") }}</h3>
                        <span class="link-underline">Discover</span>
                    </a>
                @endforeach
            </div>

            <div data-tabs>
                <div class="tabs" role="tablist">
                    @foreach ($collections as $key => $collection)
                        <button type="button" class="tab {{ $loop->first ? 'is-active' : '' }}" data-tab="{{ $key }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $key === 'unisex' ? 'Unisex' : ($key === 'women' ? "Women's Fragrances" : "Men's Fragrances") }}
                        </button>
                    @endforeach
                </div>
                @foreach ($collections as $key => $collection)
                    <div class="tab-panel {{ $loop->first ? 'is-active' : '' }}" data-tab-panel="{{ $key }}" role="tabpanel">
                        @if ($collection['items']->isNotEmpty())
                            <div class="product-grid">
                                @foreach ($collection['items'] as $item)
                                    @include('partials.shop.product-card', ['item' => $item])
                                @endforeach
                            </div>
                            <div class="text-center" style="margin-top:44px">
                                <a href="{{ route('shop.catalog', ['gender' => [$key]]) }}" class="btn btn-outline">Shop all {{ strtolower($collection['label']) }}</a>
                            </div>
                        @else
                            <div class="empty">
                                <i class="bi bi-droplet" aria-hidden="true"></i>
                                <h3>Coming soon</h3>
                                <p>Our {{ strtolower($collection['label']) }} collection is being prepared. Explore the full catalogue in the meantime.</p>
                                <a href="{{ route('shop.catalog') }}" class="btn btn-outline">Browse all fragrances</a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Best sellers --}}
    @if ($bestSellers->isNotEmpty())
        <section class="section section-champagne">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">Most loved</span>
                        <h2>Best sellers</h2>
                        <p>The fragrances our customers order most.</p>
                    </div>
                    <a href="{{ route('shop.catalog', ['sort' => 'popular']) }}" class="link-underline">View all</a>
                </div>
                <div class="product-grid">
                    @foreach ($bestSellers->take(4) as $item)
                        @include('partials.shop.product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Special offers / editorial promotion --}}
    <section class="section">
        <div class="container">
            @if ($offers->isNotEmpty())
                @php $offer = $offers->first(); @endphp
                <div class="promo reveal">
                    <div class="promo-media"><img src="{{ $offer->image_url }}" alt="{{ $offer->item }}" loading="lazy" style="object-fit:contain;padding:8%;background:#f4ece0"></div>
                    <div class="promo-copy">
                        <span class="eyebrow">Special offer</span>
                        <h2>{{ $offer->item }} &mdash; save {{ $offer->discount_percent }}%</h2>
                        <p>Now {{ $currency }}{{ number_format((float) $offer->price, 2) }}, down from {{ $currency }}{{ number_format((float) $offer->original_price, 2) }}{{ $offers->count() > 1 ? ', with more fragrances on offer.' : '.' }}</p>
                        <div class="hero-actions">
                            <a href="{{ route('shop.product', $offer) }}" class="btn btn-light">Shop the offer</a>
                            @if ($offers->count() > 1)
                                <a href="{{ route('shop.catalog', ['collection' => 'offers']) }}" class="btn btn-ghost" style="--btn-fg:#fff">All offers</a>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="promo reveal">
                    <div class="promo-media"><img src="{{ asset('assets/image/slider/slider1.jpg') }}" alt="" loading="lazy"></div>
                    <div class="promo-copy">
                        <span class="eyebrow">Discover by notes</span>
                        <h2>Search by the notes you love</h2>
                        <p>Rose, oud, vanilla, citrus — search any note, brand or name and filter by family, concentration and size to find your match.</p>
                        <form action="{{ route('shop.catalog') }}" method="GET" class="newsletter-form" role="search" style="margin-top:0">
                            <label for="note-search" class="sr-only">Search notes</label>
                            <input id="note-search" type="search" name="q" class="input" placeholder="Try “rose” or “vanilla”" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.35)">
                            <button type="submit" class="btn btn-light">Search</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- New arrivals --}}
    @if ($newArrivals->isNotEmpty())
        <section class="section section-alt">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow">Just arrived</span>
                        <h2>New arrivals</h2>
                        <p>The latest additions to the boutique.</p>
                    </div>
                    <a href="{{ route('shop.catalog', ['sort' => 'newest']) }}" class="link-underline">View all</a>
                </div>
                <div class="product-grid">
                    @foreach ($newArrivals->take(4) as $item)
                        @include('partials.shop.product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @else
        <section class="section">
            <div class="container">
                <div class="empty">
                    <i class="bi bi-stars" aria-hidden="true"></i>
                    <h3>Our collection is on its way</h3>
                    <p>New fragrances will appear here as soon as they are added to the boutique.</p>
                </div>
            </div>
        </section>
    @endif

    {{-- Exclusive & luxury --}}
    @if ($exclusive->isNotEmpty())
        <section class="section section-dark">
            <div class="container">
                <div class="section-head reveal">
                    <div>
                        <span class="eyebrow" style="color:#d9c29a">The private collection</span>
                        <h2>Exclusive &amp; luxury</h2>
                        <p style="color:#b9ae9f">Rare compositions and our most precious bottles.</p>
                    </div>
                    <a href="{{ route('shop.catalog', ['collection' => 'exclusive']) }}" class="link-underline" style="color:#fff">View all</a>
                </div>
                <div class="product-grid on-dark">
                    @foreach ($exclusive as $item)
                        @include('partials.shop.product-card', ['item' => $item])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Brands --}}
    @if ($brands->isNotEmpty())
        <section class="section">
            <div class="container">
                <div class="section-head centered reveal">
                    <span class="eyebrow">The houses</span>
                    <h2>Popular perfume brands</h2>
                </div>
                <div class="brand-list reveal">
                    @foreach ($brands as $brand)
                        <a href="{{ route('shop.catalog', ['brand' => [$brand->brand]]) }}">
                            <strong>{{ $brand->brand }}</strong>
                            <span>{{ $brand->total }} {{ Str::plural('fragrance', $brand->total) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Newsletter --}}
    <section class="section section-champagne">
        <div class="container">
            <div class="newsletter reveal">
                <span class="eyebrow">The journal</span>
                <h2>Be the first to know</h2>
                <p>New arrivals, special offers and fragrance notes — delivered to your inbox. Unsubscribe anytime.</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form" data-newsletter>
                    @csrf
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input id="newsletter-email" class="input" type="email" name="email" placeholder="Your email address" required autocomplete="email">
                    <button type="submit" class="btn">Subscribe</button>
                </form>
                <div class="newsletter-msg" role="status"></div>
            </div>
        </div>
    </section>
@endsection
