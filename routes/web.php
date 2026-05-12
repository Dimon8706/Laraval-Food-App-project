<?php

use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Menu\FoodController;
use App\Http\Controllers\Menu\MenuController;
use App\Http\Controllers\Orders\CartController;
use App\Http\Controllers\Orders\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (Request $request, string $locale) {
    $locales = ['en', 'ru', 'kk'];
    if (! in_array($locale, $locales, true)) {
        $locale = config('app.locale');
    }

    $request->session()->put('locale', $locale);

    $referer = $request->headers->get('referer');
    return redirect($referer ?: route('home'));
})->name('lang.change');

Route::get('/', fn () => view('home'))->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

    Route::get('/register', fn () => view('auth.register'))->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
});

Route::get('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/stats', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/foods/create', [FoodController::class, 'create'])
        ->middleware('permission:manage menu')
        ->name('foods.create');
    Route::post('/foods', [FoodController::class, 'store'])
        ->middleware('permission:manage menu')
        ->name('foods.store');
    Route::get('/foods/{food}/edit', [FoodController::class, 'edit'])
        ->middleware('permission:manage menu')
        ->name('foods.edit');
    Route::patch('/foods/{food}', [FoodController::class, 'update'])
        ->middleware('permission:manage menu')
        ->name('foods.update');
    Route::get('/foods/{food}', [MenuController::class, 'show'])->name('foods.show');

    Route::get('/cart', [CartController::class, 'index'])
        ->middleware('permission:create order')
        ->name('cart.index');
    Route::post('/cart/add/{food}', [CartController::class, 'add'])
        ->middleware('permission:create order')
        ->name('cart.add');
    Route::patch('/cart/{foodId}', [CartController::class, 'update'])
        ->whereNumber('foodId')
        ->middleware('permission:create order')
        ->name('cart.update');
    Route::delete('/cart/{foodId}', [CartController::class, 'remove'])
        ->whereNumber('foodId')
        ->middleware('permission:create order')
        ->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])
        ->middleware('permission:create order')
        ->name('cart.clear');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])
        ->middleware('permission:create order')
        ->name('cart.checkout');

    Route::get('/orders/my', [OrderController::class, 'my'])->name('orders.my');
    Route::get('/orders', [OrderController::class, 'index'])
        ->middleware('permission:view orders')
        ->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->middleware('permission:update order status')
        ->name('orders.status');

    Route::get('/admin', fn () => 'Admin panel')
        ->middleware('role:admin')
        ->name('admin');

    Route::get('/users', fn () => 'Users')
        ->middleware('permission:manage users')
        ->name('users.index');

    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:manage users')
        ->name('roles.index');
});
