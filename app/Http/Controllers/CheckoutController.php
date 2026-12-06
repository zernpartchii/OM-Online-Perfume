<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\CustomerOrder;
use App\Models\Item;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function show()
    {
        $user = Auth::user();
        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('fail', 'Your cart is empty.');
        }

        $totals = $this->cart->totals($lines);
        $addresses = $user->addresses()->get();
        $default = $addresses->firstWhere('is_default', true) ?? $addresses->first();
        $paymentMethods = config('shop.payment_methods');

        return view('shop.checkout', compact('user', 'lines', 'totals', 'addresses', 'default', 'paymentMethods'));
    }

    public function place(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-()]{6,18}$/'],
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'province' => 'required|string|max:120',
            'postal_code' => 'required|string|max:20',
            'delivery_notes' => 'nullable|string|max:500',
            'payment_method' => ['required', Rule::in(array_keys(config('shop.payment_methods')))],
            'save_address' => 'nullable|boolean',
        ], [
            'phone.regex' => 'Please enter a valid contact number.',
            'payment_method.in' => 'Please choose an available payment method.',
        ], [
            'address_line' => 'delivery address',
            'phone' => 'contact number',
        ]);

        $quantities = $this->cart->quantities();
        if (!$quantities) {
            return redirect()->route('cart.index')->with('fail', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($user, $data, $quantities) {
            // Lock the products so two customers cannot buy the last bottle at once.
            $items = Item::whereIn('id', array_keys($quantities))->lockForUpdate()->get()->keyBy('id');

            $problems = [];
            $subtotal = 0;
            $units = 0;
            foreach ($quantities as $itemId => $qty) {
                $item = $items[$itemId] ?? null;
                if (!$item) {
                    $problems[] = 'A product in your cart is no longer available.';
                    continue;
                }
                if ($item->qty < $qty) {
                    $problems[] = $item->qty > 0
                        ? "Only {$item->qty} of {$item->item} left — please update your cart."
                        : "{$item->item} is out of stock — please remove it from your cart.";
                    continue;
                }
                $subtotal += round((float) $item->price * $qty, 2);
                $units += $qty;
            }

            if ($problems) {
                throw ValidationException::withMessages(['cart' => $problems]);
            }

            $shipping = $this->cart->shippingFor($subtotal);
            $fullAddress = sprintf('%s, %s, %s %s', $data['address_line'], $data['city'], $data['province'], $data['postal_code']);

            $order = Order::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $fullAddress,
                'city' => $data['city'],
                'province' => $data['province'],
                'postal_code' => $data['postal_code'],
                'delivery_notes' => $data['delivery_notes'] ?? null,
                'total_items' => $units,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total_price' => round($subtotal + $shipping, 2),
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
            ]);

            foreach ($quantities as $itemId => $qty) {
                $item = $items[$itemId];
                CustomerOrder::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'quantity' => $qty,
                    'total_price' => round((float) $item->price * $qty, 2),
                ]);
                $item->decrement('qty', $qty);
            }

            $this->cart->removeForUser($user, array_keys($quantities));

            $user->update(['phone' => $data['phone'], 'address' => $fullAddress]);

            if (!empty($data['save_address'])) {
                $isFirst = !$user->addresses()->exists();
                $exists = Address::where('user_id', $user->id)
                    ->where('address_line', $data['address_line'])
                    ->where('city', $data['city'])
                    ->where('postal_code', $data['postal_code'])
                    ->exists();
                if (!$exists) {
                    Address::create([
                        'user_id' => $user->id,
                        'label' => $isFirst ? 'Home' : null,
                        'recipient_name' => $data['name'],
                        'phone' => $data['phone'],
                        'address_line' => $data['address_line'],
                        'city' => $data['city'],
                        'province' => $data['province'],
                        'postal_code' => $data['postal_code'],
                        'is_default' => $isFirst,
                    ]);
                }
            }

            return $order;
        });

        return redirect()->route('checkout.confirmation', $order)->with('order_placed', true);
    }

    public function confirmation(Order $order)
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 404);

        $order->load('customerOrders.item');

        return view('shop.confirmation', compact('order'));
    }
}
