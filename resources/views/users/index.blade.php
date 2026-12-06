<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>

    @include('users.topbar')
    @include('message')
    <!-- card1 -->
    <div class="container" id="product">
        <h3 class="text-center" style="padding-top: 30px;">AVAILABLE PRODUCTS</h3>
        <div class="row d-flex justify-content-center" style="margin-top: 50px;">
            @foreach ($items as $item)
            <div class="col-md-3 mb-3 py-3 py-md-0">
                <a href="{{ route('users/details', $item->id ) }}" class="text-black text-decoration-none">
                    <div class="card h-100"><img class="img-fluid" src="{{ asset($item->image) }}" alt="" class="card image-top" height="150px">
                        <div class="card-body text-center">
                            <h3 class="card-titel text-uppercase">{{ $item->item }}</h3>
                            <h5 class="card-titel text-center">SALE UP TO 75%</h5>
                            <h6>Price: ₱{{ $item->price }}</h6>
                            <div class="text-center">
                                <a href="{{ route('users/details', $item->id ) }}" class="mx-1 btn btn-primary">
                                    Order Now
                                </a>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    <!-- card1 -->

    @include('footer')

</body>

</html>