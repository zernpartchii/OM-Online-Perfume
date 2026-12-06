<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CustomerOrder;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * The customer journey: browse → cart (as a guest) → sign in / register at
 * checkout without losing the cart → place an order → manage it.
 *
 * The base migrations seed two products: #1 Red Rose (₱1,750, 20 in stock)
 * and #2 Black Rose (₱1,850, 15 in stock), plus the admin user (#1).
 */
class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    private function customer(array $attrs = []): User
    {
        return User::create(array_merge([
            'name' => 'Ana Cruz',
            'email' => 'ana@example.com',
            'password' => Hash::make('secret123'),
            'phone' => '09171234567',
        ], $attrs));
    }

    private function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ana Cruz',
            'email' => 'ana@example.com',
            'phone' => '0917 123 4567',
            'address_line' => '12 Mabini St, Brgy. San Roque',
            'city' => 'Quezon City',
            'province' => 'Metro Manila',
            'postal_code' => '1100',
            'payment_method' => 'COD',
        ], $overrides);
    }

    /* ---------------------------------------------------------------- */
    /* Browsing                                                          */
    /* ---------------------------------------------------------------- */

    public function test_visitors_can_browse_without_an_account(): void
    {
        $this->get('/')->assertOk()->assertSee('Red Rose')->assertSee('Find the scent');
        $this->get('/shop')->assertOk()->assertSee('Red Rose')->assertSee('Black Rose');
        $this->get('/shop/1')->assertOk()->assertSee('Red Rose')->assertSee('Eau de Parfum')->assertSee('50 ml');
        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
    }

    public function test_product_page_does_not_invent_ratings_or_discounts(): void
    {
        $this->get('/shop/1')
            ->assertOk()
            ->assertSee('No reviews yet')
            ->assertDontSee('SALE UP TO')
            ->assertDontSee('Fragrance profile'); // no notes supplied for this product
    }

    public function test_catalog_filters_search_and_sorting(): void
    {
        $this->get('/shop?gender[]=women')->assertOk()->assertSee('Red Rose')->assertDontSee('Black Rose</a>', false);
        $this->get('/shop?q=Kasaruolan')->assertOk()->assertSee('Red Rose')->assertSee('1 fragrance');
        $this->get('/shop?max_price=1800')->assertOk()->assertSee('1 fragrance');

        $html = $this->get('/shop?sort=price_desc')->assertOk()->getContent();
        $this->assertLessThan(strpos($html, 'Red Rose</a>'), strpos($html, 'Black Rose</a>'));

        Item::find(2)->update(['top_notes' => 'Bergamot, Pink pepper']);
        $this->get('/shop?q=bergamot')->assertOk()->assertSee('Black Rose')->assertSee('1 fragrance');
    }

    public function test_discount_is_derived_from_supplied_original_price(): void
    {
        Item::find(1)->update(['original_price' => 2500]);

        $this->get('/shop/1')->assertOk()->assertSee('30%');
        $this->get('/shop?collection=offers')->assertOk()->assertSee('Red Rose')->assertSee('1 fragrance');
    }

    /* ---------------------------------------------------------------- */
    /* Cart                                                              */
    /* ---------------------------------------------------------------- */

    public function test_guest_cart_persists_in_session_and_updates(): void
    {
        $this->postJson('/cart', ['item_id' => 1, 'qty' => 2])
            ->assertOk()
            ->assertJsonPath('cart.count', 2)
            ->assertJsonPath('cart.subtotal', 3500);

        $this->postJson('/cart', ['item_id' => 1, 'qty' => 1])->assertJsonPath('cart.count', 3);

        $this->get('/cart')->assertOk()->assertSee('Red Rose')->assertSee('5,250.00');

        $this->patchJson('/cart/1', ['qty' => 1])->assertOk()->assertJsonPath('cart.count', 1);
        $this->deleteJson('/cart/1')->assertOk()->assertJsonPath('cart.count', 0);
        $this->assertSame(0, Cart::count(), 'guest carts are not written to the database');
    }

    public function test_cart_quantity_is_capped_at_stock_and_sold_out_items_are_refused(): void
    {
        $this->postJson('/cart', ['item_id' => 2, 'qty' => 50])->assertOk()->assertJsonPath('item_qty', 15);

        Item::find(1)->update(['qty' => 0]);
        $this->postJson('/cart', ['item_id' => 1])->assertStatus(422);
    }

    /* ---------------------------------------------------------------- */
    /* Authentication at checkout                                        */
    /* ---------------------------------------------------------------- */

    public function test_checkout_requires_an_account(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/checkout', $this->checkoutData())->assertRedirect('/login');
        $this->assertSame(0, Order::count());
    }

    public function test_signing_in_keeps_the_guest_cart_and_continues_to_checkout(): void
    {
        $user = $this->customer();
        Cart::create(['user_id' => $user->id, 'item_id' => 2, 'qty' => 1]); // saved from an earlier visit

        $this->postJson('/cart', ['item_id' => 1, 'qty' => 2]);

        $this->postJson('/loginUser', ['email' => 'ana@example.com', 'password' => 'secret123', 'redirect' => '/checkout'])
            ->assertOk()
            ->assertJsonPath('redirect', url('/checkout'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame(2, (int) Cart::where('user_id', $user->id)->where('item_id', 1)->sum('qty'));
        $this->assertSame(1, (int) Cart::where('user_id', $user->id)->where('item_id', 2)->sum('qty'));

        $this->get('/checkout')->assertOk()->assertSee('Red Rose')->assertSee('Black Rose')->assertSee('Cash on Delivery');
    }

    public function test_wrong_password_is_rejected_with_a_field_error(): void
    {
        $this->customer();

        $this->postJson('/loginUser', ['email' => 'ana@example.com', 'password' => 'nope'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
        $this->assertGuest();
    }

    public function test_registration_validates_and_keeps_the_cart(): void
    {
        $this->postJson('/cart', ['item_id' => 2, 'qty' => 1]);

        $this->postJson('/registerUser', [
            'name' => 'Ben Reyes', 'email' => 'ben@example.com', 'phone' => '09181234567',
            'password' => 'abc12345', 'password_confirmation' => 'different1',
        ])->assertStatus(422)->assertJsonValidationErrors(['password', 'terms']);

        $this->postJson('/registerUser', [
            'name' => 'Ben Reyes', 'email' => 'ben@example.com', 'phone' => '09181234567',
            'password' => 'abc12345', 'password_confirmation' => 'abc12345', 'terms' => '1', 'redirect' => '/checkout',
        ])->assertOk()->assertJsonPath('redirect', url('/checkout'));

        $user = User::where('email', 'ben@example.com')->firstOrFail();
        // MySQL stores phone as text (see migration); the SQLite test schema keeps the legacy integer column.
        $this->assertStringEndsWith('9181234567', (string) $user->phone);
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Cart::where('user_id', $user->id)->where('item_id', 2)->exists());
    }

    /* ---------------------------------------------------------------- */
    /* Placing orders                                                    */
    /* ---------------------------------------------------------------- */

    public function test_order_totals_are_computed_on_the_server(): void
    {
        config(['shop.shipping_fee' => 150]);
        $user = $this->customer();
        Cart::create(['user_id' => $user->id, 'item_id' => 1, 'qty' => 2]);
        Cart::create(['user_id' => $user->id, 'item_id' => 2, 'qty' => 1]);

        $response = $this->actingAs($user)->post('/checkout', $this->checkoutData([
            'total_payment' => 1, // ignored: the old flow trusted this
            'save_address' => '1',
        ]));

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.confirmation', $order));

        $this->assertEquals(5350, (float) $order->subtotal);
        $this->assertEquals(150, (float) $order->shipping_fee);
        $this->assertEquals(5500, (float) $order->total_price);
        $this->assertSame(3, (int) $order->total_items);
        $this->assertSame('pending', $order->status);
        $this->assertStringContainsString('Quezon City', $order->address);
        $this->assertSame(2, CustomerOrder::where('order_id', $order->id)->count());

        $this->assertSame(18, Item::find(1)->qty);
        $this->assertSame(14, Item::find(2)->qty);
        $this->assertSame(0, Cart::where('user_id', $user->id)->count());
        $this->assertSame(1, $user->addresses()->count());

        $this->get(route('checkout.confirmation', $order))->assertOk()->assertSee($order->number)->assertSee('5,500.00');
    }

    public function test_order_is_refused_when_stock_ran_out(): void
    {
        $user = $this->customer();
        Cart::create(['user_id' => $user->id, 'item_id' => 1, 'qty' => 5]);
        Item::find(1)->update(['qty' => 2]);

        $this->actingAs($user)->from('/checkout')->post('/checkout', $this->checkoutData())
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors('cart');

        $this->assertSame(0, Order::count());
        $this->assertSame(2, Item::find(1)->qty);
    }

    public function test_unsupported_payment_methods_are_rejected(): void
    {
        $user = $this->customer();
        Cart::create(['user_id' => $user->id, 'item_id' => 1, 'qty' => 1]);

        $this->actingAs($user)->post('/checkout', $this->checkoutData(['payment_method' => 'GCash']))
            ->assertSessionHasErrors('payment_method');
        $this->assertSame(0, Order::count());
    }

    /* ---------------------------------------------------------------- */
    /* Account                                                           */
    /* ---------------------------------------------------------------- */

    private function placeOrderFor(User $user, int $itemId = 1, int $qty = 1): Order
    {
        Cart::create(['user_id' => $user->id, 'item_id' => $itemId, 'qty' => $qty]);
        $this->actingAs($user)->post('/checkout', $this->checkoutData(['email' => $user->email]));

        return Order::where('user_id', $user->id)->latest('id')->firstOrFail();
    }

    public function test_customers_see_only_their_own_orders(): void
    {
        $ana = $this->customer();
        $ben = $this->customer(['email' => 'ben@example.com', 'name' => 'Ben']);
        $order = $this->placeOrderFor($ana);

        $this->actingAs($ana)->get('/account/orders')->assertOk()->assertSee($order->number);
        $this->actingAs($ana)->get(route('account.orders.show', $order))->assertOk()->assertSee('Order placed');

        $this->actingAs($ben)->get(route('account.orders.show', $order))->assertNotFound();
        $this->actingAs($ben)->post(route('cancelOrder', $order))->assertNotFound();
        $this->assertNotNull($order->fresh());
    }

    public function test_pending_orders_can_be_cancelled_and_stock_is_restored(): void
    {
        $ana = $this->customer();
        $order = $this->placeOrderFor($ana, 1, 3);
        $this->assertSame(17, Item::find(1)->qty);

        $this->actingAs($ana)->post(route('cancelOrder', $order))->assertRedirect('/account/orders');

        $this->assertNull($order->fresh());
        $this->assertSame(20, Item::find(1)->qty);
    }

    public function test_shipped_orders_cannot_be_cancelled(): void
    {
        $ana = $this->customer();
        $order = $this->placeOrderFor($ana);
        $order->update(['status' => 'shipped']);

        $this->actingAs($ana)->post(route('cancelOrder', $order))->assertSessionHas('fail');
        $this->assertNotNull($order->fresh());
    }

    public function test_reviews_require_a_delivered_order(): void
    {
        $ana = $this->customer();
        $order = $this->placeOrderFor($ana, 1);
        $review = ['rating' => 5, 'comment' => 'Soft, rosy and very wearable.'];

        $this->actingAs($ana)->post(route('reviews.store', 1), $review)->assertSessionHas('fail');

        $order->update(['status' => 'delivered']);
        $this->actingAs($ana)->post(route('reviews.store', 1), $review)->assertSessionHasNoErrors();

        $this->get('/shop/1')->assertSee('Soft, rosy and very wearable.')->assertSee('Verified purchase')->assertSee('5.0');
    }

    public function test_profile_and_password_updates(): void
    {
        $ana = $this->customer();

        $this->put('/account/profile', ['name' => 'X', 'email' => 'x@example.com', 'phone' => '09170000000'])->assertRedirect('/login');

        $this->actingAs($ana)->put('/account/profile', ['name' => 'Ana C.', 'email' => 'ana.c@example.com', 'phone' => '09170000000'])
            ->assertSessionHasNoErrors();
        $this->assertSame('ana.c@example.com', $ana->fresh()->email);

        $this->actingAs($ana)->put('/account/password', ['current_password' => 'wrong', 'password' => 'newpass123', 'password_confirmation' => 'newpass123'])
            ->assertSessionHasErrors('current_password');
        $this->actingAs($ana)->put('/account/password', ['current_password' => 'secret123', 'password' => 'newpass123', 'password_confirmation' => 'newpass123'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('newpass123', $ana->fresh()->password));
    }

    /* ---------------------------------------------------------------- */
    /* Access control                                                    */
    /* ---------------------------------------------------------------- */

    public function test_product_management_requires_an_admin(): void
    {
        $this->delete('/items/1')->assertRedirect('/login');
        $this->actingAs($this->customer())->delete('/items/1')->assertRedirect();
        $this->assertNotNull(Item::find(1));

        $admin = User::find(1);
        $this->actingAs($admin)->get('/admin/product')->assertOk()->assertSee('Red Rose');
        $this->actingAs($admin)->get('/admin/product/create')->assertOk()->assertSee('Fragrance profile');
        $this->actingAs($admin)->put('/items/1', [
            'item' => 'Red Rose', 'description' => 'Female Perfume', 'qty' => 20, 'price' => 1750,
            'fragrance_family' => 'Floral', 'heart_notes' => 'Rose, Peony', 'is_featured' => '1',
        ])->assertRedirect(route('product'));

        $item = Item::find(1);
        $this->assertSame('Floral', $item->fragrance_family);
        $this->assertTrue($item->is_featured);
        $this->assertSame('Kasaruolan', $item->brand, 'fields left untouched are kept');
        $this->get('/shop/1')->assertSee('Fragrance profile')->assertSee('Peony');
    }

    public function test_legacy_urls_redirect(): void
    {
        $this->get('/users/index')->assertRedirect('/');
        $this->get('/users/details/1')->assertRedirect('/shop/1');
        $this->get('/searchproduct?query=rose')->assertRedirect('/shop?q=rose');
    }

    public function test_catalog_accepts_single_value_filters(): void
    {
        $this->get('/shop?gender=men')->assertOk()->assertSee('Black Rose')->assertDontSee('Red Rose');
    }

    public function test_sample_products_seed_and_remove_without_touching_ordered_items(): void
    {
        $this->seed(\Database\Seeders\SampleProductsSeeder::class);
        $this->seed(\Database\Seeders\SampleProductsSeeder::class); // idempotent

        $count = count(\Database\Seeders\SampleProductsSeeder::products());
        $this->assertSame($count + 2, Item::count());

        $this->get('/shop?q=Lavande')->assertOk()->assertSee('Lavande');
        $this->get('/shop?gender=unisex')->assertOk()->assertSee('Oudesire');

        $ordered = Item::where('item', 'Good Girl')->first();
        $order = Order::create([
            'user_id' => $this->customer()->id, 'name' => 'Ana Cruz', 'email' => 'ana@example.com',
            'phone' => '09171234567', 'address' => 'Somewhere', 'payment_method' => 'cod',
            'total_items' => 1, 'total_price' => $ordered->price, 'status' => 'pending',
        ]);
        CustomerOrder::create(['user_id' => $order->user_id, 'order_id' => $order->id, 'item_id' => $ordered->id, 'quantity' => 1, 'total_price' => $ordered->price]);

        $this->artisan('shop:remove-samples', ['--force' => true])->assertSuccessful();

        $this->assertSame(3, Item::count(), 'the two original items and the ordered sample remain');
        $this->assertNotNull(Item::find($ordered->id));
        $this->assertNotNull(Item::find(1));
    }
}
