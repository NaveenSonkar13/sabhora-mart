
<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    $products = config('products');
    return view('welcome', compact('products'));
});

Route::get('/cart', function () {
    $products = config('products');
    return view('cart', compact('products'));
})->name('cart');

Route::get('/wishlist', function () {
    $products = config('products');
    return view('wishlist', compact('products'));
})->name('wishlist');

Route::get('/products/{slug}', function ($slug) {
    $products = collect(config('products'));
    $product = $products->firstWhere('slug', $slug);
    abort_if(!$product, 404);
    return view('products.show', compact('product'));
})->name('products.show');

Route::get('/checkout', function () {
    $products = config('products');
    return view('checkout', compact('products'));
})->name('checkout');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

Route::post('/checkout/razorpay/verify', [CheckoutController::class, 'verifyRazorpayPayment'])
    ->name('checkout.razorpay.verify');   

Route::post('/checkout/razorpay/failure', [CheckoutController::class, 'recordRazorpayFailure'])
    ->name('checkout.razorpay.failure');

Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])
    ->name('checkout.success');


    

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::middleware('admin')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
    });
});
