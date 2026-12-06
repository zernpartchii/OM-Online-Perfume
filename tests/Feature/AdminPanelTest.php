<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\CustomerOrder;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Admin back office: access control, every page renders with real data,
 * and search / filter / sort / pagination / CRUD / status changes work.
 *
 * Base migrations seed the admin (#1), Red Rose (#1, 20 in stock) and Black Rose (#2, 15 in stock).
 */
class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::find(1);
    }

    private function customer(): User
    {
        return User::create([
            'name' => 'Ana Cruz', 'email' => 'ana@example.com',
            'password' => Hash::make('secret123'), 'phone' => '09171234567',
        ]);
    }

    private function order(User $user, string $status = 'pending', array $attrs = []): Order
    {
        $order = Order::create(array_merge([
            'user_id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'phone' => '09171234567',
            'address' => '12 Mabini St', 'city' => 'Makati', 'province' => 'Metro Manila', 'postal_code' => '1200',
            'total_items' => 2, 'subtotal' => 3500, 'shipping_fee' => 0, 'total_price' => 3500,
            'payment_method' => 'COD', 'status' => $status,
        ], $attrs));
        CustomerOrder::create(['user_id' => $user->id, 'order_id' => $order->id, 'item_id' => 1, 'quantity' => 2, 'total_price' => $order->total_price]);

        return $order;
    }

    public function test_admin_pages_are_only_for_admins(): void
    {
        $pages = ['/admin/dashboard', '/admin/product', '/admin/product/create', '/admin/orders', '/admin/customer', '/admin/sales', '/admin/users', '/admin/search?q=rose', '/admin/settings', '/items/1'];

        foreach ($pages as $page) {
            $this->get($page)->assertRedirect('/login');
        }

        $customer = $this->customer();
        foreach ($pages as $page) {
            $this->actingAs($customer)->get($page)->assertRedirect();
        }

        $order = $this->order($customer);
        $this->actingAs($customer)->post('/admin/orders/' . $order->id)->assertRedirect();
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_every_admin_page_renders_with_store_data(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, 'completed');
        Contact::create(['user_id' => $customer->id, 'name' => 'Ana Cruz', 'email' => 'ana@example.com', 'phone' => '0917', 'image' => 'storage/images/x.png', 'comment' => 'Lovely scent, fast delivery.']);

        $this->actingAs($this->admin());

        $this->get('/admin/dashboard')->assertOk()
            ->assertSee('Orders by status')->assertSee($order->number)->assertSee('Lovely scent');
        $this->get('/admin/product')->assertOk()->assertSee('Red Rose')->assertSee('Black Rose');
        $this->get('/admin/product/create')->assertOk()->assertSee('Basic information');
        $this->get('/items/1')->assertOk()->assertSee('Save changes')->assertSee('Red Rose');
        $this->get('/admin/orders')->assertOk()->assertSee($order->number);
        $this->get('/admin/orders/' . $order->id)->assertOk()->assertSee('12 Mabini St')->assertSee('Red Rose');
        $this->get('/admin/customer')->assertOk()->assertSee($order->number);
        $this->get('/admin/sales')->assertOk()->assertSee('Best-selling products')->assertSee('Red Rose');
        $this->get('/admin/users')->assertOk()->assertSee('Lovely scent');
        $this->get('/admin/settings')->assertOk()->assertSee('Change password');
        $this->get('/admin/search?q=Mabini')->assertOk()->assertSee($order->number);
        $this->get('/admin/search')->assertOk();
    }

    public function test_dashboard_shows_empty_states_without_fabricated_numbers(): void
    {
        $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()
            ->assertSee('No orders yet')
            ->assertSee('No orders in the last 30 days')
            ->assertSee('no last week data to compare');
    }

    public function test_orders_filter_by_status_search_and_paginate(): void
    {
        $customer = $this->customer();
        $pending = $this->order($customer, 'pending');
        $shipped = $this->order($customer, 'shipped', ['name' => 'Ben Reyes', 'email' => 'ben@example.com']);
        $legacy = $this->order($customer, 'process');

        $this->actingAs($this->admin());

        $this->get('/admin/orders?status=shipped')->assertOk()->assertSee($shipped->number)->assertDontSee($pending->number);
        $this->get('/admin/orders?status=processed')->assertOk()->assertSee($legacy->number)->assertDontSee($shipped->number);
        $this->get('/admin/orders?q=ben@example')->assertOk()->assertSee($shipped->number)->assertDontSee($pending->number);
        $this->get('/admin/orders?q=' . $pending->number)->assertOk()->assertSee($pending->number)->assertDontSee($shipped->number);
        $this->get('/admin/orders?status=bogus&sort=nope&per_page=7')->assertOk()->assertSee($pending->number);

        foreach (range(1, 12) as $i) {
            $this->order($customer);
        }
        $this->get('/admin/orders?per_page=10')->assertOk()->assertSee('of <strong class="num">15</strong>', false);
        $this->get('/admin/orders?per_page=10&page=2')->assertOk()->assertSee('11–15', false);
    }

    public function test_admin_advances_order_status_with_post_only(): void
    {
        $order = $this->order($this->customer());
        $this->actingAs($this->admin());

        $this->get('/admin/orders/' . $order->id)->assertOk();
        $this->assertSame('pending', $order->fresh()->status, 'viewing an order never changes it');

        $this->from('/admin/orders/' . $order->id)->post('/admin/orders/' . $order->id)
            ->assertRedirect('/admin/orders/' . $order->id)->assertSessionHas('success');
        $this->assertSame('processed', $order->fresh()->status);

        foreach (['shipped', 'delivered', 'completed'] as $expected) {
            $this->post('/admin/orders/' . $order->id);
            $this->assertSame($expected, $order->fresh()->status);
        }

        $this->post('/admin/orders/' . $order->id)->assertSessionHas('fail');
        $this->assertSame('completed', $order->fresh()->status);
    }

    public function test_products_search_filter_sort_and_stock_tabs(): void
    {
        Item::find(2)->update(['qty' => 0]);
        Item::find(1)->update(['qty' => 3]);
        $this->actingAs($this->admin());

        $this->get('/admin/product?stock=out')->assertOk()->assertSee('Black Rose')->assertDontSee('Red Rose');
        $this->get('/admin/product?stock=low')->assertOk()->assertSee('Red Rose')->assertDontSee('Black Rose');
        $this->get('/admin/product?q=black')->assertOk()->assertSee('Black Rose')->assertDontSee('Red Rose');
        $this->get('/admin/product?gender=men')->assertOk()->assertSee('Black Rose')->assertDontSee('Red Rose');
        $this->get('/admin/product?q=nothing-like-this')->assertOk()->assertSee('No products match these filters');

        $html = $this->get('/admin/product?sort=price_desc')->assertOk()->getContent();
        $this->assertLessThan(strpos($html, 'Red Rose'), strpos($html, 'Black Rose'), 'Black Rose (₱1,850) is listed before Red Rose (₱1,750)');

        $this->get('/searchItems?query=rose')->assertRedirect('/admin/product?q=rose');
    }

    public function test_admin_creates_updates_and_deletes_a_product(): void
    {
        $this->actingAs($this->admin());

        $this->post('/items', ['item' => '', 'description' => '', 'qty' => -1, 'price' => 'x'])
            ->assertSessionHasErrors(['item', 'description', 'image', 'qty', 'price']);

        $this->post('/items', [
            'item' => 'Amber Night', 'description' => 'Warm amber.', 'qty' => 8, 'price' => 2100,
            'brand' => 'OM Test', 'gender' => 'unisex', 'is_featured' => '1',
            // A real 1×1 PNG (GD is not required to build it).
            'image' => UploadedFile::fake()->createWithContent('amber.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=')),
        ])->assertRedirect(route('product'))->assertSessionHas('success');

        $item = Item::where('item', 'Amber Night')->firstOrFail();
        $this->assertTrue($item->is_featured);
        $this->assertSame('unisex', $item->gender);

        $this->put('/items/' . $item->id, ['item' => 'Amber Night', 'description' => 'Warm amber.', 'qty' => 0, 'price' => 1999])
            ->assertRedirect(route('product'));
        $this->assertSame(0, $item->fresh()->qty);
        $this->assertFalse($item->fresh()->is_featured, 'unticked checkbox turns the flag off');

        $this->from('/admin/product')->delete('/items/' . $item->id)->assertRedirect('/admin/product');
        $this->assertNull(Item::find($item->id));

        File::delete(public_path($item->image));
    }

    public function test_order_items_and_feedback_search_and_delete(): void
    {
        $customer = $this->customer();
        $order = $this->order($customer, 'shipped');
        $keep = Contact::create(['user_id' => $customer->id, 'name' => 'Ana Cruz', 'email' => 'ana@example.com', 'phone' => '0917', 'image' => 'storage/images/a.png', 'comment' => 'Where is my parcel?']);
        $drop = Contact::create(['user_id' => $customer->id, 'name' => 'Zed Lim', 'email' => 'zed@example.com', 'phone' => '0918', 'image' => 'storage/images/b.png', 'comment' => 'Do you sell gift sets?']);

        $this->actingAs($this->admin());

        $this->get('/admin/customer?q=Red Rose')->assertOk()->assertSee($order->number);
        $this->get('/admin/customer?status=pending')->assertOk()->assertSee('No order items match');

        $this->get('/admin/users?q=gift')->assertOk()->assertSee('Zed Lim')->assertDontSee('Where is my parcel');
        $this->from('/admin/users')->delete('/message/' . $drop->id)->assertRedirect('/admin/users');
        $this->assertNull(Contact::find($drop->id));
        $this->assertNotNull(Contact::find($keep->id));
    }

    public function test_sales_report_excludes_pending_orders(): void
    {
        $customer = $this->customer();
        $this->order($customer, 'pending', ['total_price' => 1000]);
        $this->order($customer, 'completed', ['total_price' => 2500]);

        $response = $this->actingAs($this->admin())->get('/admin/sales')->assertOk();
        $response->assertSee('₱2,500.00', false)->assertDontSee('₱3,500.00', false);
    }

    public function test_admin_settings_update_profile(): void
    {
        $this->actingAs($this->admin())->from('/admin/settings')->put('/account/profile', [
            'name' => 'Store Admin', 'email' => 'admin@example.com', 'phone' => '0917 000 1111',
        ])->assertRedirect('/admin/settings')->assertSessionHas('success');

        $this->assertSame('Store Admin', $this->admin()->name);
        $this->get('/admin/dashboard')->assertSee('Store Admin');
    }
}
