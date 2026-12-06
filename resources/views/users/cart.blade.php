<!DOCTYPE html>
<html lang="en">

<head>
    @include('assets')
</head>

<body>
    @include('users.topbar')
    @include('message')

    <style>
        /* Floating design for large screens */
        @media (min-width: 1440px) {
            .floating-design {
                position: fixed;
                top: 50%;
                right: 2%;
                transform: translateY(-50%);
                width: 350px;
                max-height: 450px;
                background-color: white;
                border: 1px solid #ccc;
                border-radius: 4px;
                padding: 10px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .float-btn {
                display: none;
            }
        }

        /* Toggle button for small screens */
        @media (max-width: 1439px) {
            .floating-design {
                position: fixed;
                top: 50%;
                right: 2%;
                transform: translateY(-50%);
                width: 300px;
                max-height: 450px;
                background-color: white;
                border: 1px solid #ccc;
                border-radius: 4px;
                padding: 10px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .float-btn {
                position: fixed;
                top: 50%;
                right: 3%;
                transform: translate(50%, -50%) rotate(-90deg);
                z-index: 9999;
            }

        }

        /* Table container styles */
        .table-container {
            width: 100%;
        }

        @media (max-width: 1439px) {
            .table-container {
                width: auto;
            }
        }
    </style>

    <div class="container">
        <div class="row pt-4">
            <div class="col-md-9 my-2" id="table-column">
                <h2>Shopping Cart</h2>
                <a href="{{ route('users/index') }}" class="btn btn-warning mb-3">
                    Continue Shopping <i class="bi bi-tags"></i>
                </a>
                <div class="card">
                    <div class="table-responsive table-container full-width">
                        @php
                        $totalQuantity = 0;
                        $grandTotal = 0;
                        $totalPrice = 0;
                        @endphp
                        <table class="table table-hover">
                            <thead>
                                <tr class="table-warning">
                                    <th class="text-center">#</th>
                                    <th scope="col">Item</th>
                                    <th scope="col">Image</th>
                                    <th scope="col" class="text-center">Stock</th>
                                    <th scope="col" class="text-center">Qty</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Total Price</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody class="align-middle">
                                @if (count($cartItems) === 0)
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="alert alert-warning">
                                            No items in table
                                        </div>
                                    </td>
                                </tr>
                                @else
                                @foreach($cartItems as $index => $cartItem)
                                <tr class="{{ $cartItem->item->qty == 0 || $cartItem->item->qty <= 0 ? 'text-danger' : '' }}">
                                    <th scope="row" class="text-center">
                                        <input type="checkbox" name="selectedItems[]" value="{{ $cartItem->item_id }}" onchange="updateTotalPrice()" {{ $cartItem->item->qty == 0 || $cartItem->item->qty <= 0 ? 'disabled' : '' }}>
                                        {{ $index + 1 }}
                                    </th>
                                    <td>{{ $cartItem->item->item }}</td>
                                    <td>
                                        <img src="{{ asset($cartItem->item->image) }}" alt="Item Image" width="50" height="50">
                                    </td>
                                    <td style="width: 60px;" class="text-center">{{ $cartItem->item->qty }}</td>
                                    <td class="col-1">
                                        <input type="number" id="qty-{{ $index }}" name="qty" style="width: 60px;" class="text-center form-control qty-input" value="{{ $cartItem->qty }}" data-index="{{ $index }}" oninput="handleInput(event)" data-price="{{ $cartItem->item->price }}" max="{{ $cartItem->item->qty }}" onchange="checkStock(event)" {{ $cartItem->item->qty == 0 || $cartItem->item->qty <= 0 ? 'disabled' : '' }}>
                                    </td>
                                    <td>₱<i>{{ $cartItem->item->price }}</i></td>
                                    <td>
                                        ₱<i id="total-price-{{ $index }}">{{ $cartItem->item->price * $cartItem->qty }}.00</i>
                                    </td>
                                    <td>
                                        <form action="{{ route('deleteCartItem', $cartItem->id ) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="deleteCartItem('{{ $index }}')">
                                                <i class="bi-x-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @php
                                $totalPrice += $cartItem->item->price * $cartItem->qty; // Accumulate total price
                                @endphp
                                @endforeach

                                <script>
                                    function checkStock(event) {
                                        const inputElement = event.target;
                                        const quantity = parseInt(inputElement.value);
                                        const maxStock = parseInt(inputElement.getAttribute('max'));

                                        if (quantity > maxStock) {
                                            alert("Available stock is only " + maxStock);
                                            inputElement.value = maxStock;
                                        }
                                    }
                                </script>
                                @endif
                            </tbody>
                            <tfoot class="table-warning">
                                <tr>
                                    <!-- Total price column -->
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-end">Total Item:</th>
                                    <th>
                                        <h6 class="text-danger m-0 text-center" id="total-quantity"></h6>
                                    </th>
                                    <th class="text-end">Grand Total:</th>
                                    <td>
                                        ₱<i id="grand-total" class="text-danger fw-semibold">{{ $totalPrice }}</i>
                                    </td>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100 p-3 floating-design" id="floating-design">
                    <div class="card-header">
                        <h2 class="text-uppercase text-center">CHECK OUT</h2>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>
                                        <h3>Total</h3>
                                    </th>
                                </tr>
                            </thead>
                            <form action="{{ route('order_items') }}" method="POST">
                                @csrf
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <h6 class="me-4 text-muted">Item:</h6>
                                                <i class="total-quantity1 ms-3 fs-5 fw-semibold text-danger"></i>
                                                <input type="hidden" id="total-quantity1-hidden" class="total-quantity1-hidden">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <h6 class="me-4 text-muted">Price:</h6>
                                                ₱<i id="grand-total1" class="grand-total1 ms-1 fs-5 fw-semibold text-danger"></i>
                                                <input type="hidden" id="grand-total-hidden" class="grand-total-hidden">
                                            </div>
                                        </td>
                                    </tr>
                                    <input type="hidden" id="selectedItemsInput" name="selectedItems">
                                    <input type="hidden" id="selectedItemsInputQty" name="selectedItemsQty">
                                    <input type="hidden" id="selectedItemsInputPrice" name="selectedItemsPrice">
                                    @if(Session::has('user_id'))
                                    <input type="hidden" value="{{ Session::get('user_id') }}" name="user_id">
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="checkAll" onchange="checkAllItems(this)">
                                            <label for="checkAll" class="form-label m-0 fw-semibold">Check All</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            <div class="text-center mt-3">
                                                <button type="submit" class="btn btn-primary w-100" disabled="true" id="checkout">
                                                    CHECK OUT
                                                </button>
                                            </div>
                                        </th>
                                    </tr>
                                </tfoot>
                            </form>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button id="toggle-button" class="float-btn btn btn-primary" onclick="toggleButton()">
        CHECK OUT
    </button>

    <script>
        function updateTotalPrice() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"][name="selectedItems[]"]');
            let totalPrice = 0;
            let totalQuantity = 0;
            const selectedItems = [];
            const selectedQuantities = [];
            const selectedPrices = [];

            checkboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                    const index = checkbox.parentNode.parentNode.rowIndex - 1;
                    const quantityInput = document.getElementById(`qty-${index}`);
                    const price = parseFloat(quantityInput.getAttribute('data-price'));
                    const quantity = parseInt(quantityInput.value);

                    const itemTotalPrice = price * quantity;

                    totalPrice += price * quantity;
                    totalQuantity += quantity;

                    selectedItems.push(checkbox.value);
                    selectedQuantities.push(quantity);
                    selectedPrices.push(itemTotalPrice);
                }
            });

            if (totalPrice != 0) {
                const button = document.getElementById('checkout');
                button.disabled = false;
            } else {
                const button = document.getElementById('checkout');
                button.disabled = true;
            }

            // Set total price in Payment info section
            const grandTotalElement = document.getElementById('grand-total1');
            const grandTotalHiddenElement = document.getElementById('grand-total-hidden');
            grandTotalElement.textContent = totalPrice.toFixed(2);
            grandTotalHiddenElement.value = totalPrice.toFixed(2);

            // Set total quantity in Payment info section
            const totalQuantityElement = document.querySelector('.total-quantity1');
            const totalQuantityHiddenElement = document.getElementById('total-quantity1-hidden');
            totalQuantityElement.textContent = totalQuantity;
            totalQuantityHiddenElement.value = totalQuantity;

            // Set the value of the hidden input fields
            document.getElementById('selectedItemsInput').value = JSON.stringify(selectedItems);
            document.getElementById('selectedItemsInputQty').value = JSON.stringify(selectedQuantities);
            document.getElementById('selectedItemsInputPrice').value = JSON.stringify(selectedPrices);
        }

        function checkAllItems(checkbox) {
            var checkboxes = document.getElementsByName('selectedItems[]');
            for (var i = 0; i < checkboxes.length; i++) {
                if (!checkboxes[i].disabled) {
                    checkboxes[i].checked = checkbox.checked;
                }
            }
            updateTotalPrice();
        }
    </script>

    <script>
        function toggleFloatingDesign() {
            const floatingDesign = document.getElementById('floating-design');
            const tableColumn = document.getElementById('table-column');

            if (window.innerWidth >= 1440) {
                // Display floating design
                floatingDesign.style.display = 'block';
                tableColumn.classList.remove('col-md-12');
                tableColumn.classList.add('col-md-9');
            } else {
                // Hide floating design
                floatingDesign.style.display = 'none';
                tableColumn.classList.remove('col-md-9');
                tableColumn.classList.add('col-md-12');
            }
        }

        // Initial check on page load
        toggleFloatingDesign();

        // Add event listener for window resize
        window.addEventListener('resize', toggleFloatingDesign);


        function toggleButton() {
            const floatingDesign = document.getElementById('floating-design');
            const toggleButton = document.getElementById('toggle-button');

            if (floatingDesign.style.display === 'none') {
                // Show floating design
                floatingDesign.style.display = 'block';
                // toggleButton.style.display = 'none';

            } else {
                // Hide floating design
                floatingDesign.style.display = 'none';
                // toggleButton.style.display = 'block';
            }
        }
    </script>

    <script>
        // Update totals display on page load
        document.addEventListener('DOMContentLoaded', () => {
            updateTotal();
        });

        function handleInput(event) {
            const input = event.target;
            const currentValue = parseInt(input.value);
            if (currentValue < 1 || isNaN(currentValue)) {
                input.value = 1;
            }
        }

        const qtyInputs = document.querySelectorAll('.qty-input');
        const totalQuantityCell = document.getElementById('total-quantity');
        const grandTotalCell = document.getElementById('grand-total');

        // Retrieve totals from localStorage, or initialize to 0
        let totalQuantity = parseInt(localStorage.getItem('totalQuantity')) || 0;
        let grandTotal = parseFloat(localStorage.getItem('grandTotal')) || 0;

        qtyInputs.forEach(input => {
            input.addEventListener('input', updateTotal);
        });

        updateTotalsDisplay();
        updateTotalPrice();

        function updateTotal() {
            totalQuantity = 0;
            grandTotal = 0;

            qtyInputs.forEach(input => {
                const quantity = parseInt(input.value);
                const price = parseFloat(input.dataset.price);
                const index = parseInt(input.dataset.index);

                const totalPriceCell = document.getElementById(`total-price-${index}`);
                const total = (quantity * price).toFixed(2);
                totalPriceCell.textContent = total;

                totalQuantity += quantity;
                grandTotal += quantity * price;
            });

            // Update totals in localStorage
            localStorage.setItem('totalQuantity', totalQuantity);
            localStorage.setItem('grandTotal', grandTotal.toFixed(2));

            if (totalQuantity === 0) {
                grandTotal = 0;
                totalQuantity = 0;
            }

            updateTotalsDisplay();
            updateTotalPrice();
        }

        function updateTotalsDisplay() {


            totalQuantityCell.value = totalQuantity;
            totalQuantityCell.textContent = totalQuantity;

            grandTotalCell.value = grandTotal.toFixed(2);
            grandTotalCell.textContent = grandTotal.toFixed(2);

            const totalQuantityCells = document.querySelectorAll('.total-quantity');
            const grandTotalCells = document.querySelectorAll('.grand-total');

            totalQuantityCells.forEach(cell => {
                cell.value = totalQuantity;
                cell.textContent = totalQuantity;
            });

            grandTotalCells.forEach(cell => {
                cell.value = grandTotal.toFixed(2);
                cell.textContent = grandTotal.toFixed(2);
            });
        }

        // Retrieve totals from local storage on page load
        document.addEventListener('DOMContentLoaded', () => {
            totalQuantity = parseInt(localStorage.getItem('totalQuantity')) || 0;
            grandTotal = parseFloat(localStorage.getItem('grandTotal')) || 0;

            updateTotalsDisplay();
            updateTotalPrice();
        });

        function deleteCartItem(index) {
            // Show confirmation dialog
            const confirmDelete = confirm('Are you sure you want to delete this item?');

            if (confirmDelete) {
                // Perform the deletion logic here

                // Update the grand total based on the deleted item
                const deletedItemPrice = parseFloat(document.getElementById(`total-price-${index}`).textContent);
                const deletedItemQuantity = parseInt(document.getElementById(`qty-${index}`).value);

                grandTotal -= deletedItemPrice;
                totalQuantity -= deletedItemQuantity;

                // Update the grand total display
                updateTotalsDisplay();
                updateTotalPrice();
            } else {
                // If the user cancels the deletion, prevent the form submission
                event.preventDefault();
            }
        }
    </script>
    @include('footer')
</body>

</html>