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
        <div class="container mt-3 db">
            <div class="row rounded bg-body mb-3 py-2">
                <h1 class="text-center">DASHBOARD</h1>
            </div>
            <div class="row rounded bg-body mb-3 py-2">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white shadow rounded-4 mb-3" style="max-width: 540px;">
                            <div class="row d-flex justify-content-center">
                                <div class="col-md-1"></div>
                                <div class="col-md-3 text-center">
                                    <i class="bi bi-currency-dollar"></i>
                                </div>
                                <div class="col-md-7 text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Daily Income</h5>
                                        <p class="card-text fs-1">₱{{ number_format($dailyIncome) }}</p>
                                        <p class="card-text"><small>{{ sprintf('%+.2f%%', $percentageChangeIncome) }}
                                                extra last week</small></p>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white shadow rounded-4 mb-3" style="max-width: 540px;">
                            <div class="row d-flex justify-content-center">
                                <div class="col-md-2"></div>
                                <div class="col-md-3 text-center">
                                    <i class="bi bi-cart"></i>
                                </div>
                                <div class="col-md-6 text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Daily Orders</h5>
                                        <p class="card-text fs-1">{{ number_format($dailyOrders) }}</p>
                                        <p class="card-text"><small>{{ sprintf('%+.2f%%', $percentageChange) }} extra
                                                last week</small></p>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-danger text-white shadow rounded-4 mb-3" style="max-width: 540px;">
                            <div class="row d-flex justify-content-center">
                                <div class="col-md-2"></div>
                                <div class="col-md-3 text-center">
                                    <i class="bi bi-bar-chart-line"></i>
                                </div>
                                <div class="col-md-6 text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Conversion Rate</h5>
                                        <p class="card-text fs-1">{{ number_format($conversionRate, 3) }}%</p>
                                        @if ($percentageChange >= 0)
                                            <p class="card-text"><small>+{{ $percentageChange }}% extra last
                                                    week</small></p>
                                        @else
                                            <p class="card-text"><small>{{ $percentageChange }}% less than last
                                                    week</small></p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-warning text-white shadow rounded-4 mb-3" style="max-width: 540px;">
                            <div class="row d-flex justify-content-center">
                                <div class="col-md-1"></div>
                                <div class="col-md-3 text-center">
                                    <i class="bi bi-currency-exchange"></i>
                                </div>
                                <div class="col-md-7 text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Income</h5>
                                        <p class="card-text fs-1">₱{{ number_format($totalIncome) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-secondary text-white shadow rounded-4 mb-3" style="max-width: 540px;">
                            <div class="row d-flex justify-content-center">
                                <div class="col-md-2"></div>
                                <div class="col-md-3 text-center">
                                    <i class="bi bi-cart-check-fill"></i>
                                </div>
                                <div class="col-md-6 text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Orders</h5>
                                        <p class="card-text fs-1">{{ number_format($totalOrders) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white shadow rounded-4 mb-3" style="max-width: 540px;">
                            <div class="row d-flex justify-content-center">
                                <div class="col-md-1"></div>
                                <div class="col-md-3 text-center">
                                    <i class="bi bi-bar-chart-line"></i>
                                </div>
                                <div class="col-md-7 text-center">
                                    <div class="card-body">
                                        <h5 class="card-title">Average Order Value</h5>
                                        <p class="card-text fs-1">{{ number_format($averageOrderValue, 2) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row rounded bg-body mb-3 py-2">
                <h4>Latest Products</h4>
                <div class="table-responsive">
                    <table class="table table-striped align-middle text-center" id="latest_product">
                        <thead>
                            <tr class="table-warning">
                                <th scope="col" class="text-center">#</th>
                                <th scope="col" class="text-center">Item</th>
                                <th scope="col" class="text-center">Description</th>
                                <th scope="col" class="text-center">Image</th>
                                <th scope="col" class="text-center">Status</th>
                                <th scope="col" class="text-center">Quantity</th>
                                <th scope="col" class="text-center">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $item->item }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>
                                        <img src="{{ asset($item->image) }}" alt="Item Image" width="50"
                                            height="50">
                                    </td>
                                    <td>
                                        @if ($item->qty == 0 || $item->qty <= 0)
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @elseif ($item->qty > 0 && $item->qty <= 10)
                                            <span class="badge bg-warning">Low Stock</span>
                                        @else
                                            <span class="badge bg-success">Available Stock</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->qty }}</td>
                                    <td>₱{{ number_format($item->price) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <script>
                        $(document).ready(function() {
                            $('#latest_product').DataTable({
                                lengthMenu: [
                                    [10, 25, 50, -1],
                                    [10, 25, 50, 'All'],
                                ],
                            });
                        });
                    </script>
                </div>
            </div>
            <div class="row rounded bg-body mb-3 py-2">
                <h4>Recent Orders</h4>
                <div class="table-responsive">
                    <table class="table table-striped" id="recent_orders">
                        <thead class="table-warning">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Order ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Address</th>
                                <th scope="col">Total Items</th>
                                <th scope="col">Total Price</th>
                                <th scope="col">Payment Method</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $index => $order)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->email }}</td>
                                    <td>{{ $order->phone }}</td>
                                    <td>{{ $order->address }}</td>
                                    <td>{{ $order->total_items }}</td>
                                    <td>₱{{ number_format($order->total_price) }}</td>
                                    <td>{{ $order->payment_method }}</td>
                                    <td>{{ $order->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <script>
                        $(document).ready(function() {
                            $('#recent_orders').DataTable({
                                lengthMenu: [
                                    [10, 25, 50, -1],
                                    [10, 25, 50, 'All'],
                                ],
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
        @include('footer')
    </body>

</html>
