<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    @include('topbar')
    @include('message')
    <!-- card1 -->
    <div class="container" id="product">
        <h3 class="text-center" style="padding-top: 30px;">AVAILABLE PRODUCTS</h3>
        <div class="row d-flex justify-content-evenly" style="margin-top: 50px;">
            @foreach ($items as $item)
            <div class="col-md-4 py-3 py-md-0">
                <div class="card h-100"><img class="img-fluid" src="{{ asset($item->image) }}" alt="" class="card image-top" height="150px">
                    <div class="card-body text-center">
                        <h3 class="card-titel text-uppercase">{{ $item->item }}</h3>
                        <h5 class="card-titel text-center">SALE UP TO 75%</h5>
                        <p class="text-center">
                            {{ $item->description }}
                        </p>
                        <div class="text-center"><a href="{{ route('login') }}" class="btn btn-primary">Order Now</a></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <!-- card1 -->
    @include('footer')
</body>

</html>