@php
    $admin = auth()->user();
    $initials = collect(preg_split('/\s+/', trim($admin->name ?? 'A')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $alertTotal = $adminAlerts['pendingOrders'] + $adminAlerts['lowStock'] + $adminAlerts['outOfStock'] + $adminAlerts['newMessages'];
    $nav = [
        ['key' => 'overview', 'label' => 'Overview', 'links' => [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'bi-grid-1x2', 'active' => ['dashboard']],
        ]],
        ['key' => 'catalog', 'label' => 'Catalogue', 'links' => [
            ['route' => 'product', 'label' => 'Products', 'icon' => 'bi-box-seam', 'active' => ['product', 'editItem'],
                'badge' => $adminAlerts['outOfStock'] ?: null, 'badgeTitle' => 'out of stock', 'muted' => true],
            ['route' => 'admin.products.create', 'label' => 'Add product', 'icon' => 'bi-plus-square', 'active' => ['admin.products.create']],
        ]],
        ['key' => 'sales', 'label' => 'Sales', 'links' => [
            ['route' => 'orders', 'label' => 'Orders', 'icon' => 'bi-receipt', 'active' => ['orders', 'admin.orders.show'],
                'badge' => $adminAlerts['pendingOrders'] ?: null, 'badgeTitle' => 'pending'],
            ['route' => 'customer', 'label' => 'Order items', 'icon' => 'bi-list-ul', 'active' => ['customer']],
            ['route' => 'sales', 'label' => 'Sales reports', 'icon' => 'bi-graph-up', 'active' => ['sales']],
        ]],
        ['key' => 'customers', 'label' => 'Customers', 'links' => [
            ['route' => 'users', 'label' => 'Feedback', 'icon' => 'bi-chat-left-text', 'active' => ['users'],
                'badge' => $adminAlerts['newMessages'] ?: null, 'badgeTitle' => 'new this week', 'muted' => true],
        ]],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{!! trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')) . ' &middot; ' : '' !!}Admin &middot; {{ config('shop.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script>try { if (localStorage.getItem('om-admin-sidebar') === 'collapsed') document.documentElement.classList.add('sidebar-collapsed'); } catch (e) {}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Jost:wght@400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/icon/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ filemtime(public_path('assets/css/admin.css')) }}">
    @stack('head')
</head>

<body data-currency="{{ config('shop.currency') }}">
    <a href="#content" class="sr-only skip-link">Skip to content</a>

    <div class="app">
        {{-- Sidebar --}}
        <aside class="sidebar" id="admin-sidebar" aria-label="Admin navigation">
            <a href="{{ route('dashboard') }}" class="sidebar-brand" title="{{ config('shop.name') }} admin">
                <span class="brand-mark" aria-hidden="true">OM</span>
                <span class="brand-text"><strong>{{ config('shop.name') }}</strong><span>Admin</span></span>
            </a>

            <nav class="sidebar-nav">
                @foreach ($nav as $group)
                    <div class="nav-group">
                        <button type="button" class="nav-group-toggle" data-nav-group="{{ $group['key'] }}" aria-expanded="true" aria-controls="nav-{{ $group['key'] }}">
                            <span>{{ $group['label'] }}</span><i class="bi bi-chevron-down" aria-hidden="true"></i>
                        </button>
                        <ul class="nav-list" id="nav-{{ $group['key'] }}">
                            @foreach ($group['links'] as $link)
                                @php $active = request()->routeIs(...$link['active']); @endphp
                                <li>
                                    <a href="{{ route($link['route']) }}" class="nav-link {{ $active ? 'active' : '' }}" @if ($active) aria-current="page" @endif title="{{ $link['label'] }}">
                                        <i class="bi {{ $link['icon'] }}" aria-hidden="true"></i>
                                        <span class="nav-label">{{ $link['label'] }}</span>
                                        @if (!empty($link['badge']))
                                            <span class="nav-badge {{ !empty($link['muted']) ? 'muted-badge' : '' }}" title="{{ $link['badge'] }} {{ $link['badgeTitle'] }}">
                                                {{ $link['badge'] > 99 ? '99+' : $link['badge'] }}<span class="sr-only"> {{ $link['badgeTitle'] }}</span>
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('index') }}" class="nav-link" target="_blank" rel="noopener" title="View storefront">
                    <i class="bi bi-shop" aria-hidden="true"></i><span class="nav-label">View storefront</span>
                    <i class="bi bi-box-arrow-up-right nav-label" style="font-size:12px;text-align:right" aria-hidden="true"></i>
                </a>
            </div>
        </aside>
        <div class="sidebar-overlay" aria-hidden="true"></div>

        <div class="main">
            {{-- Top bar --}}
            <header class="topbar">
                <button type="button" class="icon-btn menu-toggle-desktop" data-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="true" title="Collapse sidebar">
                    <i class="bi bi-layout-sidebar" aria-hidden="true"></i><span class="sr-only">Toggle sidebar</span>
                </button>
                <button type="button" class="icon-btn menu-toggle-mobile" data-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="false">
                    <i class="bi bi-list" aria-hidden="true"></i><span class="sr-only">Open menu</span>
                </button>

                <form class="topbar-search" action="{{ route('admin.search') }}" method="GET" role="search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <label for="admin-search" class="sr-only">Search orders, products and messages</label>
                    <input id="admin-search" type="search" name="q" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" placeholder="Search orders, products, messages…" autocomplete="off" maxlength="100">
                </form>

                <div class="topbar-actions">
                    <a href="{{ route('admin.search') }}" class="icon-btn mobile-search" title="Search"><i class="bi bi-search" aria-hidden="true"></i><span class="sr-only">Search</span></a>

                    {{-- Notifications --}}
                    <div class="dropdown">
                        <button type="button" class="icon-btn" data-dropdown-toggle aria-haspopup="true" aria-expanded="false" title="Notifications">
                            <i class="bi bi-bell" aria-hidden="true"></i>
                            @if ($alertTotal > 0)<span class="dot" aria-hidden="true"></span>@endif
                            <span class="sr-only">Notifications{{ $alertTotal ? " ({$alertTotal})" : '' }}</span>
                        </button>
                        <div class="dropdown-menu wide" role="menu">
                            <div class="dropdown-head"><strong>Notifications</strong><span class="small muted">Live from your store</span></div>
                            @if ($alertTotal === 0)
                                <div class="empty compact"><div class="empty-icon"><i class="bi bi-check2"></i></div><p>You're all caught up.</p></div>
                            @else
                                <ul class="notice-list">
                                    @if ($adminAlerts['pendingOrders'])
                                        <li><a class="notice" role="menuitem" href="{{ route('orders', ['status' => 'pending']) }}">
                                            <span class="stat-icon amber"><i class="bi bi-hourglass-split"></i></span>
                                            <span><strong>{{ $adminAlerts['pendingOrders'] }} pending {{ Str::plural('order', $adminAlerts['pendingOrders']) }}</strong><span>Waiting to be processed</span></span>
                                        </a></li>
                                    @endif
                                    @if ($adminAlerts['outOfStock'])
                                        <li><a class="notice" role="menuitem" href="{{ route('product', ['stock' => 'out']) }}">
                                            <span class="stat-icon red"><i class="bi bi-x-octagon"></i></span>
                                            <span><strong>{{ $adminAlerts['outOfStock'] }} out of stock</strong><span>Customers can't buy these</span></span>
                                        </a></li>
                                    @endif
                                    @if ($adminAlerts['lowStock'])
                                        <li><a class="notice" role="menuitem" href="{{ route('product', ['stock' => 'low']) }}">
                                            <span class="stat-icon amber"><i class="bi bi-exclamation-triangle"></i></span>
                                            <span><strong>{{ $adminAlerts['lowStock'] }} low on stock</strong><span>{{ \App\Models\Item::LOW_STOCK }} or fewer left</span></span>
                                        </a></li>
                                    @endif
                                    @if ($adminAlerts['newMessages'])
                                        <li><a class="notice" role="menuitem" href="{{ route('users') }}">
                                            <span class="stat-icon blue"><i class="bi bi-chat-left-text"></i></span>
                                            <span><strong>{{ $adminAlerts['newMessages'] }} new {{ Str::plural('message', $adminAlerts['newMessages']) }}</strong><span>Received in the last 7 days</span></span>
                                        </a></li>
                                    @endif
                                </ul>
                            @endif
                        </div>
                    </div>

                    {{-- Profile --}}
                    <div class="dropdown">
                        <button type="button" class="profile-btn" data-dropdown-toggle aria-haspopup="true" aria-expanded="false">
                            <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                            <span class="profile-meta"><strong>{{ $admin->name }}</strong><span>Administrator</span></span>
                            <i class="bi bi-chevron-down small muted" aria-hidden="true"></i>
                            <span class="sr-only">Account menu</span>
                        </button>
                        <div class="dropdown-menu" role="menu">
                            <div style="padding:8px 10px 10px">
                                <strong style="font-weight:500;display:block">{{ $admin->name }}</strong>
                                <span class="small muted" style="word-break:break-all">{{ $admin->email }}</span>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" role="menuitem" href="{{ route('admin.settings') }}"><i class="bi bi-gear"></i> Account settings</a>
                            <a class="dropdown-item" role="menuitem" href="{{ route('index') }}" target="_blank" rel="noopener"><i class="bi bi-shop"></i> View storefront</a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" data-confirm="You'll need to sign in again to manage the store." data-confirm-title="Sign out?" data-confirm-button="Sign out">
                                @csrf
                                <button type="submit" class="dropdown-item danger" role="menuitem"><i class="bi bi-box-arrow-right"></i> Sign out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main id="content" class="content" tabindex="-1">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Shared confirmation dialog (used by any form with data-confirm) --}}
    <div class="modal" id="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-text" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-body" style="padding-top:20px">
                <div class="modal-head-row">
                    <span class="confirm-icon"><i class="bi bi-question-lg" aria-hidden="true"></i></span>
                    <div>
                        <h2 class="modal-title" id="confirm-title" data-confirm-title>Are you sure?</h2>
                        <p class="modal-desc" id="confirm-text" data-confirm-text></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-modal-close data-autofocus>Cancel</button>
                <button type="button" class="btn btn-primary" data-confirm-ok>Confirm</button>
            </div>
        </div>
    </div>

    @stack('modals')

    {{-- Toast notifications from the session --}}
    <div class="toasts" aria-live="polite" aria-atomic="false">
        @foreach (['success' => ['bi-check-circle-fill', 'Done', ''], 'fail' => ['bi-exclamation-octagon-fill', 'Something went wrong', 'error'], 'error' => ['bi-exclamation-octagon-fill', 'Something went wrong', 'error'], 'info' => ['bi-info-circle-fill', 'Heads up', 'info'], 'status' => ['bi-info-circle-fill', 'Heads up', 'info']] as $key => [$icon, $heading, $tone])
            @if (session()->has($key) && is_string(session($key)))
                <div class="toast {{ $tone }}" role="{{ $tone === 'error' ? 'alert' : 'status' }}">
                    <i class="bi {{ $icon }}" aria-hidden="true"></i>
                    <div><strong>{{ $heading }}</strong><p>{{ session($key) }}</p></div>
                    <button type="button" class="icon-btn" data-toast-close><i class="bi bi-x-lg" aria-hidden="true"></i><span class="sr-only">Dismiss</span></button>
                </div>
            @endif
        @endforeach
        @if ($errors->any())
            <div class="toast error" role="alert">
                <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                <div><strong>Please check the form</strong><p>{{ $errors->count() === 1 ? $errors->first() : $errors->count() . ' fields need your attention.' }}</p></div>
                <button type="button" class="icon-btn" data-toast-close><i class="bi bi-x-lg" aria-hidden="true"></i><span class="sr-only">Dismiss</span></button>
            </div>
        @endif
    </div>

    @stack('scripts')
    <script src="{{ asset('assets/js/admin.js') }}?v={{ filemtime(public_path('assets/js/admin.js')) }}"></script>
</body>

</html>
