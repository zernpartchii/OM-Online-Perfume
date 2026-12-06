<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    @include('users.topbar')
    @include('message')
    <div class="container-fluid">
        <div class="row pt-4">
            <div class="col-md-2"></div>
            @foreach ($items as $item)
            <div class="col-md-3">
                <a href="{{ route('users/index') }}" class="btn btn-warning mb-3">
                    Continue Shopping <i class="bi bi-tags"></i>
                </a>
                <div class="card">
                    <img class="img-fluid" src="{{ asset($item->image) }}" alt="" class="card image-top" height="150px">
                </div>
            </div>
            <div class="col-md-5">
                <h2 class="text-uppercase">{{ $item->item }}</h2>
                <hr>
                <div class="d-flex">
                    <p>Original Price: ₱<strike>{{ $item->price+75 }}</strike> </p>
                    <p class="h6 ms-3">Selling Price: ₱{{ $item->price }}</p>
                </div>
                <div class="d-flex">
                    <i class="bi-star-fill text-warning mx-1"></i>
                    <i class="bi-star-fill text-warning mx-1"></i>
                    <i class="bi-star-fill text-warning mx-1"></i>
                    <i class="bi-star-fill text-warning mx-1"></i>
                    <i class="bi-star-fill text-black mx-1"></i>
                    <p>5 Ratings</p>
                </div>
                <h6>Description</h6>
                <div>
                    {{ $item->description }}
                </div>
                <hr>
                <h5>
                    @if ($item->qty > 0)
                    <span class="badge bg-danger pe-3">Stock: {{ $item->qty }}</span>
                    @else
                    <span class="badge bg-danger pe-3">Out of Stock : 0</span>
                    @endif
                </h5>
                <label for="" class="fw-semibold">Quantity</label>
                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center w-25">
                        <div class="entry value-minus"><i class="fs-2 bi-dash-square-fill"></i></div>
                        <div class="entry value text-center form-control px-4" data-stock="{{ $item->qty }}"><span>1</span></div>
                        <div class="entry value-plus active"><i class="fs-2 bi-plus-square-fill"></i></div>
                    </div>

                    <form action="{{ route('addToCart') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        <input type="hidden" name="qty" class="input_val" value="1">
                        @auth
                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        @endauth
                        <button type="submit" class="btn btn-primary mx-2" {{ $item->qty <= 0 ? 'disabled' : '' }}>
                            {{ $item->qty <= 0 ? 'Add to Cart' : 'Add to Cart' }} <i class="bi-cart-fill"></i>
                        </button>
                    </form>
                    <form action="{{ route('wishlist') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        @auth
                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        @endauth
                        <button type="submit" class="btn btn-success" {{ $item->qty <= 0 ? 'disabled' : '' }}>
                            {{ $item->qty <= 0 ? 'Add to Wishlist' : 'Add to Wishlist' }} <i class="bi-heart-fill"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
            <div class="col-md-2"></div>
        </div>
    </div>

    <script>
        $(document).on('click', '.value-plus', function() {
            var divUpd = $(this).parent().find('.value');
            var stock = parseInt(divUpd.attr('data-stock'), 10);
            var currentValue = parseInt(divUpd.text(), 10);

            if (currentValue >= stock) {
                alert('Stock available is ' + stock + ' only.');
                return;
            }

            var newVal = currentValue + 1;
            divUpd.text(newVal);
            $('.input_val').val(newVal);
        });

        $(document).on('click', '.value-minus', function() {
            var divUpd = $(this).parent().find('.value');
            var newVal = parseInt(divUpd.text(), 10) - 1;

            if (newVal < 1) {
                return;
            }

            divUpd.text(newVal);
            $('.input_val').val(newVal);
        });


        function handleInput(event) {
            const input = event.target;
            const currentValue = parseInt(input.value);
            if (currentValue < 1 || isNaN(currentValue)) {
                input.value = 1;
            }
        }
    </script>


    @include('footer')
</body>

</html>