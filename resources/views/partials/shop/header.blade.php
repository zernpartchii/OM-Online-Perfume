@php
    $threshold = config('shop.free_shipping_threshold');
    $currency = config('shop.currency');
    $navLinks = [
        ['label' => 'Shop All', 'url' => route('shop.catalog'), 'active' => request()->routeIs('shop.catalog') && !request()->hasAny(['gender', 'collection'])],
        ['label' => 'Women', 'url' => route('shop.catalog', ['gender' => ['women']]), 'active' => in_array('women', (array) request('gender'))],
        ['label' => 'Men', 'url' => route('shop.catalog', ['gender' => ['men']]), 'active' => in_array('men', (array) request('gender'))],
        ['label' => 'Unisex', 'url' => route('shop.catalog', ['gender' => ['unisex']]), 'active' => in_array('unisex', (array) request('gender'))],
        ['label' => 'New In', 'url' => route('shop.catalog', ['sort' => 'newest']), 'active' => request('sort') === 'newest'],
        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
    ];
@endphp

<div class="announcement">
    @if ($threshold)
        Free shipping on orders over {{ $currency }}{{ number_format($threshold) }}
    @else
        Browse and build your cart freely &mdash; an account is only needed at checkout
    @endif
</div>

<header class="site-header">
    <div class="container header-inner">
        <div class="header-left">
            <button class="icon-btn nav-toggle" type="button" data-drawer-open aria-label="Open menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <nav class="main-nav" aria-label="Main">
                @foreach (array_slice($navLinks, 0, 5) as $link)
                    <a href="{{ $link['url'] }}" class="{{ $link['active'] ? 'is-active' : '' }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
        </div>

        <a href="{{ route('index') }}" class="brand" aria-label="{{ config('shop.name') }} home">
            <span class="brand-mark">OM</span>
            <span class="brand-sub">Perfume Online</span>
        </a>

        <div class="header-actions">
            <button class="icon-btn" type="button" data-search-toggle aria-label="Search" aria-expanded="false" aria-controls="search-panel">
                <i class="bi bi-search" aria-hidden="true"></i>
            </button>

            @auth
                <div class="account-menu">
                    <button class="icon-btn" type="button" data-account-toggle aria-label="My account" aria-expanded="false">
                        <i class="bi bi-person" aria-hidden="true"></i>
                    </button>
                    <div class="account-dropdown" role="menu">
                        <div class="hello">
                            <span class="xsmall muted">Signed in as</span>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" role="menuitem"><i class="bi bi-speedometer2"></i> Admin dashboard</a>
                        @endif
                        <a href="{{ route('account.dashboard') }}" role="menuitem"><i class="bi bi-grid"></i> My account</a>
                        <a href="{{ route('account.orders') }}" role="menuitem"><i class="bi bi-bag"></i> Orders</a>
                        <a href="{{ route('users/wishlist') }}" role="menuitem"><i class="bi bi-heart"></i> Wishlist</a>
                        <a href="{{ route('account.profile') }}" role="menuitem"><i class="bi bi-person-gear"></i> Profile &amp; security</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" role="menuitem"><i class="bi bi-box-arrow-right"></i> Sign out</button>
                        </form>
                    </div>
                </div>
                <a href="{{ route('users/wishlist') }}" class="icon-btn hide-xs" aria-label="Wishlist">
                    <i class="bi bi-heart" aria-hidden="true"></i>
                </a>
            @else
                <a href="{{ route('login') }}" class="icon-btn" data-auth-open="login" aria-label="Sign in">
                    <i class="bi bi-person" aria-hidden="true"></i>
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="icon-btn" aria-label="Shopping bag, {{ $cartCount }} items">
                <i class="bi bi-bag" aria-hidden="true"></i>
                <span class="count {{ $cartCount ? '' : 'is-empty' }}" data-cart-count>{{ $cartCount }}</span>
            </a>
        </div>
    </div>

    <div class="search-panel" id="search-panel">
        <div class="container">
            <form action="{{ route('shop.catalog') }}" method="GET" class="search-form" role="search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label for="site-search" class="sr-only">Search perfumes</label>
                <input id="site-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search by perfume, brand or note…" autocomplete="off">
                <button type="submit" class="btn btn-sm">Search</button>
            </form>
            @if (!empty($searchSuggestions))
                <div class="search-suggest">
                    <span class="xsmall muted" style="letter-spacing:.14em;text-transform:uppercase;margin-right:6px">Try</span>
                    @foreach ($searchSuggestions as $suggestion)
                        <a class="chip" href="{{ route('shop.catalog', ['q' => $suggestion]) }}">{{ $suggestion }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</header>

<div class="drawer-backdrop" id="drawer-backdrop"></div>
<aside class="drawer" id="mobile-drawer" aria-label="Menu">
    <div class="drawer-head">
        <a href="{{ route('index') }}" class="brand"><span class="brand-mark">OM</span></a>
        <button class="icon-btn" type="button" data-drawer-close aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
    </div>
    <nav aria-label="Mobile">
        @foreach ($navLinks as $link)
            <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
        @endforeach
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
    <div class="drawer-foot">
        @auth
            <a href="{{ route('account.dashboard') }}" class="btn btn-outline btn-block">My account</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-ghost btn-block">Sign out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-block" data-auth-open="login">Sign in</a>
            <a href="{{ route('register') }}" class="btn btn-outline btn-block" data-auth-open="register">Create account</a>
        @endauth
    </div>
</aside>
