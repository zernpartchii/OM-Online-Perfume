@extends('account.layout')

@section('title', 'My account')
@section('heading', 'Hello, ' . Str::of($user->name)->explode(' ')->first())

@section('account')
    <div class="stats">
        <a href="{{ route('account.orders') }}" class="stat"><span>Orders</span><strong>{{ $stats['orders'] }}</strong></a>
        <a href="{{ route('account.orders') }}" class="stat"><span>In progress</span><strong>{{ $stats['active'] }}</strong></a>
        <a href="{{ route('users/wishlist') }}" class="stat"><span>Wishlist</span><strong>{{ $stats['wishlist'] }}</strong></a>
        <a href="{{ route('account.addresses') }}" class="stat"><span>Addresses</span><strong>{{ $stats['addresses'] }}</strong></a>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Recent orders</h2>
            @if ($stats['orders'])
                <a href="{{ route('account.orders') }}" class="link-underline">All orders</a>
            @endif
        </div>
        @forelse ($recentOrders as $order)
            @include('account.partials.order-card', ['order' => $order])
        @empty
            <div class="empty" style="padding:44px 20px">
                <i class="bi bi-bag" aria-hidden="true"></i>
                <h3>No orders yet</h3>
                <p>When you place an order it will appear here so you can follow it to your door.</p>
                <a href="{{ route('shop.catalog') }}" class="btn btn-outline">Start shopping</a>
            </div>
        @endforelse
    </div>

    <div class="form-grid" style="gap:24px">
        <div class="panel" style="margin:0">
            <div class="panel-head"><h2>Profile</h2><a href="{{ route('account.profile') }}" class="link-underline">Edit</a></div>
            <p style="margin:0">{{ $user->name }}<br><span class="muted">{{ $user->email }}</span>@if ($user->phone && $user->phone !== '9876543210')<br><span class="muted">{{ $user->phone }}</span>@endif</p>
        </div>
        <div class="panel" style="margin:0">
            <div class="panel-head"><h2>Default address</h2><a href="{{ route('account.addresses') }}" class="link-underline">Manage</a></div>
            @if ($defaultAddress)
                <p style="margin:0">{{ $defaultAddress->recipient_name }}<br><span class="muted">{{ $defaultAddress->single_line }}</span><br><span class="muted">{{ $defaultAddress->phone }}</span></p>
            @else
                <p class="muted" style="margin:0">No saved address yet. Add one now or save it during checkout.</p>
            @endif
        </div>
    </div>
@endsection
