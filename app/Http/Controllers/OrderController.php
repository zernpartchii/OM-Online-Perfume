<?php

namespace App\Http\Controllers;

use App\Models\Order;

/**
 * Admin order handling. Customer checkout is in CheckoutController and
 * customer order actions (cancel, buy again) are in AccountController.
 */
class OrderController extends Controller
{
    /** Move an order to its next status: pending → processed → shipped → delivered → completed. */
    public function editOrder($id)
    {
        $order = Order::findOrFail($id);

        $next = [
            'pending' => ['processed', 'Order processed successfully'],
            'process' => ['shipped', 'Order shipped successfully'],
            'processed' => ['shipped', 'Order shipped successfully'],
            'shipped' => ['delivered', 'Order delivered successfully'],
            'delivered' => ['completed', 'Order completed successfully'],
        ];

        if (!isset($next[$order->status])) {
            return redirect()->route('orders')->with('fail', 'This order is already completed.');
        }

        [$status, $message] = $next[$order->status];
        $order->status = $status;
        $order->save();

        return redirect()->route('orders')->with('success', $message);
    }
}
