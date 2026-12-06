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
        <h3 class="text-center" style="padding-top: 30px;">WISHLIST</h3>
        <div class="row d-flex justify-content-center" style="margin-top: 50px;">
            @foreach($wishlists as $wishlist)
            <div class="col-md-2 py-3 py-md-0 mb-3">
                <div class="card h-100">
                    <div class="text-center">
                        <img class="img-fluid" src="{{ asset($wishlist->item->image) }}" alt="" width="100px">
                    </div>
                    <div class="card-body">
                        <h3 class="text-uppercase text-center">{{ $wishlist->item->item }}</h3>
                        <h6 class="card-titel text-center">SALE UP TO 75%</h6>
                        <div class="text-center d-flex justify-content-evenly">
                            <form action="{{ route('addToCart') }}" method="POST">
                                @csrf
                                <input type="hidden" name="item_id" value="{{ $wishlist->item->id }}">
                                <input type="hidden" name="qty" class="input_val" value="1">
                                @auth
                                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                @endauth
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi-cart-fill"></i>
                                </button>
                            </form>
                            <a href="{{ route('users/details', $wishlist->item->id ) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-info-square"></i>
                            </a>
                            <form action="{{ route('wishlists.destroy', $wishlist->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        </div>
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