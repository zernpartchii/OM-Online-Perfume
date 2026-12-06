<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{!! trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')) . ' &mdash; ' : '' !!}{{ config('shop.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Discover fragrances for women, men and everyone at ' . config('shop.name') . '. Explore notes, compare sizes and order online.')">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/icon/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/shop.css') }}?v={{ filemtime(public_path('assets/css/shop.css')) }}">
    @stack('head')
</head>

<body
    data-auth="{{ auth()->check() ? '1' : '0' }}"
    data-cart-url="{{ route('cart.index') }}"
    data-checkout-url="{{ route('checkout') }}"
    data-login-url="{{ route('login') }}"
    data-register-url="{{ route('register') }}"
    class="@yield('body_class')">

    <a href="#main" class="sr-only">Skip to content</a>

    @include('partials.shop.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.shop.footer')

    @guest
        @include('partials.shop.auth-modal')
    @endguest

    <div class="toasts" id="toasts" aria-live="polite"></div>
    @include('partials.shop.flash')

    <script src="{{ asset('assets/js/shop.js') }}?v={{ filemtime(public_path('assets/js/shop.js')) }}"></script>
    @stack('scripts')
</body>

</html>
