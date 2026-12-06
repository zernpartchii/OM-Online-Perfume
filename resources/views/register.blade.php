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
                    <form action="{{ route('registerUser') }}" method="POST">
                        @csrf
                        <h3 class="text-center">Sign Up</h3>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" value="{{ old('name') }}" name="name">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="email" value="{{ old('email') }}" name="email" aria-describedby="emailHelp">
                            <div id="email" class="form-text">We'll never share your email with anyone else.</div>
                        </div>
                        <div class="mb-3">
                            <label for="password" value="{{ old('password') }}" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Create</button>
                        <div class="mt-3 text-center">
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                Already have an account? <span class="fw-bold">Log In!</span>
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