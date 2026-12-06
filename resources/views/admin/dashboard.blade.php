@extends('layouts.admin')

@section('title', 'Dashboard')

@php
    $c = config('shop.currency');
    $money = fn ($v, $d = 0) => $c . number_format((float) $v, $d);
    $maxStatus = max(1, max(array_intersect_key($statusCounts, \App\Http\Controllers\AdminController::STATUSES)));
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $chartConfig = [
        'type' => 'bar',
        'labels' => $chart['labels'],
        'datasets' => [
            ['label' => 'Order value', 'data' => $chart['revenue'], 'backgroundColor' => '#d9c7a6', 'hoverBackgroundColor' => '#a2834f', 'order' => 2],
            ['type' => 'line', 'label' => 'Orders', 'data' => $chart['orders'], 'borderColor' => '#1c1917', 'backgroundColor' => '#1c1917', 'yAxisID' => 'y1', 'order' => 1, 'tension' => 0, 'pointRadius' => 2, 'borderWidth' => 1.5],
        ],
    ];
    $firstName = Str::of(auth()->user()->name)->explode(' ')->first();
@endphp

@section('content')
    <x-admin.page-header :title="$greeting . ', ' . $firstName"
        :description="'Here\'s what\'s happening in your store today, ' . now()->format('l, F j') . '.'">
        <x-slot:actions>
            <a href="{{ route('orders', ['status' => 'pending']) }}" class="btn"><i class="bi bi-receipt" aria-hidden="true"></i> Pending orders</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add product</a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Primary KPIs --}}
    <section class="grid grid-4 mb-section" aria-label="Key figures this week">
        <x-admin.stat label="Order value this week" :value="$money($metrics['weekIncome'])" icon="bi-cash-stack">
            <x-admin.trend :change="$metrics['weekIncomeChange']" />
        </x-admin.stat>
        <x-admin.stat label="Orders this week" :value="number_format($metrics['weekOrders'])" icon="bi-bag-check" tone="blue">
            <x-admin.trend :change="$metrics['weekOrdersChange']" />
        </x-admin.stat>
        <x-admin.stat label="Pending orders" :value="number_format($metrics['pendingOrders'])" icon="bi-hourglass-split" tone="amber" :href="route('orders', ['status' => 'pending'])">
            {{ $metrics['pendingOrders'] ? 'Waiting to be processed' : 'Nothing waiting — nice work' }}
        </x-admin.stat>
        <x-admin.stat label="Avg. order value (week)" :value="$metrics['averageOrderValue'] === null ? '—' : $money($metrics['averageOrderValue'], 2)" icon="bi-graph-up-arrow" tone="green">
            Today: {{ $money($metrics['dailyIncome']) }} from {{ $metrics['dailyOrders'] }} {{ Str::plural('order', $metrics['dailyOrders']) }}
        </x-admin.stat>
    </section>

    {{-- Store totals --}}
    <section class="card mini-stats mb-section" aria-label="Store totals">
        <div class="mini-stat"><i class="bi bi-wallet2" aria-hidden="true"></i><div><div class="value">{{ $money($metrics['totalIncome']) }}</div><div class="label">Total order value · all time</div></div></div>
        <div class="mini-stat"><i class="bi bi-receipt" aria-hidden="true"></i><div><div class="value">{{ number_format($metrics['totalOrders']) }}</div><div class="label">Orders · {{ number_format($metrics['completedOrders']) }} completed</div></div></div>
        <div class="mini-stat"><i class="bi bi-people" aria-hidden="true"></i><div><div class="value">{{ number_format($metrics['customers']) }}</div><div class="label">Registered customers</div></div></div>
        <a href="{{ route('product') }}" class="mini-stat"><i class="bi bi-box-seam" aria-hidden="true"></i><div><div class="value">{{ number_format($metrics['products']) }}</div><div class="label">Products · {{ $metrics['lowStock'] }} low, {{ $metrics['outOfStock'] }} out</div></div></a>
    </section>

    <div class="grid grid-main-side stretch mb-section">
        {{-- 30-day chart --}}
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Orders &amp; order value</h2>
                    <p class="card-subtitle">Last 30 days, all placed orders</p>
                </div>
                <a href="{{ route('sales') }}" class="card-link">Sales reports <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="card-body">
                @if ($chart['hasData'])
                    <div class="chart-box">
                        <canvas role="img" aria-label="Daily order value and order count for the last 30 days" data-chart="{{ json_encode($chartConfig) }}"></canvas>
                    </div>
                @else
                    <x-admin.empty icon="bi-bar-chart" title="No orders in the last 30 days">
                        The chart fills in automatically as customers place orders.
                    </x-admin.empty>
                @endif
            </div>
        </section>

        {{-- Status breakdown --}}
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Orders by status</h2>
                    <p class="card-subtitle">{{ number_format($statusCounts['all']) }} {{ Str::plural('order', $statusCounts['all']) }} in total</p>
                </div>
            </div>
            <div class="card-body">
                <div class="status-bars">
                    @foreach (\App\Http\Controllers\AdminController::STATUSES as $key => $label)
                        <a class="status-bar-row" href="{{ route('orders', ['status' => $key]) }}">
                            <span>{{ $label }}</span>
                            <span class="bar-track" aria-hidden="true"><span class="bar-fill {{ $key }}" style="width: {{ $statusCounts[$key] ? max(2, round($statusCounts[$key] / $maxStatus * 100)) : 0 }}%"></span></span>
                            <span class="num text-right">{{ $statusCounts[$key] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <div class="grid grid-main-side">
        {{-- Recent orders --}}
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Recent orders</h2>
                <a href="{{ route('orders') }}" class="card-link">View all <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            @if ($recentOrders->isEmpty())
                <x-admin.empty icon="bi-receipt" title="No orders yet">Orders placed on the storefront will appear here.</x-admin.empty>
            @else
                <div class="table-wrap">
                    <table class="table responsive">
                        <thead>
                            <tr><th scope="col">Order</th><th scope="col">Customer</th><th scope="col">Status</th><th scope="col" class="text-right">Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="cell-primary">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="cell-title">{{ $order->number }}</a>
                                        <span class="cell-sub">{{ $order->created_at?->diffForHumans() }}</span>
                                    </td>
                                    <td data-label="Customer"><span class="cell-title" style="font-weight:400">{{ $order->name }}</span></td>
                                    <td data-label="Status"><x-admin.status-badge :status="$order->status" /></td>
                                    <td data-label="Total" class="text-right num">{{ $money($order->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="stack">
            {{-- Inventory alerts --}}
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Inventory alerts</h2>
                    <a href="{{ route('product', ['sort' => 'stock_asc']) }}" class="card-link">Manage stock <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                @if ($inventoryAlerts->isEmpty())
                    <x-admin.empty icon="bi-check2-circle" title="Stock levels look healthy" :compact="true">No product has {{ \App\Models\Item::LOW_STOCK }} or fewer units left.</x-admin.empty>
                @else
                    <ul class="list">
                        @foreach ($inventoryAlerts as $item)
                            <li class="list-row">
                                <img src="{{ $item->image_url }}" alt="" class="cell-thumb" loading="lazy">
                                <div class="grow">
                                    <a href="{{ route('editItem', $item->id) }}" class="cell-title truncate">{{ $item->item }}</a>
                                    <span class="cell-sub truncate">{{ $item->brand ?: 'No brand set' }}</span>
                                </div>
                                <div class="text-right">
                                    <x-admin.stock-badge :item="$item" />
                                    <span class="cell-sub num">{{ $item->qty }} left</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Latest feedback --}}
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Latest feedback</h2>
                    <a href="{{ route('users') }}" class="card-link">All messages <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                @if ($latestFeedback->isEmpty())
                    <x-admin.empty icon="bi-chat-left" title="No messages yet" :compact="true">Messages sent from the contact page show up here.</x-admin.empty>
                @else
                    <ul class="list">
                        @foreach ($latestFeedback as $message)
                            <li class="list-row">
                                <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                                <div class="grow">
                                    <span class="cell-title truncate">{{ $message->name }}</span>
                                    <span class="cell-sub truncate">{{ Str::limit($message->comment, 70) }}</span>
                                </div>
                                <span class="cell-sub nowrap">{{ $message->created_at?->diffForHumans(null, true) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/chart.js') }}"></script>
@endpush
