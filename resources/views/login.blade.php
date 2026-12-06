<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    @include('topbar')
    @include('message')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card p-3 mt-5">
                    <form method="POST" action="{{ route('loginUser') }}">
                        @csrf
                        <h3 class="text-center py-4">Welcome back!</h3>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" class="form-control" value="{{ old('email') }}" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
                            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" name="password" value="{{ old('password') }}" class="form-control" id="exampleInputPassword1">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Log In</button>
                        <div class="mt-3 text-center">
                            <a href="{{ route('register') }}" class="text-decoration-none">
                                Don't have an account? <span class="fw-bold">Register!</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
    @include('footer')
</body>

</html>