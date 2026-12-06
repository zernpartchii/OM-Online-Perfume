@extends('layouts.admin')

@section('title', 'Products')

@php
    $c = config('shop.currency');
    $sort = $filters['sort'] ?? 'newest';
    $stockTabs = ['' => ['All', 'all'], 'in' => ['In stock', 'in'], 'low' => ['Low stock', 'low'], 'out' => ['Out of stock', 'out']];
    $chips = array_filter([
        ($filters['q'] ?? null) ? '“' . $filters['q'] . '”' : null => 'q',
        ($filters['gender'] ?? null) ? config('shop.genders.' . $filters['gender']) : null => 'gender',
        ($filters['brand'] ?? null) ? $filters['brand'] : null => 'brand',
        ($filters['flag'] ?? null) ? ['featured' => 'Featured', 'exclusive' => 'Exclusive', 'sale' => 'On sale'][$filters['flag']] : null => 'flag',
    ], fn ($v, $k) => $k !== '', ARRAY_FILTER_USE_BOTH);
@endphp

@section('content')
    <x-admin.page-header title="Products" description="Manage the fragrances in your catalogue — details, pricing, stock and storefront visibility."
        :breadcrumbs="['Catalogue' => route('product'), 'Products' => null]">
        <x-slot:actions>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add product</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="card">
        <nav class="tabs" aria-label="Filter by stock">
            @foreach ($stockTabs as $value => [$label, $countKey])
                @php $active = ($filters['stock'] ?? '') === $value; @endphp
                <a href="{{ request()->fullUrlWithQuery(['stock' => $value ?: null, 'page' => null]) }}" class="tab {{ $active ? 'active' : '' }}" @if ($active) aria-current="true" @endif>
                    {{ $label }} <span class="count">{{ $stockCounts[$countKey] }}</span>
                </a>
            @endforeach
        </nav>

        <form class="toolbar" method="GET" action="{{ route('product') }}" role="search">
            @foreach (['stock', 'per_page'] as $keep)
                @isset($filters[$keep])<input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">@endisset
            @endforeach
            <x-admin.search-field :value="$filters['q'] ?? ''" placeholder="Search name, brand, notes…" label="Search products" />
            <label class="sr-only" for="f-gender">Collection</label>
            <select id="f-gender" name="gender" class="select" data-autosubmit>
                <option value="">All collections</option>
                @foreach (config('shop.genders') as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['gender'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="f-brand">Brand</label>
            <select id="f-brand" name="brand" class="select" data-autosubmit>
                <option value="">All brands</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand }}" @selected(($filters['brand'] ?? '') === $brand)>{{ $brand }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="f-flag">Visibility</label>
            <select id="f-flag" name="flag" class="select" data-autosubmit>
                <option value="">Any visibility</option>
                <option value="featured" @selected(($filters['flag'] ?? '') === 'featured')>Featured</option>
                <option value="exclusive" @selected(($filters['flag'] ?? '') === 'exclusive')>Exclusive</option>
                <option value="sale" @selected(($filters['flag'] ?? '') === 'sale')>On sale</option>
            </select>
            <label class="sr-only" for="f-sort">Sort by</label>
            <select id="f-sort" name="sort" class="select" data-autosubmit>
                @foreach (['newest' => 'Newest first', 'oldest' => 'Oldest first', 'name' => 'Name A–Z', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'stock_asc' => 'Stock: low to high', 'stock_desc' => 'Stock: high to low'] as $value => $label)
                    <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

        <x-admin.active-filters :chips="$chips" />

        @if ($items->isEmpty())
            @if ($chips || isset($filters['stock']))
                <x-admin.empty icon="bi-search" title="No products match these filters">
                    Try a different search term or clear the filters.
                    <x-slot:action><a href="{{ route('product') }}" class="btn">Clear filters</a></x-slot:action>
                </x-admin.empty>
            @else
                <x-admin.empty icon="bi-box-seam" title="Your catalogue is empty">
                    Add your first fragrance to start selling.
                    <x-slot:action><a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add product</a></x-slot:action>
                </x-admin.empty>
            @endif
        @else
            <div class="table-wrap">
                <table class="table responsive">
                    <thead>
                        <tr>
                            <x-admin.th-sort label="Product" asc="name" desc="name" :current="$sort" default="asc" />
                            <th scope="col">Details</th>
                            <x-admin.th-sort label="Price" asc="price_asc" desc="price_desc" :current="$sort" class="text-right" />
                            <x-admin.th-sort label="Stock" asc="stock_asc" desc="stock_desc" :current="$sort" default="asc" />
                            <th scope="col">Visibility</th>
                            <th scope="col" class="actions"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td class="cell-primary">
                                    <div class="cell-main">
                                        <img src="{{ $item->image_url }}" alt="" class="cell-thumb" loading="lazy">
                                        <div style="min-width:0">
                                            <a href="{{ route('editItem', $item->id) }}" class="cell-title">{{ $item->item }}</a>
                                            <span class="cell-sub">{{ $item->brand ?: 'No brand set' }} · #{{ $item->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Details">
                                    <span class="small">{{ $item->spec_line ?: '—' }}</span>
                                </td>
                                <td data-label="Price" class="text-right num nowrap">
                                    <strong style="font-weight:500">{{ $c }}{{ number_format($item->price, 2) }}</strong>
                                    @if ($item->is_on_sale)
                                        <span class="cell-sub"><span class="strike">{{ $c }}{{ number_format($item->original_price, 2) }}</span> −{{ $item->discount_percent }}%</span>
                                    @endif
                                </td>
                                <td data-label="Stock">
                                    <div style="display:flex;align-items:center;gap:8px;justify-content:inherit">
                                        <span class="num" style="min-width:28px">{{ $item->qty }}</span>
                                        <x-admin.stock-badge :item="$item" />
                                    </div>
                                </td>
                                <td data-label="Visibility">
                                    @if ($item->is_featured || $item->is_exclusive)
                                        <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:inherit">
                                            @if ($item->is_featured)<span class="badge badge-gold plain">Featured</span>@endif
                                            @if ($item->is_exclusive)<span class="badge badge-ink plain">Exclusive</span>@endif
                                        </div>
                                    @else
                                        <span class="muted small">Standard</span>
                                    @endif
                                </td>
                                <td class="actions">
                                    <div class="actions-inner">
                                        <a href="{{ route('editItem', $item->id) }}" class="btn btn-sm"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</a>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm btn-icon btn-ghost" data-dropdown-toggle aria-haspopup="true" aria-expanded="false">
                                                <i class="bi bi-three-dots" aria-hidden="true"></i><span class="sr-only">More actions for {{ $item->item }}</span>
                                            </button>
                                            <div class="dropdown-menu" role="menu">
                                                <a class="dropdown-item" role="menuitem" href="{{ route('shop.product', $item->id) }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> View in store</a>
                                                <a class="dropdown-item" role="menuitem" href="{{ route('customer', ['q' => $item->item]) }}"><i class="bi bi-list-ul"></i> Order lines ({{ $item->customer_orders_count }})</a>
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('deleteItem', $item->id) }}" method="POST"
                                                    data-confirm="“{{ $item->item }}” will be removed from the store.{{ $item->customer_orders_count ? ' It appears in ' . $item->customer_orders_count . ' order ' . Str::plural('line', $item->customer_orders_count) . ', which will also be removed from order history — consider setting its stock to 0 instead.' : '' }} This can't be undone."
                                                    data-confirm-title="Delete this product?" data-confirm-variant="danger" data-confirm-button="Delete product">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item danger" role="menuitem"><i class="bi bi-trash3"></i> Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <x-admin.pagination :paginator="$items" noun="product" />
    </section>
@endsection
