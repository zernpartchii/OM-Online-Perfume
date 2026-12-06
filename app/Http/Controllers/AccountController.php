<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Item;
use App\Models\Order;
use App\Models\Review;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = $user->orders()->with('customerOrders.item')->latest()->take(3)->get();
        $stats = [
            'orders' => $user->orders()->count(),
            'active' => $user->orders()->whereIn('status', ['pending', 'process', 'processed', 'shipped'])->count(),
            'wishlist' => $user->wishlists()->count(),
            'addresses' => $user->addresses()->count(),
        ];
        $defaultAddress = $user->addresses()->first();

        return view('account.dashboard', compact('user', 'recentOrders', 'stats', 'defaultAddress'));
    }

    public function orders(Request $request)
    {
        $status = $request->query('status');
        $statuses = array_keys(config('shop.order_statuses'));

        $orders = Auth::user()->orders()
            ->with('customerOrders.item')
            ->when(in_array($status, $statuses, true), function ($q) use ($status) {
                $status === 'processed' ? $q->whereIn('status', ['processed', 'process']) : $q->where('status', $status);
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $counts = Auth::user()->orders()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $counts['processed'] = ($counts['processed'] ?? 0) + ($counts['process'] ?? 0);

        return view('account.orders', compact('orders', 'status', 'counts'));
    }

    public function showOrder(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load('customerOrders.item');

        return view('account.order', compact('order'));
    }

    public function cancelOrder(Order $order)
    {
        $this->authorizeOrder($order);

        if (!$order->can_cancel) {
            return back()->with('fail', 'This order is already being prepared and can no longer be cancelled.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->customerOrders as $line) {
                Item::whereKey($line->item_id)->increment('qty', $line->quantity);
            }
            $order->customerOrders()->delete();
            $order->delete();
        });

        return redirect()->route('account.orders')->with('success', 'Order ' . $order->number . ' was cancelled.');
    }

    /** "Buy again": put the order's perfumes back into the cart at today's prices. */
    public function reorder(Order $order, CartService $cart)
    {
        $this->authorizeOrder($order);

        $added = 0;
        $skipped = [];
        foreach ($order->customerOrders()->with('item')->get() as $line) {
            if (!$line->item || $line->item->qty <= 0) {
                $skipped[] = $line->item->item ?? 'An item';
                continue;
            }
            $cart->add($line->item, $line->quantity);
            $added++;
        }

        $redirect = redirect()->route('cart.index');
        if ($added === 0) {
            return $redirect->with('fail', 'None of these perfumes are in stock right now.');
        }

        return $skipped
            ? $redirect->with('success', 'Added to your cart. Out of stock: ' . implode(', ', $skipped) . '.')
            : $redirect->with('success', 'The perfumes from ' . $order->number . ' are back in your cart.');
    }

    public function profile()
    {
        return view('account.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-()]{6,18}$/'],
        ], ['phone.regex' => 'Please enter a valid contact number.'], ['phone' => 'contact number']);

        $user->update($data);
        if ($user->isAdmin()) {
            session(['adminName' => $user->name]);
        }

        return back()->with('success', 'Your details have been updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', 'different:current_password', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.different' => 'Choose a password different from your current one.',
        ]);

        Auth::user()->update(['password' => Hash::make($request->input('password'))]);

        return back()->with('success', 'Your password has been changed.');
    }

    public function addresses()
    {
        return view('account.addresses', ['addresses' => Auth::user()->addresses()->get()]);
    }

    public function storeAddress(Request $request)
    {
        $data = $this->validateAddress($request);
        $user = Auth::user();

        DB::transaction(function () use ($user, $data) {
            $makeDefault = !empty($data['is_default']) || !$user->addresses()->exists();
            if ($makeDefault) {
                Address::where('user_id', $user->id)->update(['is_default' => false]);
            }
            $user->addresses()->create(array_merge($data, ['is_default' => $makeDefault]));
        });

        return back()->with('success', 'Address saved.');
    }

    public function updateAddress(Request $request, Address $address)
    {
        $this->authorizeAddress($address);
        $data = $this->validateAddress($request);

        DB::transaction(function () use ($address, $data) {
            if (!empty($data['is_default'])) {
                Address::where('user_id', $address->user_id)->update(['is_default' => false]);
            }
            $address->update(array_merge($data, ['is_default' => !empty($data['is_default']) || $address->is_default]));
        });

        return back()->with('success', 'Address updated.');
    }

    public function defaultAddress(Address $address)
    {
        $this->authorizeAddress($address);

        DB::transaction(function () use ($address) {
            Address::where('user_id', $address->user_id)->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Default address updated.');
    }

    public function destroyAddress(Address $address)
    {
        $this->authorizeAddress($address);
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            Address::where('user_id', Auth::id())->latest()->first()?->update(['is_default' => true]);
        }

        return back()->with('success', 'Address removed.');
    }

    public function storeReview(Request $request, Item $item)
    {
        $user = Auth::user();

        if (!$user->hasReceived($item)) {
            return back()->with('fail', 'Reviews can be written once your order with this perfume has been delivered.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:120',
            'comment' => 'required|string|min:10|max:2000',
        ], [], ['comment' => 'review']);

        Review::updateOrCreate(
            ['user_id' => $user->id, 'item_id' => $item->id],
            $data + ['verified_purchase' => true]
        );

        return redirect()->to(route('shop.product', $item) . '#reviews')->with('success', 'Thank you for your review.');
    }

    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'label' => 'nullable|string|max:50',
            'recipient_name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-()]{6,18}$/'],
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'province' => 'required|string|max:120',
            'postal_code' => 'required|string|max:20',
            'is_default' => 'nullable|boolean',
        ], ['phone.regex' => 'Please enter a valid contact number.'], [
            'address_line' => 'street address',
            'recipient_name' => 'recipient name',
        ]);
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 404);
    }

    private function authorizeAddress(Address $address): void
    {
        abort_unless((int) $address->user_id === (int) Auth::id(), 404);
    }
}
