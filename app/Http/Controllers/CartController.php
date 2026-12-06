<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index()
    {
        $lines = $this->cart->lines();

        // Stock can change while an item sits in the bag: lower quantities to what is available.
        $adjusted = $lines->filter(fn ($l) => $l->item->qty > 0 && $l->qty > $l->item->qty);
        if ($adjusted->isNotEmpty()) {
            $adjusted->each(fn ($l) => $this->cart->set($l->item, $l->item->qty));
            $lines = $this->cart->lines();
            session()->now('info', 'Some quantities were lowered to match available stock.');
        }

        $totals = $this->cart->totals($lines);

        return view('shop.cart', compact('lines', 'totals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|integer|exists:items,id',
            'qty' => 'nullable|integer|min:1|max:99',
        ]);

        $item = Item::findOrFail($data['item_id']);

        if ($item->qty <= 0) {
            return $this->respond($request, false, $item->item . ' is currently out of stock.', 422);
        }

        $before = $this->cart->quantities()[$item->id] ?? 0;
        $qty = $this->cart->add($item, (int) ($data['qty'] ?? 1));

        $message = $qty - $before < (int) ($data['qty'] ?? 1)
            ? 'Only ' . $item->qty . ' of ' . $item->item . ' available — your cart has the maximum.'
            : $item->item . ' was added to your cart.';

        return $this->respond($request, true, $message, 200, ['item_qty' => $qty, 'item_name' => $item->item]);
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate(['qty' => 'required|integer|min:1|max:99']);

        $qty = $this->cart->set($item, (int) $data['qty']);
        $message = $qty < (int) $data['qty']
            ? 'Only ' . $item->qty . ' available.'
            : 'Cart updated.';

        return $this->respond($request, true, $message, 200, ['item_qty' => $qty, 'item_id' => $item->id]);
    }

    public function destroy(Request $request, int $itemId)
    {
        $this->cart->remove($itemId);

        return $this->respond($request, true, 'Item removed from your cart.', 200, ['item_id' => $itemId]);
    }

    public function summary()
    {
        return response()->json($this->payload());
    }

    private function payload(): array
    {
        $lines = $this->cart->lines();
        $totals = $this->cart->totals($lines);
        $currency = config('shop.currency');

        return [
            'count' => $totals['count'],
            'subtotal' => $totals['subtotal'],
            'shipping' => $totals['shipping'],
            'total' => $totals['total'],
            'has_unavailable' => $totals['has_unavailable'],
            'formatted' => [
                'subtotal' => $currency . number_format($totals['subtotal'], 2),
                'shipping' => $totals['shipping'] > 0 ? $currency . number_format($totals['shipping'], 2) : 'Free',
                'total' => $currency . number_format($totals['total'], 2),
            ],
            'lines' => $lines->map(fn ($l) => [
                'item_id' => $l->item->id,
                'qty' => $l->qty,
                'max' => $l->max,
                'available' => $l->available,
                'line_total' => $l->line_total,
                'formatted_line_total' => $currency . number_format($l->line_total, 2),
            ])->values(),
        ];
    }

    private function respond(Request $request, bool $ok, string $message, int $status = 200, array $extra = [])
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message, 'cart' => $this->payload()] + $extra, $status);
        }

        return back()->with($ok ? 'success' : 'fail', $message);
    }
}
