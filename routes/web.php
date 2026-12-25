<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\VendorProductController;
use App\Http\Controllers\VendorOrderController;
use App\Http\Controllers\AdminController;





/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get(
    '/toko/{store}',
    [HomeController::class, 'storeDetail']
)
    ->name('stores.show');

Route::get(
    '/produk/{product}',
    [HomeController::class, 'productDetail']
)
    ->name('products.show');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        if (auth()->user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role == 'vendor') {
            return redirect()->route('vendor.dashboard');
        }

        return redirect()->route('customer.dashboard');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/products/{product}/review',
        [ReviewController::class, 'store']
    )
        ->name('products.review');

    // CART
    Route::get(
        '/cart',
        [CartController::class, 'index']
    )
        ->name('cart.index');

    Route::post(
        '/cart/add/{id}',
        [CartController::class, 'add']
    )
        ->name('cart.add');

    Route::delete(
        '/cart/delete/{id}',
        [CartController::class, 'delete']
    )
        ->name('cart.delete');

    // CHECKOUT
    Route::get(
        '/checkout',
        [CheckoutController::class, 'index']
    )
        ->name('checkout.index');

    Route::post(
        '/checkout',
        [CheckoutController::class, 'store']
    )
        ->name('checkout.store');

    // ORDER
    Route::get(
        '/orders',
        [OrderController::class, 'index']
    )
        ->name('orders.index');

    Route::get(
        '/orders/{order}',
        [OrderController::class, 'show']
    )
        ->name('orders.show');

    // WISHLIST
    Route::get(
        '/wishlist',
        [WishlistController::class, 'index']
    )
        ->name('wishlist.index');

    Route::post(
        '/wishlist/add/{id}',
        [WishlistController::class, 'add']
    )
        ->name('wishlist.add');

    Route::delete(
        '/wishlist/delete/{id}',
        [WishlistController::class, 'delete']
    )
        ->name('wishlist.delete');
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/dashboard',
            [AdminController::class, 'dashboard']
        )->name('dashboard');


        /*
    |--------------------------------------------------------------------------
    | VENDOR
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/vendors',
            [AdminController::class, 'vendors']
        )->name('vendors');

        Route::delete(
            '/vendors/{user}',
            [AdminController::class, 'deleteVendor']
        )->name('vendors.delete');


        /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/customers',
            [AdminController::class, 'customers']
        )->name('customers');

        Route::delete(
            '/customers/{user}',
            [AdminController::class, 'deleteCustomer']
        )->name('customers.delete');


        /*
    |--------------------------------------------------------------------------
    | PRODUCT
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/products',
            [AdminController::class, 'products']
        )->name('products');

        Route::put(
            '/products/{product}/status',
            [AdminController::class, 'productStatus']
        )->name('products.status');

        Route::delete(
            '/products/{product}',
            [AdminController::class, 'deleteProduct']
        )->name('products.delete');


        /*
    |--------------------------------------------------------------------------
    | ORDER
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/orders',
            [AdminController::class, 'orders']
        )->name('orders');


        /*
    |--------------------------------------------------------------------------
    | CATEGORY
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/categories',
            [AdminController::class, 'categories']
        )->name('categories');

        Route::post(
            '/categories',
            [AdminController::class, 'storeCategory']
        )->name('categories.store');

        Route::put(
            '/categories/{category}',
            [AdminController::class, 'updateCategory']
        )->name('categories.update');

        Route::delete(
            '/categories/{category}',
            [AdminController::class, 'deleteCategory']
        )->name('categories.delete');


        /*
    |--------------------------------------------------------------------------
    | REVIEW
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/reviews',
            [AdminController::class, 'reviews']
        )->name('reviews');

        Route::delete(
            '/reviews/{review}',
            [AdminController::class, 'deleteReview']
        )->name('reviews.delete');
    });

/*
|--------------------------------------------------------------------------
| VENDOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:vendor'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {

        // DASHBOARD
        Route::get(
            '/dashboard',
            [VendorProductController::class, 'dashboard']
        )
            ->name('dashboard');

        // REVIEW
        Route::get(
            '/reviews',
            [VendorProductController::class, 'reviews']
        )
            ->name('reviews');

        Route::post(
            '/reviews/{review}/reply',
            [VendorProductController::class, 'replyReview']
        )
            ->name('reviews.reply');

        // ORDER
        Route::get(
            '/orders',
            [VendorProductController::class, 'orders']
        )
            ->name('orders.index');

        Route::post(
            '/orders/{order}/process',
            [VendorProductController::class, 'processOrder']
        )
            ->name('orders.process');

        Route::post(
            '/orders/{order}/shipped',
            [VendorProductController::class, 'shippedOrder']
        )
            ->name('orders.shipped');

        // STORE
        Route::get(
            '/toko/buat',
            [VendorProductController::class, 'createStore']
        )
            ->name('store.create');

        Route::post(
            '/toko/buat',
            [VendorProductController::class, 'storeStore']
        )
            ->name('store.store');

        Route::get(
            '/toko/edit',
            [VendorProductController::class, 'editStore']
        )
            ->name('store.edit');

        Route::put(
            '/toko/update',
            [VendorProductController::class, 'updateStore']
        )
            ->name('store.update');

        // PRODUCT
        Route::get(
            '/produk/buat',
            [VendorProductController::class, 'create']
        )
            ->name('products.create');

        Route::post(
            '/produk',
            [VendorProductController::class, 'store']
        )
            ->name('products.store');

        Route::get(
            '/produk/{product}/edit',
            [VendorProductController::class, 'edit']
        )
            ->name('products.edit');

        Route::put(
            '/produk/{product}',
            [VendorProductController::class, 'update']
        )
            ->name('products.update');

        Route::delete(
            '/produk/{product}',
            [VendorProductController::class, 'destroy']
        )
            ->name('products.destroy');
    });


/*
|--------------------------------------------------------------------------
| CUSTOMER DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('customer.dashboard');
        })->name('dashboard');
    });


require __DIR__ . '/auth.php';