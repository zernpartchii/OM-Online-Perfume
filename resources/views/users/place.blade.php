<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    <style>
        body {
            background-color: #EAEAEA;
        }
    </style>
    <div class="container">
        <h1 class="text-center" style="padding-top: 30px;">CHECKOUT</h1>
        <form action="{{ route('place_order') }}" method="POST">
            @csrf
            <div class="container mt-4">
                <div class="d-flex justify-content-center mb-3">
                    <div style="width: 450px;">
                        <div class="d-flex align-items-center mb-3">
                            <h2>Total Payment :</h2>
                            @php
                            $totalPayment = $orderItems->sum('total_price');
                            $totalQty = $orderItems->sum('quantity');
                            @endphp
                            <div class="form-control text-center fs-4 ms-2" style="width: 220px;">₱{{ $totalPayment }}</div>
                            <input type="hidden" name="total_payment" value="{{ $totalPayment }}">
                            <input type="hidden" name="total_item" value="{{ $totalQty }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment method</label>
                            <select class="form-select" name="payment_method">
                                <option value="COD">Cash on Delivery</option>
                            </select>
                        </div>
                        <div class="btn-group w-100">
                            @if(Session::has('user_id'))
                            <a href="{{ route('delete_order', Session::get('user_id')) }}" class="fw-semibold btn btn-danger">
                                Cancel Order
                            </a>
                            @endif
                            <button type="submit" class="fw-semibold btn btn-warning">Place Order</button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h5>Contact Info</h5>
                        <div class="form-group mb-2">
                            <input type="text" class="form-control" name="name" required placeholder="Name" value="{{ old('name', $userName) }}">
                        </div>
                        <div class="form-group mb-2">
                            <input type="email" class="form-control" name="email" required placeholder="Email" value="{{ old('email', $userEmail) }}">
                        </div>
                        <div class="form-group mb-2">
                            <input type="number" class="form-control" name="phone" oninput="handleInput(event)" maxlength="11" required placeholder="Phone" value="{{ old('phone', $userPhone) }}">
                        </div>
                        <script>
                            function handleInput(event) {
                                const input = event.target;
                                const currentValue = parseInt(input.value);

                                const inputValue = input.value;

                                if (inputValue.length >= 11) {
                                    input.value = inputValue.slice(0, 11); // Truncate the input value to 11 characters
                                    input.blur(); // Remove focus from the input field
                                }

                                if (currentValue < 0 || isNaN(currentValue)) {
                                    input.value = 0;
                                }
                            }
                        </script>
                    </div>
                    <div class="col-md-6">
                        <h5>Delivery Address</h5>
                        <div class="form-group">
                            <textarea class="form-control" name="address" rows="5" required placeholder="Enter your Address here...">{{ old('address', $userAddress) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="row d-flex justify-content-center mt-4">
                    <h2 class="text-center">Order Items</h2>
                </div>
                <div class="row d-flex justify-content-center">
                    @foreach($orderItems as $orderItem)
                    <div class="col-md-3 d-flex align-items-center rounded bg-body m-3">
                        <div>
                            <img class="img-fluid" src="{{ asset($orderItem->item->image) }}" alt="" width="150px">
                        </div>
                        <div class="ms-3 text-center">
                            <h5 class="text-uppercase">{{ $orderItem->item->item }}</h5>
                            <div class="d-flex justify-content-around">
                                <p>₱{{ $orderItem->total_price }}</p>
                                <p>x{{ $orderItem->quantity }}</p>
                            </div>
                            <p>Order Item: {{ $orderItem->quantity }}</p>
                            @if(Session::has('user_id'))
                            <input type="hidden" name="user_id" value="{{ Session::get('user_id') }}">
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </form>
    </div>

    @include('footer')

</body>

</html>