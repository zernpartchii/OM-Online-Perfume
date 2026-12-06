<style>
    .social-link i img {
        transition: 0.5s ease;
        cursor: pointer;
        margin-right: 10px;
    }

    .social-link i img:hover {
        background-color: rgba(238, 224, 208);
        border-radius: 50px;
        margin: 20px;
    }
</style>
<!-- navbar top -->
<div class="container-fluid sticky-top bg-body shadow-sm">
    <div class="navbar-top">
        <div class="social-link d-flex me-3">
            <a href="https://twitter.com" target="_blank">
                <i><img src="{{ url('./assets/image/social-icons/twitter.png') }}" alt="" width="30px"></i>
            </a>
            <a href="https://www.facebook.com" target="_blank">
                <i><img src="{{ url('./assets/image/social-icons/facebook.png') }}" alt="" width="30px"></i>
            </a>
            <a href="https://www.google.com" target="_blank">
                <i><img src="{{ url('./assets/image/social-icons/google-plus.png') }}" alt="" width="30px"></i>
            </a>
        </div>
        <div class="logo">
            <h4 class="fw-bold">OM Perfume Online</h4>
        </div>
        <div class="me-4">
            <div class="dropdown">
                <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi-person-fill">
                        @if(Session::has('adminName'))
                        {{ Session::get('adminName') }}
                        @endif
                    </i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form action="{{ route('logout') }}" onsubmit="return confirm('Are you sure you want to logout?')" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- main content -->
    <div class="main-content">
        <nav class="navbar navbar-expand-md" id="navbar-color">
            <div class="container">

                <h4 class="fw-bold om">OM Perfume Online</h4>
                <!-- Toggler/collapsibe Button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span><i class="navbar-toggler-icon" style="color: white;"></i></span>
                </button>

                <!-- Navbar links -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('product') }}">Product List</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('customer') }}">Customer Order</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders') }}">Orders Status</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('sales') }}">Sales Status</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('users') }}">User Feedback</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <!-- main content -->
</div>
<!-- navbar top -->