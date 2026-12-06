@php $contact = config('shop.contact'); @endphp
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route('index') }}" class="brand">
                    <span class="brand-mark">OM</span>
                    <span class="brand-sub">Perfume Online</span>
                </a>
                <p style="max-width:340px">A curated fragrance boutique. Explore each scent's notes, compare sizes and order online.</p>
                @if (array_filter($contact))
                    <ul style="margin-top:20px">
                        @if ($contact['email'])
                            <li><i class="bi bi-envelope" aria-hidden="true"></i>&nbsp; <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                        @endif
                        @if ($contact['phone'])
                            <li><i class="bi bi-telephone" aria-hidden="true"></i>&nbsp; <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></li>
                        @endif
                        @if ($contact['address'])
                            <li><i class="bi bi-geo-alt" aria-hidden="true"></i>&nbsp; {{ $contact['address'] }}</li>
                        @endif
                    </ul>
                @endif
            </div>
            <div>
                <h4>Shop</h4>
                <ul>
                    <li><a href="{{ route('shop.catalog') }}">All fragrances</a></li>
                    <li><a href="{{ route('shop.catalog', ['gender' => ['women']]) }}">For women</a></li>
                    <li><a href="{{ route('shop.catalog', ['gender' => ['men']]) }}">For men</a></li>
                    <li><a href="{{ route('shop.catalog', ['gender' => ['unisex']]) }}">Unisex</a></li>
                    <li><a href="{{ route('shop.catalog', ['sort' => 'newest']) }}">New arrivals</a></li>
                    <li><a href="{{ route('shop.catalog', ['collection' => 'offers']) }}">Special offers</a></li>
                </ul>
            </div>
            <div>
                <h4>Account</h4>
                <ul>
                    @auth
                        <li><a href="{{ route('account.dashboard') }}">My account</a></li>
                        <li><a href="{{ route('account.orders') }}">Order history</a></li>
                        <li><a href="{{ route('users/wishlist') }}">Wishlist</a></li>
                        <li><a href="{{ route('account.addresses') }}">Addresses</a></li>
                    @else
                        <li><a href="{{ route('login') }}" data-auth-open="login">Sign in</a></li>
                        <li><a href="{{ route('register') }}" data-auth-open="register">Create an account</a></li>
                    @endauth
                    <li><a href="{{ route('cart.index') }}">Shopping bag</a></li>
                </ul>
            </div>
            <div>
                <h4>The House</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ config('shop.name') }}. All rights reserved.</span>
            <div class="footer-pay" aria-label="Accepted payment methods">
                @foreach (config('shop.payment_methods') as $method)
                    <span>{{ $method['label'] }}</span>
                @endforeach
            </div>
        </div>
    </div>
</footer>
