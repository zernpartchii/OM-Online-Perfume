@extends('layouts.admin')

@section('title', 'Sales reports')

@php
    $c = config('shop.currency');
    $tones = ['today' => ['bi-sun', ''], 'week' => ['bi-calendar-week', 'blue'], 'month' => ['bi-calendar3', 'violet'], 'year' => ['bi-calendar-check', 'green']];
    $chartCards = [
        'today' => ['Today by hour', 'Sales per hour today', 'bar', false],
        'week' => ['This week', 'Sales per day, Monday to Sunday', 'bar', false],
        'month' => ['This year by month', 'Sales per month in ' . now()->year, 'line', true],
        'year' => ['By year', 'Total sales for every year on record', 'bar', false],
    ];
    $configs = [];
    foreach ($chartCards as $key => [$t, $s, $type, $fill]) {
        $configs[$key] = [
            'type' => $type,
            'labels' => $charts[$key]['labels'],
            'datasets' => [[
                'label' => 'Sales',
                'data' => $charts[$key]['data'],
                'backgroundColor' => $type === 'line' ? 'rgba(162,131,79,.12)' : '#d9c7a6',
                'hoverBackgroundColor' => '#a2834f',
                'borderColor' => '#a2834f',
                'fill' => $fill,
                'pointRadius' => $type === 'line' ? 3 : 0,
                'pointBackgroundColor' => '#a2834f',
                'tension' => 0,
            ]],
        ];
    }
@endphp

@section('content')
    <x-admin.page-header title="Sales reports" description="Sales count every order that has moved past “pending” (processed, shipped, delivered or completed)."
        :breadcrumbs="['Sales' => route('orders'), 'Sales reports' => null]">
        <x-slot:actions>
            <a href="{{ route('orders', ['status' => 'pending']) }}" class="btn"><i class="bi bi-hourglass-split" aria-hidden="true"></i> Pending orders</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="grid grid-4 mb-section" aria-label="Sales by period">
        @foreach ($kpis as $key => $kpi)
            <x-admin.stat :label="$kpi['label']" :value="$c . number_format($kpi['total'], 2)" :icon="$tones[$key][0]" :tone="$tones[$key][1]">
                {{ number_format($kpi['count']) }} {{ Str::plural('order', $kpi['count']) }} · {{ $kpi['hint'] }}
            </x-admin.stat>
        @endforeach
    </section>

    <div class="grid grid-2 mb-section">
        @foreach ($chartCards as $key => [$title, $subtitle])
            @php $hasData = array_sum($charts[$key]['data']) > 0; @endphp
            <section class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">{{ $title }}</h2>
                        <p class="card-subtitle">{{ $subtitle }}</p>
                    </div>
                    <span class="small muted num">{{ $c }}{{ number_format(array_sum($charts[$key]['data']), 2) }}</span>
                </div>
                <div class="card-body">
                    @if ($hasData)
                        <div class="chart-box sm">
                            <canvas role="img" aria-label="{{ $title }}: {{ $subtitle }}" data-chart="{{ json_encode($configs[$key]) }}"></canvas>
                        </div>
                    @else
                        <x-admin.empty icon="bi-bar-chart" title="No sales in this period" :compact="true">Orders appear here once they're processed.</x-admin.empty>
                    @endif
                </div>
            </section>
        @endforeach
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Best-selling products</h2>
                <p class="card-subtitle">By units sold, all time (excluding pending orders)</p>
            </div>
            <a href="{{ route('customer') }}" class="card-link">All order items <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        @if ($topProducts->isEmpty())
            <x-admin.empty icon="bi-trophy" title="No sales yet">Your best sellers will be ranked here.</x-admin.empty>
        @else
            @php $maxUnits = max(1, (int) $topProducts->max('units')); @endphp
            <div class="table-wrap">
                <table class="table responsive">
                    <thead>
                        <tr><th scope="col" style="width:48px">#</th><th scope="col">Product</th><th scope="col">Units sold</th><th scope="col" class="text-right">Revenue</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($topProducts as $row)
                            <tr>
                                <td data-label="Rank" class="num muted">{{ $loop->iteration }}</td>
                                <td class="cell-primary">
                                    <div class="cell-main">
                                        @if ($row->item)<img src="{{ $row->item->image_url }}" alt="" class="cell-thumb" loading="lazy">@endif
                                        <div style="min-width:0">
                                            @if ($row->item)
                                                <a href="{{ route('editItem', $row->item->id) }}" class="cell-title">{{ $row->item->item }}</a>
                                                <span class="cell-sub">{{ $row->item->brand }}</span>
                                            @else
                                                <span class="cell-title">Product #{{ $row->item_id }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Units sold">
                                    <div style="display:flex;align-items:center;gap:10px;min-width:160px;justify-content:inherit">
                                        <span class="bar-track" style="flex:1;max-width:220px" aria-hidden="true"><span class="bar-fill" style="width:{{ round($row->units / $maxUnits * 100) }}%;background:var(--gold)"></span></span>
                                        <span class="num">{{ (int) $row->units }}</span>
                                    </div>
                                </td>
                                <td data-label="Revenue" class="text-right num nowrap">{{ $c }}{{ number_format($row->revenue, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/chart.js') }}"></script>
@endpush
