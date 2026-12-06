@extends('layouts.shop')

@php
    $currency = config('shop.currency');
    $genderLabels = config('shop.genders');
    $concLabels = config('shop.concentrations');
    $sel = fn ($key) => (array) ($filters[$key] ?? []);

    $title = 'All fragrances';
    if (count($sel('gender')) === 1) {
        $title = ['women' => "Women's fragrances", 'men' => "Men's fragrances", 'unisex' => 'Unisex fragrances'][$sel('gender')[0]] ?? $title;
    }
    $collectionTitles = ['featured' => 'Featured fragrances', 'exclusive' => 'Exclusive & luxury', 'offers' => 'Special offers', 'new' => 'New arrivals'];
    if (!empty($filters['collection'])) {
        $title = $collectionTitles[$filters['collection']];
    }
    if (!empty($filters['q'])) {
        $title = 'Results for “' . $filters['q'] . '”';
    }

    // Removable chips for active filters.
    $chips = [];
    $without = function ($key, $value = null) {
        $query = request()->except('page');
        if ($value === null) {
            unset($query[$key]);
        } else {
            $query[$key] = array_values(array_diff((array) ($query[$key] ?? []), [$value]));
            if (!$query[$key]) unset($query[$key]);
        }
        return route('shop.catalog', $query);
    };
    foreach ($sel('brand') as $v) $chips[] = [$v, $without('brand', $v)];
    foreach ($sel('gender') as $v) $chips[] = [$genderLabels[$v] ?? $v, $without('gender', $v)];
    foreach ($sel('family') as $v) $chips[] = [$v, $without('family', $v)];
    foreach ($sel('concentration') as $v) $chips[] = [$concLabels[$v] ?? $v, $without('concentration', $v)];
    foreach ($sel('size') as $v) $chips[] = [$v . ' ml', $without('size', $v)];
    if (!empty($filters['rating'])) $chips[] = [$filters['rating'] . '★ & up', $without('rating')];
    if (isset($filters['min_price'])) $chips[] = ['From ' . $currency . number_format($filters['min_price']), $without('min_price')];
    if (isset($filters['max_price'])) $chips[] = ['Up to ' . $currency . number_format($filters['max_price']), $without('max_price')];
    if (!empty($filters['availability'])) $chips[] = ['In stock', $without('availability')];
    if (!empty($filters['collection'])) $chips[] = [$collectionTitles[$filters['collection']], $without('collection')];
    if (!empty($filters['q'])) $chips[] = ['“' . $filters['q'] . '”', $without('q')];
@endphp

@section('title', $title)

@section('content')
    <section class="page-head">
        <div class="container">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a><span aria-hidden="true">/</span><span>Shop</span>
            </nav>
            <h1>{{ $title }}</h1>
            <p>Filter by house, family, concentration and size — every detail shown is supplied by the fragrance house or our team.</p>
        </div>
    </section>

    <div class="container">
        <form id="filter-form" action="{{ route('shop.catalog') }}" method="GET">
            @if (!empty($filters['q']))
                <input type="hidden" name="q" value="{{ $filters['q'] }}">
            @endif
            @if (!empty($filters['collection']))
                <input type="hidden" name="collection" value="{{ $filters['collection'] }}">
            @endif

            <div class="catalog">
                {{-- Filters --}}
                <aside class="filters" id="filters" aria-label="Filters">
                    <div class="filters-head">
                        <h2>Refine</h2>
                        <div style="display:flex;gap:4px;align-items:center">
                            @if ($activeCount)
                                <a href="{{ route('shop.catalog', array_filter(['q' => $filters['q'] ?? null])) }}" class="small" style="border-bottom:1px solid currentColor">Clear all</a>
                            @endif
                            <button type="button" class="icon-btn filter-toggle" data-filters-close aria-label="Close filters"><i class="bi bi-x-lg"></i></button>
                        </div>
                    </div>

                    @if ($facets['genders']->isNotEmpty())
                        <details class="filter-group" open>
                            <summary>Collection <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                            <div class="filter-options">
                                @foreach ($genderLabels as $key => $label)
                                    @if ($facets['genders']->contains($key))
                                        <label class="check"><input type="checkbox" name="gender[]" value="{{ $key }}" @checked(in_array($key, $sel('gender')))><span class="box"></span>{{ $label }}</label>
                                    @endif
                                @endforeach
                            </div>
                        </details>
                    @endif

                    @if ($facets['brands']->isNotEmpty())
                        <details class="filter-group" open>
                            <summary>Brand <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                            <div class="filter-options">
                                @foreach ($facets['brands'] as $brand)
                                    <label class="check"><input type="checkbox" name="brand[]" value="{{ $brand }}" @checked(in_array($brand, $sel('brand')))><span class="box"></span>{{ $brand }}</label>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    <details class="filter-group" open>
                        <summary>Price <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <div class="price-inputs">
                            <label class="sr-only" for="min-price">Minimum price</label>
                            <input id="min-price" class="input" type="number" name="min_price" min="0" step="1" value="{{ $filters['min_price'] ?? '' }}" placeholder="{{ $currency }}{{ number_format(floor($facets['price_min'])) }}">
                            <span class="muted">–</span>
                            <label class="sr-only" for="max-price">Maximum price</label>
                            <input id="max-price" class="input" type="number" name="max_price" min="0" step="1" value="{{ $filters['max_price'] ?? '' }}" placeholder="{{ $currency }}{{ number_format(ceil($facets['price_max'])) }}">
                        </div>
                        <button type="button" class="btn btn-outline btn-sm btn-block" style="margin-top:12px" data-filter-apply>Apply price</button>
                    </details>

                    @if ($facets['families']->isNotEmpty())
                        <details class="filter-group" open>
                            <summary>Fragrance family <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                            <div class="filter-options">
                                @foreach ($facets['families'] as $family)
                                    <label class="check"><input type="checkbox" name="family[]" value="{{ $family }}" @checked(in_array($family, $sel('family')))><span class="box"></span>{{ $family }}</label>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    @if ($facets['concentrations']->isNotEmpty())
                        <details class="filter-group" open>
                            <summary>Concentration <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                            <div class="filter-options">
                                @foreach ($facets['concentrations'] as $conc)
                                    <label class="check"><input type="checkbox" name="concentration[]" value="{{ $conc }}" @checked(in_array($conc, $sel('concentration')))><span class="box"></span>{{ $concLabels[$conc] ?? $conc }}</label>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    @if ($facets['sizes']->isNotEmpty())
                        <details class="filter-group" open>
                            <summary>Bottle size <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                            <div class="filter-options" style="grid-template-columns:1fr 1fr">
                                @foreach ($facets['sizes'] as $size)
                                    <label class="check"><input type="checkbox" name="size[]" value="{{ $size }}" @checked(in_array((string) $size, array_map('strval', $sel('size'))))><span class="box"></span>{{ $size }} ml</label>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    <details class="filter-group" {{ !empty($filters['rating']) ? 'open' : '' }}>
                        <summary>Customer rating <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <div class="filter-options">
                            @foreach ([4, 3, 2] as $stars)
                                <label class="check">
                                    <input type="radio" name="rating" value="{{ $stars }}" @checked((int) ($filters['rating'] ?? 0) === $stars)>
                                    <span class="box" style="border-radius:50%"></span>
                                    @include('partials.shop.stars', ['rating' => $stars]) <span class="small">&amp; up</span>
                                </label>
                            @endforeach
                        </div>
                    </details>

                    <details class="filter-group" {{ !empty($filters['availability']) ? 'open' : '' }}>
                        <summary>Availability <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <div class="filter-options">
                            <label class="check"><input type="checkbox" name="availability" value="in_stock" @checked(!empty($filters['availability']))><span class="box"></span>In stock only</label>
                        </div>
                    </details>

                    <div class="filters-actions">
                        <a href="{{ route('shop.catalog') }}" class="btn btn-outline" style="flex:1">Clear</a>
                        <button type="button" class="btn" style="flex:2" data-filter-apply>Show results</button>
                    </div>
                </aside>

                {{-- Results --}}
                <section aria-label="Products">
                    <div class="catalog-bar">
                        <div style="display:flex;gap:14px;align-items:center">
                            <button type="button" class="btn btn-outline btn-sm filter-toggle" data-filters-open>
                                <i class="bi bi-sliders" aria-hidden="true"></i> Filters @if ($activeCount)({{ $activeCount }})@endif
                            </button>
                            <span class="count">{{ $items->total() }} {{ Str::plural('fragrance', $items->total()) }}</span>
                        </div>
                        <div class="sort">
                            <label for="sort-select" class="label">Sort by</label>
                            <select id="sort-select" name="sort" class="select">
                                @foreach (['featured' => 'Featured', 'newest' => 'Newest arrivals', 'popular' => 'Most popular', 'rating' => 'Highest rated', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low'] as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'featured') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if ($chips)
                        <div class="active-filters">
                            @foreach ($chips as [$label, $url])
                                <a href="{{ $url }}" class="chip" aria-label="Remove filter {{ $label }}">{{ $label }} <i class="bi bi-x" aria-hidden="true"></i></a>
                            @endforeach
                        </div>
                    @endif

                    <div class="catalog-results">
                        @if ($items->isNotEmpty())
                            <div class="product-grid cols-3">
                                @foreach ($items as $item)
                                    @include('partials.shop.product-card', ['item' => $item])
                                @endforeach
                            </div>
                            {{ $items->links('partials.shop.pagination') }}
                        @else
                            <div class="empty">
                                <i class="bi bi-search" aria-hidden="true"></i>
                                <h3>No fragrances match</h3>
                                <p>Try removing a filter or searching for a different name, brand or note.</p>
                                <a href="{{ route('shop.catalog') }}" class="btn btn-outline">Clear all filters</a>
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        </form>
    </div>
@endsection
