<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Models\Product;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserOrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('frontend.home');
})->name('home');

Route::get('/admin', function () {
    return view('admin.index');
})->name('admin.index')->middleware('admin');

Route::middleware('admin')->group(function () {
Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
Route::put('/admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');
Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');

Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');

Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');

Route::patch('/admin/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggleStatus');

Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');

Route::patch('/admin/orders/{order}/next-status', [OrderController::class, 'nextStatus'])->name('admin.orders.nextStatus');

Route::get('/admin/orders/{order}/invoice', [OrderController::class, 'invoice'])
    ->name('admin.orders.invoice');
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/urunler', function () {
    $products = Product::where('is_active', true)->get();

    return view('frontend.products', compact('products'));
})->name('frontend.products');

Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [CheckoutController::class, 'create'])
    ->name('checkout.create')
    ->middleware('auth');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store')
    ->middleware('auth');

Route::get('/checkout/success', [CheckoutController::class, 'success'])
    ->name('checkout.success')
    ->middleware('auth');

    Route::get('/siparislerim', [UserOrderController::class, 'index'])
    ->name('my.orders')
    ->middleware('auth');

Route::patch('/siparislerim/{order}/teslim-aldim', [UserOrderController::class, 'markAsDelivered'])
    ->name('my.orders.delivered')
    ->middleware('auth');

   Route::get('/cikis', function (Request $request) {
    Auth::logout();

    return redirect()->route('home');
})->name('logout.get');

Route::get('/profilim', [ProfileController::class, 'edit'])
    ->name('profile.edit')
    ->middleware('auth');

Route::put('/profilim', [ProfileController::class, 'update'])
    ->name('profile.update')
    ->middleware('auth');

Route::patch('/profilim/pasif', [ProfileController::class, 'deactivate'])
    ->name('profile.deactivate')
    ->middleware('auth');

    Route::patch('/siparislerim/{order}/iptal', [UserOrderController::class, 'cancel'])
    ->name('my.orders.cancel')
    ->middleware('auth');

    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');

Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::get('/hakkimizda', function () {
    return view('frontend.hakkimizda');
})->name('frontend.about');

Route::get('/misyon', function () {
    return view('frontend.misyon');
})->name('frontend.mission');

Route::get('/iletisim', function () {
    return view('frontend.iletisim');
})->name('frontend.contact');

Route::get('/birimlerimiz', function () {
    return view('frontend.birimlerimiz');
})->name('frontend.branches');

