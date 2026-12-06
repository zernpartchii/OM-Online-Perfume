@extends('account.layout')

@section('title', 'Orders')
@section('heading', 'Order history')
@section('crumb', 'Orders')

@section('account')
    <div class="active-filters" style="margin-bottom:24px">
        <a href="{{ route('account.orders') }}" class="chip {{ !$status ? 'is-active' : '' }}">All</a>
        @foreach (config('shop.order_statuses') as $key => $label)
            <a href="{{ route('account.orders', ['status' => $key]) }}" class="chip {{ $status === $key ? 'is-active' : '' }}">
                {{ $label }} @if (!empty($counts[$key]))<span style="opacity:.7">({{ $counts[$key] }})</span>@endif
            </a>
        @endforeach
    </div>

    @forelse ($orders as $order)
        @include('account.partials.order-card', ['order' => $order])
    @empty
        <div class="empty">
            <i class="bi bi-receipt" aria-hidden="true"></i>
            <h3>{{ $status ? 'No orders with this status' : 'No orders yet' }}</h3>
            <p>{{ $status ? 'Try another status or view all of your orders.' : 'Your orders will appear here once you check out.' }}</p>
            <a href="{{ $status ? route('account.orders') : route('shop.catalog') }}" class="btn btn-outline">{{ $status ? 'View all orders' : 'Start shopping' }}</a>
        </div>
    @endforelse

    {{ $orders->links('partials.shop.pagination') }}
@endsection
