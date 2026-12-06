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
        <div class="icons d-flex">
            <form class="d-flex" role="search" action="{{ route('searchproduct') }}" method="GET">
                @csrf
                <input class="form-control me-2" type="search" name="query" placeholder="Search" aria-label="Search">
                <button class="btn btn-primary" type="submit">Search</button>
            </form>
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
                            <a class="nav-link" href="{{ route('index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about') }}">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Log In</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <!-- main content -->
</div>
<!-- navbar top -->