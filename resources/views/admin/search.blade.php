@extends('layouts.admin')

@section('title', $term ? 'Search: ' . $term : 'Search')

@php
    $c = config('shop.currency');
    $total = $results ? collect($results)->sum(fn ($r) => $r->count()) : 0;
@endphp

@section('content')
    <x-admin.page-header title="Search" :description="$term ? ($total ? 'Top matches for “' . $term . '” across orders, products and messages.' : 'Nothing matched “' . $term . '”.') : 'Find orders, products and customer messages.'"
        :breadcrumbs="['Search' => null]" />

    <form class="card mb-section" method="GET" action="{{ route('admin.search') }}" role="search">
        <div class="toolbar" style="border-bottom:0">
            <div class="search" style="max-width:none">
                <i class="bi bi-search" aria-hidden="true"></i>
                <label for="search-page-q" class="sr-only">Search</label>
                <input id="search-page-q" type="search" name="q" class="input" value="{{ $term }}" placeholder="Order no. (OM-000012), customer, email, product, brand…" maxlength="100" autofocus>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    @if ($results)
        @if ($total === 0)
            <section class="card">
                <x-admin.empty icon="bi-search" title="No results">Check the spelling, or search by order number, customer email or product name.</x-admin.empty>
            </section>
        @else
            <section class="card search-section">
                <div class="card-header">
                    <h2 class="card-title">Orders <span class="muted">({{ $results['orders']->count() }})</span></h2>
                    @if ($results['orders']->isNotEmpty())<a href="{{ route('orders', ['q' => $term]) }}" class="card-link">See all matching orders <i class="bi bi-arrow-right"></i></a>@endif
                </div>
                @forelse ($results['orders'] as $order)
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="list-row">
                        <span class="stat-icon blue" aria-hidden="true"><i class="bi bi-receipt"></i></span>
                        <span class="grow"><span class="cell-title">{{ $order->number }} · {{ $order->name }}</span><span class="cell-sub truncate">{{ $order->email }} · {{ $order->created_at?->format('M j, Y') }}</span></span>
                        <x-admin.status-badge :status="$order->status" />
                        <span class="num nowrap" style="min-width:90px;text-align:right">{{ $c }}{{ number_format($order->total_price, 2) }}</span>
                    </a>
                @empty
                    <p class="card-body muted">No matching orders.</p>
                @endforelse
            </section>

            <section class="card search-section">
                <div class="card-header">
                    <h2 class="card-title">Products <span class="muted">({{ $results['products']->count() }})</span></h2>
                    @if ($results['products']->isNotEmpty())<a href="{{ route('product', ['q' => $term]) }}" class="card-link">See all matching products <i class="bi bi-arrow-right"></i></a>@endif
                </div>
                @forelse ($results['products'] as $item)
                    <a href="{{ route('editItem', $item->id) }}" class="list-row">
                        <img src="{{ $item->image_url }}" alt="" class="cell-thumb" loading="lazy">
                        <span class="grow"><span class="cell-title">{{ $item->item }}</span><span class="cell-sub truncate">{{ implode(' · ', array_filter([$item->brand, $item->spec_line])) }}</span></span>
                        <x-admin.stock-badge :item="$item" />
                        <span class="num nowrap" style="min-width:90px;text-align:right">{{ $c }}{{ number_format($item->price, 2) }}</span>
                    </a>
                @empty
                    <p class="card-body muted">No matching products.</p>
                @endforelse
            </section>

            <section class="card search-section">
                <div class="card-header">
                    <h2 class="card-title">Messages <span class="muted">({{ $results['messages']->count() }})</span></h2>
                    @if ($results['messages']->isNotEmpty())<a href="{{ route('users', ['q' => $term]) }}" class="card-link">See all matching messages <i class="bi bi-arrow-right"></i></a>@endif
                </div>
                @forelse ($results['messages'] as $message)
                    <a href="{{ route('users', ['q' => $message->email]) }}" class="list-row">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                        <span class="grow"><span class="cell-title">{{ $message->name }}</span><span class="cell-sub truncate">{{ Str::limit($message->comment, 110) }}</span></span>
                        <span class="small muted nowrap">{{ $message->created_at?->format('M j, Y') }}</span>
                    </a>
                @empty
                    <p class="card-body muted">No matching messages.</p>
                @endforelse
            </section>
        @endif
    @endif
@endsection
