@extends('layouts.admin')

@section('title', 'Orders')

@php
    $c = config('shop.currency');
    $sort = $filters['sort'] ?? 'newest';
    $current = $filters['status'] ?? null;
    $chips = [];
    if (!empty($filters['q'])) $chips['“' . $filters['q'] . '”'] = 'q';
    if (!empty($filters['from']) || !empty($filters['to'])) {
        $chips[trim((!empty($filters['from']) ? \Carbon\Carbon::parse($filters['from'])->format('M j, Y') : '…') . ' – ' . (!empty($filters['to']) ? \Carbon\Carbon::parse($filters['to'])->format('M j, Y') : 'today'))] = ['from', 'to'];
    }
@endphp

@section('content')
    <x-admin.page-header title="Orders" description="Track every order and move it through processing, shipping and delivery."
        :breadcrumbs="['Sales' => route('orders'), 'Orders' => null]">
        <x-slot:actions>
            <a href="{{ route('customer') }}" class="btn"><i class="bi bi-list-ul" aria-hidden="true"></i> Order items</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="card">
        <nav class="tabs" aria-label="Filter by status">
            <a href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}" class="tab {{ $current ? '' : 'active' }}" @unless ($current) aria-current="true" @endunless>
                All <span class="count">{{ $statusCounts['all'] }}</span>
            </a>
            @foreach ($statuses as $key => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $key, 'page' => null]) }}" class="tab {{ $current === $key ? 'active' : '' }}" @if ($current === $key) aria-current="true" @endif>
                    {{ $label }} <span class="count">{{ $statusCounts[$key] }}</span>
                </a>
            @endforeach
        </nav>

        <form class="toolbar" method="GET" action="{{ route('orders') }}" role="search">
            @foreach (['status', 'per_page'] as $keep)
                @isset($filters[$keep])<input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">@endisset
            @endforeach
            <x-admin.search-field :value="$filters['q'] ?? ''" placeholder="Order no., name, email or phone" label="Search orders" />
            <label class="toolbar-label" for="f-from">From</label>
            <input id="f-from" type="date" name="from" class="input" value="{{ $filters['from'] ?? '' }}" max="{{ now()->toDateString() }}">
            <label class="toolbar-label" for="f-to">to</label>
            <input id="f-to" type="date" name="to" class="input" value="{{ $filters['to'] ?? '' }}" max="{{ now()->toDateString() }}">
            <label class="sr-only" for="f-sort">Sort by</label>
            <select id="f-sort" name="sort" class="select" data-autosubmit>
                @foreach (['newest' => 'Newest first', 'oldest' => 'Oldest first', 'total_desc' => 'Total: high to low', 'total_asc' => 'Total: low to high', 'customer' => 'Customer A–Z'] as $value => $label)
                    <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Apply</button>
        </form>

        <x-admin.active-filters :chips="$chips" />

        @if ($orders->isEmpty())
            @if ($chips || $current)
                <x-admin.empty icon="bi-search" title="No orders match">
                    {{ $current ? 'There are no ' . strtolower($statuses[$current]) . ' orders' : 'Nothing found' }}{{ $chips ? ' for these filters' : '' }}.
                    <x-slot:action>@if ($chips)<a href="{{ route('orders', array_filter(['status' => $current])) }}" class="btn">Clear filters</a>@endif</x-slot:action>
                </x-admin.empty>
            @else
                <x-admin.empty icon="bi-receipt" title="No orders yet">Orders placed on the storefront will appear here.</x-admin.empty>
            @endif
        @else
            <div class="table-wrap">
                <table class="table responsive">
                    <thead>
                        <tr>
                            <x-admin.th-sort label="Order" asc="oldest" desc="newest" :current="$sort" />
                            <x-admin.th-sort label="Customer" asc="customer" desc="customer" :current="$sort" default="asc" />
                            <th scope="col">Items</th>
                            <x-admin.th-sort label="Total" asc="total_asc" desc="total_desc" :current="$sort" class="text-right" />
                            <th scope="col">Payment</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="actions"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            @php $next = $order->next_status; @endphp
                            <tr>
                                <td class="cell-primary">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="cell-title">{{ $order->number }}</a>
                                    <span class="cell-sub" title="{{ $order->created_at }}">{{ $order->created_at?->format('M j, Y · g:i A') }}</span>
                                </td>
                                <td data-label="Customer">
                                    <span class="cell-title" style="font-weight:400">{{ $order->name }}</span>
                                    <span class="cell-sub">{{ $order->email }}</span>
                                </td>
                                <td data-label="Items" class="num">{{ $order->total_items }}</td>
                                <td data-label="Total" class="text-right num nowrap">{{ $c }}{{ number_format($order->total_price, 2) }}</td>
                                <td data-label="Payment"><span class="small">{{ $order->payment_label }}</span></td>
                                <td data-label="Status"><x-admin.status-badge :status="$order->status" /></td>
                                <td class="actions">
                                    <div class="actions-inner">
                                        @if ($next)
                                            <form action="{{ route('editOrder', $order->id) }}" method="POST"
                                                data-confirm="{{ $order->number }} for {{ $order->name }} will move from {{ $statuses[$order->normalized_status] ?? $order->status }} to {{ $statuses[$next] }}."
                                                data-confirm-title="Mark as {{ strtolower($statuses[$next]) }}?" data-confirm-button="Mark as {{ strtolower($statuses[$next]) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm" title="Move to {{ $statuses[$next] }}">
                                                    <i class="bi bi-arrow-right-circle" aria-hidden="true"></i> {{ $statuses[$next] }}
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-ghost">View</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <x-admin.pagination :paginator="$orders" noun="order" />
    </section>
@endsection
