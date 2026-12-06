<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{

    public function order_items(Request $request)
    {
        // Retrieve the necessary data from the request
        $selectedItems = json_decode($request->input('selectedItems'));
        $selectedItemsQty = json_decode($request->input('selectedItemsQty'));
        $selectedItemsPrice = json_decode($request->input('selectedItemsPrice'));
        $user_id = $request->input('user_id');

        // Perform any necessary data validation or manipulation

        // Check if the necessary variables are not null
        if (
            $selectedItems && $selectedItemsQty && $selectedItemsPrice &&
            count($selectedItems) === count($selectedItemsQty) &&
            count($selectedItems) === count($selectedItemsPrice)
        ) {
            // Store the order items in the database
            foreach ($selectedItems as $index => $itemId) {
                $orderItem = new OrderItem();
                $orderItem->user_id = $user_id;
                $orderItem->item_id = $itemId;
                $orderItem->quantity = $selectedItemsQty[$index];
                $orderItem->total_price = $selectedItemsPrice[$index];
                // Add any additional fields or relationships you have in the OrderItem model
                $orderItem->save();
            }

            return redirect()->route('place', ['user_id' => $user_id]);
        }

        // Handle the case when the necessary variables are null
        return response()->back()->with('fail', 'Invalid data provided');
    }

    public function displayOrderItems($userId)
    {
        $orderItems = OrderItem::where('user_id', $userId)->get();

        // Get the most recent order for the user
        $mostRecentOrder = Order::where('user_id', $userId)->latest('created_at')->first();

        // Retrieve the contact info from the most recent order
        $userName = $mostRecentOrder ? $mostRecentOrder->name : '';
        $userEmail = $mostRecentOrder ? $mostRecentOrder->email : '';
        $userPhone = $mostRecentOrder ? $mostRecentOrder->phone : '';
        $userAddress = $mostRecentOrder ? $mostRecentOrder->address : '';

        return view('/users/place', [
            'orderItems' => $orderItems,
            'userName' => $userName,
            'userEmail' => $userEmail,
            'userPhone' => $userPhone,
            'userAddress' => $userAddress
        ]);
    }

    public function deleteOrder($userId)
    {
        // Delete the order items for the specified user ID
        OrderItem::where('user_id', $userId)->delete();

        // Add any additional logic or redirect as needed
        return redirect()->route('users/cart')->with('success', 'Order cancelled successfully');
    }

    public function placeOrder(Request $request)
    {
        // Retrieve the order details from the request\
        $name = $request->input('name');
        $email = $request->input('email');
        $phone = $request->input('phone');
        $address = $request->input('address');
        $totalPayment = $request->input('total_payment');
        $paymentMethod = $request->input('payment_method');
        $orderStatus = "pending";

        // Retrieve the order items for the specified user ID
        $currentUserId = Auth::user()->id;
        $orderItems = OrderItem::where('user_id', $currentUserId)->get();

        // Calculate the total number of items in the order
        $totalItems = $orderItems->count();

        // Create a new Order instance and fill the data
        $order = new Order();
        $order->user_id = $currentUserId;
        $order->name = $name;
        $order->email = $email;
        $order->phone = $phone;
        $order->address = $address;
        $order->total_items = $totalItems; // Set the total_items field
        $order->total_price = $totalPayment;
        $order->payment_method = $paymentMethod;
        $order->status = $orderStatus;
        $order->save();

        // Store each order item in the customer order table
        foreach ($orderItems as $orderItem) {
            $customerOrder = new CustomerOrder();
            $customerOrder->user_id = $currentUserId;
            $customerOrder->order_id = $order->id;
            $customerOrder->item_id = $orderItem->item_id;
            $customerOrder->quantity = $orderItem->quantity;
            $customerOrder->total_price = $orderItem->total_price;
            $customerOrder->save();

            // Reduce the item quantity
            $item = Item::find($orderItem->item_id);
            $item->qty -= $orderItem->quantity;
            $item->save();
        }

        // Delete the order items for the specified user ID
        OrderItem::where('user_id', $currentUserId)->delete();;

        $user = User::find($currentUserId); // Retrieve the existing user from the database
        $user->update([
            'phone' => $phone,
            'address' => $address,
        ]);

        return redirect()->route('users/purchase')->with('success', 'Order purchased successfully');
    }

    public function editOrder($id)
    {

        $order = Order::findOrFail($id);
        if ($order->status == 'pending') {
            $order->status = "processed";
            $order->save();
            return redirect()->route('orders')->with('success', 'Order processed successfully');
        }

        if ($order->status == 'processed') {
            $order->status = "shipped";
            $order->save();
            return redirect()->route('orders')->with('success', 'Order shipped successfully');
        }

        if ($order->status == 'shipped') {
            $order->status = "delivered";
            $order->save();
            return redirect()->route('orders')->with('success', 'Order delivered successfully');
        }

        if ($order->status == 'delivered') {
            $order->status = "completed";
            $order->save();
            return redirect()->route('orders')->with('success', 'Order completed successfully');
        }
    }

    public function buyAgain($order_id)
    {
        // Find the order by its ID
        $order = Order::findOrFail($order_id);

        // Get the customer orders associated with the order
        $customerOrders = $order->customerOrders;

        // Create a new order instance and populate the required fields
        $newOrder = new Order();
        $newOrder->user_id = $order->user_id;
        $newOrder->name = $order->name;
        $newOrder->email = $order->email;
        $newOrder->phone = $order->phone;
        $newOrder->address = $order->address;
        $newOrder->total_items = $customerOrders->count(); // Set the total number of items
        $newOrder->total_price = $order->total_price;
        $newOrder->payment_method = $order->payment_method;
        $newOrder->status = 'pending'; // Set the initial status for the new order

        // Save the new order
        $newOrder->save();

        // Loop through the customer orders and store them again
        foreach ($customerOrders as $customerOrder) {
            // Create a new CustomerOrder instance
            $newCustomerOrder = new CustomerOrder();

            // Set the attributes of the new CustomerOrder based on the original customer order
            $newCustomerOrder->user_id = $order->user_id;
            $newCustomerOrder->order_id = $newOrder->id; // Use the new order's ID instead of the original order's ID
            $newCustomerOrder->item_id = $customerOrder->item_id;
            $newCustomerOrder->quantity = $customerOrder->quantity;
            $newCustomerOrder->total_price = $customerOrder->total_price;

            // Save the new CustomerOrder
            $newCustomerOrder->save();
        }

        // Redirect or perform other actions as needed
        return redirect()->route('users/purchase')->with('success', 'Order purchased successfully');
    }

    public function cancelOrder($order_id)
    {
        // Find the order by its ID
        $order = Order::findOrFail($order_id);

        // Retrieve the user ID of the current user
        $currentUserId = Auth::user()->id;

        // Retrieve the customer orders associated with the order and user
        $customerOrders = CustomerOrder::where('order_id', $order->id)
            ->where('user_id', $currentUserId)
            ->get();

        // Restore the quantity of the items and delete the customer orders
        foreach ($customerOrders as $customerOrder) {
            // Retrieve the item
            $item = Item::find($customerOrder->item_id);

            // Restore the item quantity
            $item->qty += $customerOrder->quantity;
            $item->save();

            // Delete the customer order
            $customerOrder->delete();
        }

        // Delete the order
        $order->delete();

        return redirect()->route('users/purchase')->with('success', 'Order cancelled successfully');
    }
}
