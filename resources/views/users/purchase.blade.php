<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    <style>
        body {
            background-color: #F6F6FF;
        }

        .bi {
            font-size: 150px;
        }
    </style>
    @include('users.topbar')
    @include('message')
    <!-- card1 -->
    <div class="container bg-body shadow pb-5 mt-5 rounded-4">
        <h1 class="text-center" style="padding-top: 30px;">My Purchases</h1>
        <div class=" mt-3">
            <ul class="nav nav-pills mb-3 d-flex justify-content-center" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                        Pending @if($order_pending_items_count > 0)<span class="badge bg-warning text-black">{{ $order_pending_items_count }}</span>@endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                        To Pay @if($order_process_items_count > 0)<span class="badge bg-warning text-black">{{ $order_process_items_count }}</span>@endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                        To Ship @if($order_shipped_items_count > 0)<span class="badge bg-warning text-black">{{ $order_shipped_items_count }}</span>@endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-disabled-tab" data-bs-toggle="pill" data-bs-target="#pills-disabled" type="button" role="tab" aria-controls="pills-disabled" aria-selected="false">
                        To Receive @if($order_delivered_items_count > 0)<span class="badge bg-warning text-black">{{ $order_delivered_items_count }}</span>@endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-completed-tab" data-bs-toggle="pill" data-bs-target="#pills-completed" type="button" role="tab" aria-controls="pills-completed" aria-selected="false">
                        Completed @if($order_completed_items_count > 0)<span class="badge bg-warning text-black">{{ $order_completed_items_count }}</span>@endif
                    </button>
                </li>
            </ul>
        </div>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                <div class="row d-flex justify-content-center">
                    @forelse ($order_pending as $order)
                    <div class="col-md-12 mb-4">
                        <div class="d-flex align-items-center justify-content-between rounded bg-warning-subtle p-3">
                            <h4>Order ID: {{ $order->id }}</h4>
                            <p class="fs-3">Total Items: {{ $order->total_items }}</p>
                            <div class="text-center">
                                <a href="{{ route('cancelOrder',$order->id) }}" class="fw-semibold btn btn-danger">Cancel Order</a>
                            </div>
                        </div>
                        <div class="row d-flex justify-content-center">
                            @foreach ($order->customerOrders as $customerOrder)
                            <div class="col-md-3 d-flex align-items-center rounded bg-body shadow m-3">
                                <div>
                                    <img class="img-fluid" src="{{ asset($customerOrder->item->image) }}" alt="" width="150px">
                                </div>
                                <div class="ms-3 text-center">
                                    <h5 class="text-uppercase">{{ $customerOrder->item->item }}</h5>
                                    <div class="d-flex justify-content-around">
                                        <p>₱{{ $customerOrder->total_price }}</p>
                                        <p>x{{ $customerOrder->quantity }}</p>
                                    </div>
                                    <p>Order Item: {{ $customerOrder->quantity }}</p>
                                    @if (Session::has('user_id'))
                                    <input type="hidden" name="user_id" value="{{ Session::get('user_id') }}">
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                    <div class="d-flex align-items-center justify-content-center rounded bg-body">
                        <div class="d-block pb-3">
                            <i class="bi bi-cart-x-fill ms-4"></i>
                            <h2>No orders yet.</h2>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                <div class="row d-flex justify-content-center">
                    @forelse ($order_process as $order)
                    <div class="col-md-12 mb-4">
                        <div class="d-flex align-items-center justify-content-between rounded bg-warning-subtle p-3">
                            <h4>Order ID: {{ $order->id }}</h4>
                            <p class="fs-3">Total Items: {{ $order->total_items }}</p>
                        </div>

                        <div class="row d-flex justify-content-center">
                            @foreach ($order->customerOrders as $customerOrder)
                            <div class="col-md-3 d-flex align-items-center rounded bg-body shadow m-3">
                                <div>
                                    <img class="img-fluid" src="{{ asset($customerOrder->item->image) }}" alt="" width="150px">
                                </div>
                                <div class="ms-3 text-center">
                                    <h5 class="text-uppercase">{{ $customerOrder->item->item }}</h5>
                                    <div class="d-flex justify-content-around">
                                        <p>₱{{ $customerOrder->total_price }}</p>
                                        <p>x{{ $customerOrder->quantity }}</p>
                                    </div>
                                    <p>Order Item: {{ $customerOrder->quantity }}</p>
                                    @if (Session::has('user_id'))
                                    <input type="hidden" name="user_id" value="{{ Session::get('user_id') }}">
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                    <div class="d-flex align-items-center justify-content-center rounded bg-body">
                        <div class="d-block pb-3">
                            <i class="bi bi-cart-x-fill ms-4"></i>
                            <h2>No orders yet.</h2>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
                <div class="row d-flex justify-content-center">
                    @forelse ($order_shipped as $order)
                    <div class="col-md-12 mb-4">
                        <div class="d-flex align-items-center justify-content-between rounded bg-warning-subtle p-3">
                            <h4>Order ID: {{ $order->id }}</h4>
                            <p class="fs-3">Total Items: {{ $order->total_items }}</p>
                        </div>

                        <div class="row d-flex justify-content-center">
                            @foreach ($order->customerOrders as $customerOrder)
                            <div class="col-md-3 d-flex align-items-center rounded bg-body shadow m-3">
                                <div>
                                    <img class="img-fluid" src="{{ asset($customerOrder->item->image) }}" alt="" width="150px">
                                </div>
                                <div class="ms-3 text-center">
                                    <h5 class="text-uppercase">{{ $customerOrder->item->item }}</h5>
                                    <div class="d-flex justify-content-around">
                                        <p>₱{{ $customerOrder->total_price }}</p>
                                        <p>x{{ $customerOrder->quantity }}</p>
                                    </div>
                                    <p>Order Item: {{ $customerOrder->quantity }}</p>
                                    @if (Session::has('user_id'))
                                    <input type="hidden" name="user_id" value="{{ Session::get('user_id') }}">
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                    <div class="d-flex align-items-center justify-content-center rounded bg-body">
                        <div class="d-block pb-3">
                            <i class="bi bi-cart-x-fill ms-4"></i>
                            <h2>No orders yet.</h2>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="tab-pane fade" id="pills-disabled" role="tabpanel" aria-labelledby="pills-disabled-tab" tabindex="0">
                <div class="row d-flex justify-content-center">
                    @forelse ($order_delivered as $order)
                    <div class="col-md-12 mb-4">
                        <div class="d-flex align-items-center justify-content-between rounded bg-warning-subtle p-3">
                            <h4>Order ID: {{ $order->id }}</h4>
                            <p class="fs-3">Total Items: {{ $order->total_items }}</p>
                        </div>

                        <div class="row d-flex justify-content-center">
                            @foreach ($order->customerOrders as $customerOrder)
                            <div class="col-md-3 d-flex align-items-center rounded bg-body shadow m-3">
                                <div>
                                    <img class="img-fluid" src="{{ asset($customerOrder->item->image) }}" alt="" width="150px">
                                </div>
                                <div class="ms-3 text-center">
                                    <h5 class="text-uppercase">{{ $customerOrder->item->item }}</h5>
                                    <div class="d-flex justify-content-around">
                                        <p>₱{{ $customerOrder->total_price }}</p>
                                        <p>x{{ $customerOrder->quantity }}</p>
                                    </div>
                                    <p>Order Item: {{ $customerOrder->quantity }}</p>
                                    @if (Session::has('user_id'))
                                    <input type="hidden" name="user_id" value="{{ Session::get('user_id') }}">
                                    @endif
                                    <a href="{{ route('users/cart') }}" class="fw-semibold btn btn-warning">Buy Again</a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                    <div class="d-flex align-items-center justify-content-center rounded bg-body">
                        <div class="d-block pb-3">
                            <i class="bi bi-cart-x-fill ms-4"></i>
                            <h2>No orders yet.</h2>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="tab-pane fade" id="pills-completed" role="tabpanel" aria-labelledby="pills-completed-tab" tabindex="0">
                <div class="row d-flex justify-content-center">
                    @forelse ($order_completed as $order)
                    <div class="col-md-12 mb-4">
                        <div class="d-flex align-items-center justify-content-between rounded bg-warning-subtle p-3">
                            <h4>Order ID: {{ $order->id }}</h4>
                            <p class="fs-3">Total Items: {{ $order->total_items }}</p>
                            <div class="text-center">
                                <a href="{{ route('buyAgain',$order->id) }}" class="fw-semibold btn btn-success">Buy Again</a>
                            </div>
                        </div>
                        <div class="row d-flex justify-content-center">
                            @foreach ($order->customerOrders as $customerOrder)
                            <div class="col-md-3 d-flex align-items-center rounded bg-body shadow m-3">
                                <div>
                                    <img class="img-fluid" src="{{ asset($customerOrder->item->image) }}" alt="" width="150px">
                                </div>
                                <div class="ms-3 text-center">
                                    <h5 class="text-uppercase">{{ $customerOrder->item->item }}</h5>
                                    <div class="d-flex justify-content-around">
                                        <p>₱{{ $customerOrder->total_price }}</p>
                                        <p>x{{ $customerOrder->quantity }}</p>
                                    </div>
                                    <p>Order Item: {{ $customerOrder->quantity }}</p>
                                    @if (Session::has('user_id'))
                                    <input type="hidden" name="user_id" value="{{ Session::get('user_id') }}">
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                    <div class="d-flex align-items-center justify-content-center rounded bg-body">
                        <div class="d-block pb-3">
                            <i class="bi bi-cart-x-fill ms-4"></i>
                            <h2>No orders yet.</h2>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <!-- card1 -->

    @include('footer')

</body>

</html>