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
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <div class="card p-3">
                    <h1>Edit Product</h1>
                    <form action="{{ route('updateItem', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <!-- Display the item's current details -->
                        <div class="form-group mt-2">
                            <label for="item">Item</label>
                            <input type="text" name="item" class="form-control" placeholder="Item" value="{{ $item->item }}" required>
                        </div>
                        <div class="form-group mt-2">
                            <label for="description">Description</label>
                            <input type="text" name="description" class="form-control" placeholder="Description" value="{{ $item->description }}" required>
                        </div>
                        <div class="form-group mt-2">
                            <label for="image">Image</label>
                            <input type="file" name="image" class="form-control">
                            <!-- Display the item's current image -->
                            <img src="{{ asset($item->image) }}" alt="Item Image" width="100" height="100">
                        </div>
                        <div class="form-group mt-2">
                            <label for="qty">Quantity</label>
                            <input type="number" name="qty" class="form-control" placeholder="Qty" value="{{ $item->qty }}" required oninput="handleInput(event)">
                            <script>
                                function handleInput(event) {
                                    const input = event.target;
                                    const currentValue = parseInt(input.value);
                                    if (currentValue < 1 || isNaN(currentValue)) {
                                        input.value = 1;
                                    }
                                }
                            </script>
                        </div>
                        <div class="form-group mt-2">
                            <label for="price">Price</label>
                            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="{{ old('price', $item->price) }}" required>
                        </div>
                        <hr>
                        <h6 class="fw-semibold">Fragrance details <small class="text-muted fw-normal">(optional &mdash; enter only verified information)</small></h6>
                        @if ($errors->any())
                            <div class="alert alert-danger small">
                                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div>
                        @endif
                        @include('admin.partials.product-fields', ['item' => $item])
                        @if (!empty($item->gallery))
                            <div class="mt-2">
                                <label class="form-label small fw-semibold mb-1">Current gallery <span class="text-muted fw-normal">(tick to remove)</span></label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($item->gallery as $path)
                                        <label class="border rounded p-1 text-center small">
                                            <img src="{{ asset($path) }}" alt="" width="70" height="70" style="object-fit:contain"><br>
                                            <input type="checkbox" name="remove_gallery[]" value="{{ $path }}"> Remove
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="btn-group mt-2 d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('product') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
    @include('footer')
</body>

</html>