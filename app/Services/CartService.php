<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * One cart for everybody.
 *
 * Visitors' carts live in the session (so browsing and adding to the cart never
 * requires an account). Signed-in customers use the existing `cart` table.
 * When a visitor signs in or registers, the session cart is merged into the
 * database cart, so nothing they picked is lost.
 *
 * Prices are always read from the items table — never from the browser.
 */
class CartService
{
    private const SESSION_KEY = 'guest_cart';

    /** Quantities keyed by item id: [item_id => qty]. */
    public function quantities(): array
    {
        if ($user = Auth::user()) {
            return Cart::where('user_id', $user->id)
                ->selectRaw('item_id, SUM(qty) as qty')
                ->groupBy('item_id')
                ->pluck('qty', 'item_id')
                ->map(fn ($q) => (int) $q)
                ->all();
        }

        return array_map('intval', (array) session(self::SESSION_KEY, []));
    }

    /**
     * Cart lines with live product data.
     *
     * @return Collection<int, object{item: Item, qty: int, line_total: float, available: bool, max: int}>
     */
    public function lines(): Collection
    {
        $quantities = $this->quantities();
        if (!$quantities) {
            return collect();
        }

        $items = Item::whereIn('id', array_keys($quantities))->get()->keyBy('id');

        return collect($quantities)
            ->filter(fn ($qty, $id) => $items->has($id))
            ->map(function ($qty, $id) use ($items) {
                $item = $items[$id];
                $qty = max(1, (int) $qty);

                return (object) [
                    'item' => $item,
                    'qty' => $qty,
                    'unit_price' => (float) $item->price,
                    'line_total' => round((float) $item->price * $qty, 2),
                    'available' => $item->qty > 0 && $qty <= $item->qty,
                    'max' => max(0, (int) $item->qty),
                ];
            })
            ->values();
    }

    public function count(): int
    {
        return array_sum($this->quantities());
    }

    public function totals(?Collection $lines = null): array
    {
        $lines ??= $this->lines();
        $purchasable = $lines->where('available', true);
        $subtotal = round($purchasable->sum('line_total'), 2);
        $shipping = $this->shippingFor($subtotal, $purchasable->isNotEmpty());

        return [
            'count' => (int) $lines->sum('qty'),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'discount' => 0.0,
            'total' => round($subtotal + $shipping, 2),
            'has_unavailable' => $lines->contains('available', false),
        ];
    }

    public function shippingFor(float $subtotal, bool $hasItems = true): float
    {
        if (!$hasItems) {
            return 0.0;
        }

        $threshold = config('shop.free_shipping_threshold');
        if ($threshold !== null && $subtotal >= $threshold) {
            return 0.0;
        }

        return round((float) config('shop.shipping_fee', 0), 2);
    }

    /**
     * Add an item. Returns the resulting quantity (clamped to stock).
     */
    public function add(Item $item, int $qty = 1): int
    {
        $current = $this->quantities()[$item->id] ?? 0;

        return $this->set($item, $current + max(1, $qty));
    }

    /**
     * Set an item's quantity (clamped between 1 and available stock).
     */
    public function set(Item $item, int $qty): int
    {
        $qty = max(1, min($qty, max(1, (int) $item->qty)));

        if ($user = Auth::user()) {
            DB::transaction(function () use ($user, $item, $qty) {
                // Older versions of the shop could create duplicate rows; collapse them.
                Cart::where('user_id', $user->id)->where('item_id', $item->id)->delete();
                Cart::create(['user_id' => $user->id, 'item_id' => $item->id, 'qty' => $qty]);
            });
        } else {
            $cart = (array) session(self::SESSION_KEY, []);
            $cart[$item->id] = $qty;
            session([self::SESSION_KEY => $cart]);
        }

        return $qty;
    }

    public function remove(int $itemId): void
    {
        if ($user = Auth::user()) {
            Cart::where('user_id', $user->id)->where('item_id', $itemId)->delete();

            return;
        }

        $cart = (array) session(self::SESSION_KEY, []);
        unset($cart[$itemId]);
        session([self::SESSION_KEY => $cart]);
    }

    /** Remove the given item ids for a user (used after an order is placed). */
    public function removeForUser(User $user, array $itemIds): void
    {
        Cart::where('user_id', $user->id)->whereIn('item_id', $itemIds)->delete();
    }

    /**
     * Move the visitor's session cart into the user's saved cart.
     * Quantities for the same perfume are added together, capped at stock.
     */
    public function mergeGuestCartInto(User $user): void
    {
        $guest = array_map('intval', (array) session(self::SESSION_KEY, []));
        if (!$guest) {
            return;
        }

        $items = Item::whereIn('id', array_keys($guest))->get()->keyBy('id');

        DB::transaction(function () use ($guest, $items, $user) {
            foreach ($guest as $itemId => $qty) {
                $item = $items[$itemId] ?? null;
                if (!$item) {
                    continue;
                }

                $existing = (int) Cart::where('user_id', $user->id)->where('item_id', $itemId)->sum('qty');
                $merged = max(1, min($existing + $qty, max(1, (int) $item->qty)));

                Cart::where('user_id', $user->id)->where('item_id', $itemId)->delete();
                Cart::create(['user_id' => $user->id, 'item_id' => $itemId, 'qty' => $merged]);
            }
        });

        session()->forget(self::SESSION_KEY);
    }

    public function summary(): array
    {
        $lines = $this->lines();

        return $this->totals($lines) + ['lines' => $lines->count()];
    }
}
