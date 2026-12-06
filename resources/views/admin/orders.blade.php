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
    <div class="container mt-3 db" id="1">
        <div class="row rounded bg-body mb-3 py-2">
            <h1 class="text-center">ORDER STATUS</h1>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1>Order Pending</h1>
                <div class="btn-group bg-black float-end">
                    <button type="button" class="btn fw-semibold text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><span class="bi-filter"></span></a>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#1">Order Pending</a></li>
                        <li><a class="dropdown-item" href="#2">Order Process</a></li>
                        <li><a class="dropdown-item" href="#3">Order Shipped</a></li>
                        <li><a class="dropdown-item" href="#4">Order Delivered</a></li>
                        <li><a class="dropdown-item" href="#5">Order Completed</a></li>
                    </ul>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="order_pending">
                    <thead class="table-warning">
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                            <th scope="col">Total Items</th>
                            <th scope="col">Total Price</th>
                            <th scope="col">Payment Method</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Order</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order_pending as $order_pending)
                        <tr>
                            <th scope="row">{{ $order_pending->id }}</th>
                            <td>{{ $order_pending->name }}</td>
                            <td>{{ $order_pending->email }}</td>
                            <td>{{ $order_pending->phone }}</td>
                            <td>{{ $order_pending->address }}</td>
                            <td>{{ $order_pending->total_items }}</td>
                            <td>₱{{ number_format($order_pending->total_price) }}</td>
                            <td>{{ $order_pending->payment_method }}</td>
                            <td>
                                @if($order_pending->status == 'pending')
                                <span class="badge bg-warning">
                                    {{ $order_pending->status }}
                                </span>
                                @endif
                            </td>
                            <td>{{ $order_pending->created_at }}</td>
                            <th>
                                <form action="{{ route('editOrder', $order_pending->id) }}" method="GET">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi-check-circle"></i>
                                    </button>
                                </form>
                            </th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 id="2">Order Processed</h1>
                <div class="btn-group bg-black float-end">
                    <button type="button" class="btn fw-semibold text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><span class="bi-filter"></span></a>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#1">Order Pending</a></li>
                        <li><a class="dropdown-item" href="#2">Order Process</a></li>
                        <li><a class="dropdown-item" href="#3">Order Shipped</a></li>
                        <li><a class="dropdown-item" href="#4">Order Delivered</a></li>
                        <li><a class="dropdown-item" href="#5">Order Completed</a></li>
                    </ul>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="order_process">
                    <thead class="table-warning">
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                            <th scope="col">Total Items</th>
                            <th scope="col">Total Price</th>
                            <th scope="col">Payment Method</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Process</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order_process as $order_process)
                        <tr>
                            <th scope="row">{{ $order_process->id }}</th>
                            <td>{{ $order_process->name }}</td>
                            <td>{{ $order_process->email }}</td>
                            <td>{{ $order_process->phone }}</td>
                            <td>{{ $order_process->address }}</td>
                            <td>{{ $order_process->total_items }}</td>
                            <td>₱{{ number_format($order_process->total_price) }}</td>
                            <td>{{ $order_process->payment_method }}</td>
                            <td>
                                @if($order_process->status == 'processed')
                                <span class="badge bg-info">
                                    {{ $order_process->status }}
                                </span>
                                @endif
                            </td>
                            <td>{{ $order_process->updated_at }}</td>
                            <th>
                                <form action="{{ route('editOrder', $order_process->id) }}" method="GET">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi-check-circle"></i>
                                    </button>
                                </form>
                            </th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 id="3">Order Shipped</h1>
                <div class="btn-group bg-black float-end">
                    <button type="button" class="btn fw-semibold text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><span class="bi-filter"></span></a>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#1">Order Pending</a></li>
                        <li><a class="dropdown-item" href="#2">Order Process</a></li>
                        <li><a class="dropdown-item" href="#3">Order Shipped</a></li>
                        <li><a class="dropdown-item" href="#4">Order Delivered</a></li>
                        <li><a class="dropdown-item" href="#5">Order Completed</a></li>
                    </ul>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="order_shipped">
                    <thead class="table-warning">
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                            <th scope="col">Total Items</th>
                            <th scope="col">Total Price</th>
                            <th scope="col">Payment Method</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Shipped</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order_shipped as $order_shipped)
                        <tr>
                            <th scope="row">{{ $order_shipped->id }}</th>
                            <td>{{ $order_shipped->name }}</td>
                            <td>{{ $order_shipped->email }}</td>
                            <td>{{ $order_shipped->phone }}</td>
                            <td>{{ $order_shipped->address }}</td>
                            <td>{{ $order_shipped->total_items }}</td>
                            <td>₱{{ number_format($order_shipped->total_price) }}</td>
                            <td>{{ $order_shipped->payment_method }}</td>
                            <td>
                                @if($order_shipped->status == 'shipped')
                                <span class="badge bg-primary">
                                    {{ $order_shipped->status }}
                                </span>
                                @endif
                            </td>
                            <td>{{ $order_shipped->updated_at }}</td>
                            <th>
                                <form action="{{ route('editOrder', $order_shipped->id) }}" method="GET">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi-check-circle"></i>
                                    </button>
                                </form>
                            </th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 id="4">Order Delivered</h1>
                <div class="btn-group bg-black float-end">
                    <button type="button" class="btn fw-semibold text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><span class="bi-filter"></span></a>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#1">Order Pending</a></li>
                        <li><a class="dropdown-item" href="#2">Order Process</a></li>
                        <li><a class="dropdown-item" href="#3">Order Shipped</a></li>
                        <li><a class="dropdown-item" href="#4">Order Delivered</a></li>
                        <li><a class="dropdown-item" href="#5">Order Completed</a></li>
                    </ul>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="order_delivered">
                    <thead class="table-warning">
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                            <th scope="col">Total Items</th>
                            <th scope="col">Total Price</th>
                            <th scope="col">Payment Method</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Delivered</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order_delivered as $order_delivered)
                        <tr>
                            <th scope="row">{{ $order_delivered->id }}</th>
                            <td>{{ $order_delivered->name }}</td>
                            <td>{{ $order_delivered->email }}</td>
                            <td>{{ $order_delivered->phone }}</td>
                            <td>{{ $order_delivered->address }}</td>
                            <td>{{ $order_delivered->total_items }}</td>
                            <td>₱{{ number_format($order_delivered->total_price) }}</td>
                            <td>{{ $order_delivered->payment_method }}</td>
                            <td>
                                @if($order_delivered->status == 'delivered')
                                <span class="badge bg-danger">
                                    {{ $order_delivered->status }}
                                </span>
                                @endif
                            </td>
                            <td>{{ $order_delivered->updated_at }}</td>
                            <th>
                                <form action="{{ route('editOrder', $order_delivered->id) }}" method="GET">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi-check-circle"></i>
                                    </button>
                                </form>
                            </th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 id="5">Order Completed</h1>
                <div class="btn-group bg-black float-end">
                    <button type="button" class="btn fw-semibold text-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><span class="bi-filter"></span></a>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#1">Order Pending</a></li>
                        <li><a class="dropdown-item" href="#2">Order Process</a></li>
                        <li><a class="dropdown-item" href="#3">Order Shipped</a></li>
                        <li><a class="dropdown-item" href="#4">Order Delivered</a></li>
                        <li><a class="dropdown-item" href="#5">Order Completed</a></li>
                    </ul>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="order_completed">
                    <thead class="table-warning">
                        <tr>
                            <th scope="col">Order ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                            <th scope="col">Total Items</th>
                            <th scope="col">Total Price</th>
                            <th scope="col">Payment Method</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Delivered</th>
                            <!-- <th scope="col">Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order_completed as $order_completed)
                        <tr>
                            <th scope="row">{{ $order_completed->id }}</th>
                            <td>{{ $order_completed->name }}</td>
                            <td>{{ $order_completed->email }}</td>
                            <td>{{ $order_completed->phone }}</td>
                            <td>{{ $order_completed->address }}</td>
                            <td>{{ $order_completed->total_items }}</td>
                            <td>₱{{ number_format($order_completed->total_price) }}</td>
                            <td>{{ $order_completed->payment_method }}</td>
                            <td>
                                @if($order_completed->status == 'completed')
                                <span class="badge bg-success">
                                    {{ $order_completed->status }}
                                </span>
                                @endif
                            </td>
                            <td>{{ $order_completed->updated_at }}</td>
                            <!-- <th>
                                <form action="{{ route('editOrder', $order_completed->id) }}" method="GET">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi-check-circle"></i>
                                    </button>
                                </form>
                            </th> -->
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#order_pending').DataTable({
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
            });
        });

        $(document).ready(function() {
            $('#order_process').DataTable({
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
            });
        });
        $(document).ready(function() {
            $('#order_shipped').DataTable({
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
            });
        });

        $(document).ready(function() {
            $('#order_delivered').DataTable({
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
            });
        });

        $(document).ready(function() {
            $('#order_completed').DataTable({
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
            });
        });
    </script>
    @include('footer')
</body>

</html>