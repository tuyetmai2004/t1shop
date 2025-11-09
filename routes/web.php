<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

// AI test
use App\Http\Controllers\AiTestController;

// Public Controllers
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ContactController;

// Reviews
use App\Http\Controllers\ReviewController;

// Payment Controllers
use App\Http\Controllers\Payment\MomoController;
use App\Http\Controllers\Payment\PayPalController;

// Profile
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;

// Admin
use App\Http\Controllers\Admin\AdminController as AdminDash;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\OrderController as AdminOrder;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CouponController as AdminCoupon;

/*
|--------------------------------------------------------------------------
| Static assets / Health
|--------------------------------------------------------------------------
*/
Route::get('/favicon.ico', fn () => response('', 204));
Route::get('/favicon-32x32.png', fn () => response('', 204));
Route::get('/health', fn () => response('OK', 200));

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', [ProductController::class, 'home'])->name('home');

/*
|--------------------------------------------------------------------------
| Products (list + detail) - slug
|--------------------------------------------------------------------------
*/
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/',               [ProductController::class, 'index'])->name('index');
    Route::get('/search',         [ProductController::class, 'search'])->name('search');
    Route::get('/sale',           [ProductController::class, 'sale'])->name('sale');
    Route::get('/{product:slug}', [ProductController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Categories - slug
|--------------------------------------------------------------------------
*/
Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/',                [CategoryController::class, 'index'])->name('index');
    Route::get('/{category:slug}', [CategoryController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Players - slug
|--------------------------------------------------------------------------
*/
Route::prefix('players')->name('players.')->group(function () {
    Route::get('/',              [PlayerController::class, 'index'])->name('index');
    Route::get('/{player:slug}', [PlayerController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/',                         [CartController::class, 'index'])->name('index');
    Route::post('/add',                     [CartController::class, 'add'])->name('add');
    Route::post('/add/{product:slug}',      [CartController::class, 'add'])->name('add.product');
    Route::patch('/update/{product:slug}',  [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{product:slug}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear',                 [CartController::class, 'clear'])->name('clear');

    Route::get('/totals',           [CartController::class, 'totals'])->name('totals');
    Route::post('/apply-coupon',    [CartController::class, 'applyCoupon'])->name('applyCoupon');
    Route::delete('/remove-coupon', [CartController::class, 'removeCoupon'])->name('removeCoupon');
});

/*
|--------------------------------------------------------------------------
| Contact
|--------------------------------------------------------------------------
*/
Route::get('/contact',  [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('contact.store');

Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| Payments (public callbacks + PayPal JS endpoints)
|--------------------------------------------------------------------------
*/
// MoMo callbacks
Route::post('/payment/momo/ipn',   [MomoController::class, 'ipn'])->name('momo.ipn');
Route::get('/payment/momo/return', [MomoController::class, 'return'])->name('momo.return');

// PayPal callbacks
Route::get('/payment/paypal/return', [PayPalController::class, 'return'])->name('paypal.return');
Route::get('/payment/paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');

// PayPal JS endpoints (public)
Route::post('/payment/paypal/create',  [PayPalController::class, 'create'])->name('paypal.create');
Route::post('/payment/paypal/capture', [PayPalController::class, 'capture'])->name('paypal.capture');

/*
|--------------------------------------------------------------------------
| Nhóm phải đăng nhập
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Nút "Thanh toán MoMo" trong checkout
    Route::post('/payment/momo/pay', [MomoController::class, 'pay'])->name('momo.pay');

    // PayPal test (local demo)
    Route::get('/payment/paypal/test', function () {
        return app(PayPalController::class)->create(request());
    })->name('paypal.test');

    // Checkout + Orders
    Route::get('/checkout',        [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/place', [OrderController::class, 'placeCod'])->name('checkout.place');

    Route::get('/orders',                  [OrderController::class, 'myOrders'])->name('orders.mine');
    Route::get('/orders/{order}',          [OrderController::class, 'show'])->whereNumber('order')->name('orders.show');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->whereNumber('order')->name('orders.cancel');

    Route::get('/account/orders', fn () => redirect()->route('orders.mine'))->name('orders.index');

    // Profile
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Reviews (auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::prefix('products')->name('products.')->group(function () {
        Route::post('{product:slug}/reviews', [ReviewController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('reviews.store');
    });

    Route::patch('/reviews/{review}', [ReviewController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('reviews.update');

    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy');
});

/*
|--------------------------------------------------------------------------
| Dashboard redirect (auth + verified)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    /** @var User|null $user */
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('home');
    }

    $isAdmin = method_exists($user, 'isAdmin')
        ? $user->isAdmin()
        : (bool)($user->is_admin ?? false);

    return $isAdmin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin (auth + admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDash::class, 'index'])->name('dashboard');

    Route::resource('products',   AdminProduct::class);
    Route::resource('orders',     AdminOrder::class)->only(['index', 'show', 'update']);
    Route::resource('users',      AdminUser::class)->only(['index', 'update', 'destroy']);
    Route::resource('categories', AdminCategory::class);
    Route::resource('coupons',    AdminCoupon::class)->only(['index', 'show', 'create', 'store']);

    Route::delete('categories/bulk-destroy', [AdminCategory::class, 'bulkDestroy'])
        ->name('categories.bulk-destroy');

    Route::get('contacts',      [ContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{id}', [ContactController::class, 'show'])->whereNumber('id')->name('contacts.show');

    Route::prefix('analytics')->group(function () {
        Route::get('/summary',         [AnalyticsController::class, 'summary'])->name('analytics.summary');
        Route::get('/revenue/month',   [AnalyticsController::class, 'revenueByMonth'])->name('analytics.revenue.month');
        Route::get('/revenue/quarter', [AnalyticsController::class, 'revenueByQuarter'])->name('analytics.revenue.quarter');
        Route::get('/bestsellers',     [AnalyticsController::class, 'bestSellers'])->name('analytics.bestsellers');
    });
});

/*
|--------------------------------------------------------------------------
| Google OAuth
|--------------------------------------------------------------------------
*/
Route::prefix('auth/google')->name('google.')->group(function () {
    Route::get('/redirect', [GoogleController::class, 'redirect'])->name('redirect');
    Route::get('/callback', [GoogleController::class, 'callback'])->name('callback');
});

/*
|--------------------------------------------------------------------------
| Debug (local only)
|--------------------------------------------------------------------------
*/
if (app()->environment('local')) {
    Route::get('/debug/google', fn () => dd(config('services.google'), env('GOOGLE_REDIRECT_URI')))
        ->name('debug.google');

    // Test Gemini AI

Route::get('/ai', [AiTestController::class, 'index'])->name('ai.index');
Route::post('/ai', [AiTestController::class, 'generate'])->name('ai.generate');
}

/*
|--------------------------------------------------------------------------
| Auth scaffolding
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Fallback 404
|--------------------------------------------------------------------------
*/
Route::fallback(fn () => abort(404));
