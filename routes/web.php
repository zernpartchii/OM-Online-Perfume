<?php

use App\Http\Controllers\ViewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [ViewController::class, 'index'])->name('index');
Route::get('/index', [ViewController::class, 'index'])->name('index');
Route::get('/login', [ViewController::class, 'login'])->name('login');
Route::get('/register', [ViewController::class, 'register'])->name('register');
Route::get('/about', [ViewController::class, 'about'])->name('about');
Route::get('/contact', [ViewController::class, 'contact'])->name('contact');
Route::get('/searchproduct', [ViewController::class, 'searchproduct'])->name('searchproduct');
Route::post('/contact/guest', [ViewController::class, 'sendMessageGuest'])->name('sendMessageGuest');

Route::post('/registerUser', [UserController::class, 'registerUser'])->name('registerUser');
Route::post('/loginUser', [UserController::class, 'loginUser'])->name('loginUser');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::group(['middleware' => 'user'], function () {
    // Users routes
    Route::get('/users/index', [UserController::class, 'index'])->name('users/index');
    Route::get('/users/cart', [ProductController::class, 'displayCart'])->name('users/cart');
    Route::get('/users/about', [UserController::class, 'about'])->name('users/about');
    Route::get('/users/purchase', [UserController::class, 'purchase'])->name('users/purchase');
    Route::get('/users/profile/{user_id}', [UserController::class, 'profile'])->name('users/profile');
    Route::get('/users/details/{id}', [UserController::class, 'details'])->name('users/details');
    Route::get('/users/contact', [UserController::class, 'contact'])->name('users/contact');
    Route::get('/users/wishlist', [ProductController::class, 'displayWishlists'])->name('users/wishlist');
    Route::get('/search', [UserController::class, 'search'])->name('search');
    Route::post('/contact-us', [UserController::class, 'sendMessage'])->name('sendMessage');
});

Route::group(['middleware' => 'admin'], function () {
    // Admin routes
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/admin/product', [AdminController::class, 'product'])->name('product');
    Route::get('/admin/customer', [AdminController::class, 'customer'])->name('customer');
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/admin/sales', [AdminController::class, 'sales'])->name('sales');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('users');
    Route::get('/searchLatestProduct', [AdminController::class, 'searchLatestProduct'])->name('searchLatestProduct');
    Route::get('/searchRecentOrder', [AdminController::class, 'searchRecentOrder'])->name('searchRecentOrder');
    Route::delete('/message/{id}', [AdminController::class, 'deleteMessage'])->name('deleteMessage');
});

Route::post('/items', [ProductController::class, 'addItem'])->name('addItem');
Route::get('/admin/product', [ProductController::class, 'displayItems'])->name('product');
Route::delete('/items/{id}', [ProductController::class, 'deleteItem'])->name('deleteItem');
Route::get('/items/{id}', [ProductController::class, 'editItem'])->name('editItem');
Route::put('/items/{id}', [ProductController::class, 'updateItem'])->name('updateItem');
Route::get('/searchItems', [ProductController::class, 'searchItems'])->name('searchItems');

Route::post('/wishlist', [ProductController::class, 'addToWishlist'])->name('wishlist');
Route::delete('/wishlists/{id}', [ProductController::class, 'destroy'])->name('wishlists.destroy');
Route::post('/cart', [ProductController::class, 'addToCart'])->name('addToCart');
Route::delete('/cart/{id}', [ProductController::class, 'deleteCartItem'])->name('deleteCartItem');

Route::put('/users/profile/{user}', [UserController::class, 'updateProfile'])->name('updateProfile');
Route::put('/users/account/{user}', [UserController::class, 'updateAccount'])->name('updateAccount');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/order_items', [OrderController::class, 'order_items'])->name('order_items');
Route::get('/users/place/{user_id}', [OrderController::class, 'displayOrderItems'])->name('place');
Route::get('/orders/{userId}', [OrderController::class, 'deleteOrder'])->name('delete_order');
Route::get('/admin/orders/{id}', [OrderController::class, 'editOrder'])->name('editOrder');

Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('place_order');
Route::get('/place-order/{item_id}', [OrderController::class, 'buyAgain'])->name('buyAgain');
Route::get('/cancel-order/{item_id}', [OrderController::class, 'cancelOrder'])->name('cancelOrder');
