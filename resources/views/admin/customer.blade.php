<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    @include('admin.topbar')
    @include('message')
    <style>
        body {
            background-color: #EAEAEA;
        }

        .bi {
            font-size: 100px;
        }
    </style>
    <div class="container mt-3">
        <div class="row rounded bg-body mb-3 py-2">
            <h1 class="text-center">CUSTOMER ORDER</h1>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <h1>Order Items</h1>
            <div class="table-responsive">
                <table class="table table-striped" id="customer_order">
                    <thead class="table-warning">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Order ID</th>
                            <th scope="col">Item Image</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Price</th>
                            <th scope="col">Total Price</th>
                            <th scope="col">Date Order</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        @foreach ($customerOrder as $customerOrder)
                        <tr>
                            <th scope="row">{{ $customerOrder->id }}</th>
                            <td>{{ $customerOrder->order->name }}</td>
                            <td>{{ $customerOrder->order_id }}</td>
                            <td>
                                <img src="{{ asset($customerOrder->item->image) }}" alt="Item Image" width="50">
                            </td>
                            <td>{{ $customerOrder->quantity }}</td>
                            <td>₱{{ number_format($customerOrder->item->price) }}</td>
                            <td>₱{{ number_format($customerOrder->total_price) }}</td>
                            <td>{{ $customerOrder->order->created_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#customer_order').DataTable({
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
                paging: true,
            });
        });
    </script>
    @include('footer')
</body>

</html>