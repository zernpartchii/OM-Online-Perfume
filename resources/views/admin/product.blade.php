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
            <h1 class="text-center">PRODUCT LIST</h1>
        </div>
        <div class="row rounded bg-body mb-3 py-2">
            <div class="table-responsive">
                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <!-- Form for adding a new item -->
                <form action="{{ route('addItem') }}" method="POST" enctype="multipart/form-data" class="border rounded p-3 mb-3">
                    @csrf
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Item</label>
                            <input type="text" name="item" class="form-control" placeholder="Item" value="{{ old('item') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Description</label>
                            <input type="text" name="description" class="form-control" placeholder="Description" value="{{ old('description') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small fw-semibold mb-1">Qty</label>
                            <input type="number" name="qty" class="form-control" placeholder="Qty" min="0" value="{{ old('qty') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Price</label>
                            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" min="0" value="{{ old('price') }}" required>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-success w-100" title="Insert">
                                <i class="bi-plus-square" style="font-size:1rem"></i>
                            </button>
                        </div>
                    </div>
                    <details class="mt-3" {{ $errors->any() ? 'open' : '' }}>
                        <summary class="small fw-semibold text-secondary" style="cursor:pointer">Fragrance details (optional &mdash; enter only verified information)</summary>
                        <div class="mt-2">
                            @include('admin.partials.product-fields', ['item' => null])
                        </div>
                    </details>
                </form>
                <table class="table table-striped">
                    <table class="table table-striped align-middle" id="product_list">
                        <thead>
                            <tr class="table-warning">
                                <th scope="col" class="text-center">#</th>
                                <th scope="col">Item</th>
                                <th scope="col">Description</th>
                                <th scope="col">Image</th>
                                <th scope="col">Status</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Price</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                            <tr>
                                <th scope="row" class="col-1 text-center">{{ $index + 1 }}</th>
                                <td>{{ $item->item }}</td>
                                <td>{{ $item->description }}</td>
                                <td class="col-2">
                                    <img src="{{ asset($item->image) }}" alt="Item Image" width="50" height="50">
                                </td>
                                <td>
                                    @if ($item->qty == 0 || $item->qty <= 0) <span class="badge bg-danger">Out of Stock</span>
                                        @elseif ($item->qty > 0 && $item->qty <= 10) <span class="badge bg-warning">Low Stock</span>
                                            @else
                                            <span class="badge bg-success">Available Stock</span>
                                            @endif
                                </td>
                                <td class="col-1 ps-4">{{ $item->qty }}</td>
                                <td>₱{{ number_format($item->price) }}</td>
                                <td class="col-1">
                                    <div class="d-flex justify-content-end">
                                        <form action="{{ route('editItem', $item->id) }}" method="GET">
                                            @csrf
                                            <button type="submit" class="mx-1 btn btn-primary">
                                                <i class="bi-pencil-square"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('deleteItem', $item->id) }}" onsubmit="return confirm('Are you sure you want to delete this item?')" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="mx-1 btn btn-danger">
                                                <i class="bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <script>
                        $(document).ready(function() {
                            $('#product_list').DataTable({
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

    <script>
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