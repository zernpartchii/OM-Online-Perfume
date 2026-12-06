<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storefront — open to everyone
|--------------------------------------------------------------------------
| Visitors can browse, read product details and build a cart without an
| account. Signing in is only required at checkout.
*/

Route::get('/', [ShopController::class, 'home'])->name('index');
Route::redirect('/index', '/');
Route::get('/shop', [ShopController::class, 'catalog'])->name('shop.catalog');
Route::get('/shop/{item}', [ShopController::class, 'show'])->name('shop.product');
Route::get('/about', [ShopController::class, 'about'])->name('about');
Route::get('/contact', [ShopController::class, 'contact'])->name('contact');
Route::post('/contact/guest', [ViewController::class, 'sendMessageGuest'])->name('sendMessageGuest');
Route::post('/newsletter', [ShopController::class, 'subscribe'])->middleware('throttle:10,1')->name('newsletter.subscribe');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/summary', [CartController::class, 'summary'])->name('cart.summary');
Route::post('/cart', [CartController::class, 'store'])->name('addToCart');
Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{itemId}', [CartController::class, 'destroy'])->whereNumber('itemId')->name('deleteCartItem');

/*
| Authentication
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/loginUser', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('loginUser');
Route::post('/registerUser', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('registerUser');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

/*
| Legacy URLs from the previous storefront — kept so old links still work.
*/
Route::get('/searchproduct', [ShopController::class, 'legacySearch'])->name('searchproduct');
Route::get('/search', [ShopController::class, 'legacySearch'])->name('search');
Route::redirect('/users/index', '/')->name('users/index');
Route::redirect('/users/about', '/about')->name('users/about');
Route::redirect('/users/contact', '/contact')->name('users/contact');
Route::redirect('/users/cart', '/cart')->name('users/cart');
Route::get('/users/details/{item}', fn (\App\Models\Item $item) => redirect()->route('shop.product', $item))->name('users/details');

/*
|--------------------------------------------------------------------------
| Signed-in customers
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'user'], function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'place'])->name('checkout.place');
    Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

    Route::get('/account', [AccountController::class, 'dashboard'])->name('account.dashboard');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{order}', [AccountController::class, 'showOrder'])->name('account.orders.show');
    Route::post('/account/orders/{order}/cancel', [AccountController::class, 'cancelOrder'])->name('cancelOrder');
    Route::post('/account/orders/{order}/reorder', [AccountController::class, 'reorder'])->name('buyAgain');
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('updateProfile');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('updateAccount');
    Route::get('/account/addresses', [AccountController::class, 'addresses'])->name('account.addresses');
    Route::post('/account/addresses', [AccountController::class, 'storeAddress'])->name('account.addresses.store');
    Route::put('/account/addresses/{address}', [AccountController::class, 'updateAddress'])->name('account.addresses.update');
    Route::post('/account/addresses/{address}/default', [AccountController::class, 'defaultAddress'])->name('account.addresses.default');
    Route::delete('/account/addresses/{address}', [AccountController::class, 'destroyAddress'])->name('account.addresses.destroy');

    Route::post('/shop/{item}/reviews', [AccountController::class, 'storeReview'])->name('reviews.store');

    Route::get('/users/wishlist', [ProductController::class, 'displayWishlists'])->name('users/wishlist');
    Route::post('/wishlist', [ProductController::class, 'addToWishlist'])->name('wishlist');
    Route::delete('/wishlists/{id}', [ProductController::class, 'destroy'])->name('wishlists.destroy');

    Route::post('/contact-us', [UserController::class, 'sendMessage'])->name('sendMessage');

    // Legacy customer URLs
    Route::redirect('/users/purchase', '/account/orders')->name('users/purchase');
    Route::get('/users/profile/{user_id?}', fn () => redirect()->route('account.profile'))->name('users/profile');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'admin'], function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/admin/customer', [AdminController::class, 'customer'])->name('customer');
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/admin/sales', [AdminController::class, 'sales'])->name('sales');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('users');
    Route::get('/admin/search', [AdminController::class, 'search'])->name('admin.search');
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::get('/searchLatestProduct', [AdminController::class, 'searchLatestProduct'])->name('searchLatestProduct');
    Route::get('/searchRecentOrder', [AdminController::class, 'searchRecentOrder'])->name('searchRecentOrder');
    Route::delete('/message/{id}', [AdminController::class, 'deleteMessage'])->name('deleteMessage');

    // Product management (previously reachable without signing in)
    Route::get('/admin/product', [ProductController::class, 'displayItems'])->name('product');
    Route::get('/admin/product/create', [ProductController::class, 'createItem'])->name('admin.products.create');
    Route::post('/items', [ProductController::class, 'addItem'])->name('addItem');
    Route::get('/items/{id}', [ProductController::class, 'editItem'])->name('editItem');
    Route::put('/items/{id}', [ProductController::class, 'updateItem'])->name('updateItem');
    Route::delete('/items/{id}', [ProductController::class, 'deleteItem'])->name('deleteItem');
    Route::get('/searchItems', [ProductController::class, 'searchItems'])->name('searchItems');

    // Order details; advancing the status changes data, so it is a POST (with CSRF), not a link.
    Route::get('/admin/orders/{id}', [AdminController::class, 'showOrder'])->whereNumber('id')->name('admin.orders.show');
    Route::post('/admin/orders/{id}', [OrderController::class, 'editOrder'])->whereNumber('id')->name('editOrder');
});
