@extends('layouts.shop')

@section('content')
    <section class="page-head" style="padding:44px 0 32px">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a><span aria-hidden="true">/</span>
                <a href="{{ route('account.dashboard') }}">My account</a>
                @hasSection('crumb')<span aria-hidden="true">/</span><span>@yield('crumb')</span>@endif
            </nav>
            <h1>@yield('heading')</h1>
        </div>
    </section>

    <div class="container">
        <div class="account">
            <nav class="account-nav" aria-label="Account">
                <div class="who">
                    <span class="xsmall muted">Welcome</span>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span class="xsmall muted">{{ auth()->user()->email }}</span>
                </div>
                <a href="{{ route('account.dashboard') }}" class="{{ request()->routeIs('account.dashboard') ? 'is-active' : '' }}"><i class="bi bi-grid"></i> Overview</a>
                <a href="{{ route('account.orders') }}" class="{{ request()->routeIs('account.orders*') ? 'is-active' : '' }}"><i class="bi bi-bag"></i> Orders</a>
                <a href="{{ route('users/wishlist') }}" class="{{ request()->routeIs('users/wishlist') ? 'is-active' : '' }}"><i class="bi bi-heart"></i> Wishlist</a>
                <a href="{{ route('account.addresses') }}" class="{{ request()->routeIs('account.addresses') ? 'is-active' : '' }}"><i class="bi bi-geo-alt"></i> Addresses</a>
                <a href="{{ route('account.profile') }}" class="{{ request()->routeIs('account.profile') ? 'is-active' : '' }}"><i class="bi bi-person-gear"></i> Profile &amp; security</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="bi bi-box-arrow-right"></i> Sign out</button>
                </form>
            </nav>
            <div>
                @yield('account')
            </div>
        </div>
    </div>
@endsection
