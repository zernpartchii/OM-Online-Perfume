@extends('layouts.admin')

@section('title', 'Order items')

@php
    $c = config('shop.currency');
    $sort = $filters['sort'] ?? 'newest';
    $chips = [];
    if (!empty($filters['q'])) $chips['“' . $filters['q'] . '”'] = 'q';
    if (!empty($filters['status'])) $chips[$statuses[$filters['status']]] = 'status';
@endphp

@section('content')
    <x-admin.page-header title="Order items" description="Every product line across all orders — useful for seeing who bought what."
        :breadcrumbs="['Sales' => route('orders'), 'Order items' => null]">
        <x-slot:actions>
            <a href="{{ route('orders') }}" class="btn"><i class="bi bi-receipt" aria-hidden="true"></i> View orders</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="card">
        <form class="toolbar" method="GET" action="{{ route('customer') }}" role="search">
            @isset($filters['per_page'])<input type="hidden" name="per_page" value="{{ $filters['per_page'] }}">@endisset
            <x-admin.search-field :value="$filters['q'] ?? ''" placeholder="Customer, order no. or product" label="Search order items" />
            <label class="sr-only" for="f-status">Order status</label>
            <select id="f-status" name="status" class="select" data-autosubmit>
                <option value="">Any status</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="f-sort">Sort by</label>
            <select id="f-sort" name="sort" class="select" data-autosubmit>
                @foreach (['newest' => 'Newest first', 'oldest' => 'Oldest first', 'qty_desc' => 'Quantity: high to low', 'total_desc' => 'Line total: high to low', 'total_asc' => 'Line total: low to high'] as $value => $label)
                    <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

        <x-admin.active-filters :chips="$chips" />

        @if ($lines->isEmpty())
            <x-admin.empty :icon="$chips ? 'bi-search' : 'bi-list-ul'" :title="$chips ? 'No order items match' : 'No order items yet'">
                {{ $chips ? 'Try a different search or clear the filters.' : 'Products in placed orders will be listed here.' }}
                <x-slot:action>@if ($chips)<a href="{{ route('customer') }}" class="btn">Clear filters</a>@endif</x-slot:action>
            </x-admin.empty>
        @else
            <div class="table-wrap">
                <table class="table responsive">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Order</th>
                            <th scope="col">Customer</th>
                            <x-admin.th-sort label="Qty" asc="qty_desc" desc="qty_desc" :current="$sort" class="text-right" />
                            <th scope="col" class="text-right">Unit price</th>
                            <x-admin.th-sort label="Line total" asc="total_asc" desc="total_desc" :current="$sort" class="text-right" />
                            <th scope="col">Status</th>
                            <x-admin.th-sort label="Date" asc="oldest" desc="newest" :current="$sort" />
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lines as $line)
                            <tr>
                                <td class="cell-primary">
                                    <div class="cell-main">
                                        @if ($line->item)<img src="{{ $line->item->image_url }}" alt="" class="cell-thumb" loading="lazy">@endif
                                        <div style="min-width:0">
                                            <span class="cell-title">{{ $line->item->item ?? 'Product #' . $line->item_id }}</span>
                                            <span class="cell-sub">{{ $line->item->brand ?? '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Order"><a href="{{ route('admin.orders.show', $line->order_id) }}" class="card-link">{{ $line->order->number }}</a></td>
                                <td data-label="Customer">{{ $line->order->name }}</td>
                                <td data-label="Qty" class="text-right num">{{ $line->quantity }}</td>
                                <td data-label="Unit price" class="text-right num nowrap">{{ $c }}{{ number_format($line->quantity ? $line->total_price / $line->quantity : 0, 2) }}</td>
                                <td data-label="Line total" class="text-right num nowrap"><strong style="font-weight:500">{{ $c }}{{ number_format($line->total_price, 2) }}</strong></td>
                                <td data-label="Status"><x-admin.status-badge :status="$line->order->status" /></td>
                                <td data-label="Date" class="nowrap small">{{ $line->order->created_at?->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <x-admin.pagination :paginator="$lines" noun="line" />
    </section>
@endsection
