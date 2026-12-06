<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>

    @include('users.topbar')
    <!-- contact us -->
    @include('message')
    <div class="container mt-5" id="contactUs">
        <h1>Contact Us</h1>
        <form action="{{ route('sendMessage') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-2">
                        <input type="text" class="form-control" name="name" required placeholder="Name">
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" class="form-control" name="email" required placeholder="Email">
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" class="form-control" name="phone" required placeholder="Phone">
                    </div>
                    <div><button type="submit" class="btn btn-primary">Send Message</button></div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="file" name="image" class="form-control mb-2" placeholder="Image" required>
                        <textarea class="form-control" required name="comment" rows="5"></textarea>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- contact us -->

    @include('footer')

</body>

</html>