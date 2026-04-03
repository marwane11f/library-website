<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Frontend\BookController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\AuthorController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\PickYourPackController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\AuthorController as AdminAuthorController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PackController as AdminPackController;
use App\Http\Controllers\Admin\PickYourPackConfigController as AdminPickYourPackConfigController;
use App\Http\Controllers\Admin\SliderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// About & Contact pages
Route::view('/about', 'frontend.about.index')->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Legal pages
Route::view('/terms', 'frontend.legal.terms')->name('terms');
Route::view('/privacy', 'frontend.legal.privacy')->name('privacy');

// Language switching
Route::post('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar', 'fr', 'es'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('language.switch');

Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{slug}', [BookController::class, 'show'])->name('books.show');

Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/authors/{slug}', [AuthorController::class, 'show'])->name('authors.show');

Route::get('/packs', [PackController::class, 'index'])->name('packs.index');
Route::get('/packs/{slug}', [PackController::class, 'show'])->name('packs.show');

Route::get('/build-your-pack', [PickYourPackController::class, 'index'])->name('pick-your-pack.index');
Route::post('/build-your-pack/select-config', [PickYourPackController::class, 'selectConfig'])->name('pick-your-pack.select-config');
Route::post('/build-your-pack/add-book', [PickYourPackController::class, 'addBook'])->name('pick-your-pack.add-book');
Route::post('/build-your-pack/remove-book', [PickYourPackController::class, 'removeBook'])->name('pick-your-pack.remove-book');
Route::post('/build-your-pack/clear', [PickYourPackController::class, 'clearSelection'])->name('pick-your-pack.clear');
Route::post('/build-your-pack/add-to-cart', [PickYourPackController::class, 'addToCart'])->name('pick-your-pack.add-to-cart');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply-coupon');
Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon'])->name('cart.remove-coupon');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::resource('/books', AdminBookController::class)->names('admin.books');
    Route::resource('/categories', AdminCategoryController::class)->names('admin.categories');
    Route::resource('/authors', AdminAuthorController::class)->names('admin.authors');
    Route::resource('/packs', AdminPackController::class)->names('admin.packs');
    Route::get('/packs/generate-by-author/{authorId}', [AdminPackController::class, 'generateByAuthor'])->name('admin.packs.generate-by-author');
    Route::get('/authors-list', [AdminPackController::class, 'authorsList'])->name('admin.authors.list');
    Route::resource('/pick-your-pack-configs', AdminPickYourPackConfigController::class)->names('admin.pick-your-pack-configs');
    Route::delete('/pick-your-pack-configs/{id}/delete-image', [AdminPickYourPackConfigController::class, 'deleteImage'])->name('admin.pick-your-pack-configs.delete-image');
    Route::get('/slider', [SliderController::class, 'index'])->name('admin.slider.index');
    Route::post('/slider', [SliderController::class, 'store'])->name('admin.slider.store');
    Route::post('/slider/order', [SliderController::class, 'updateOrder'])->name('admin.slider.order');
    Route::patch('/slider/{slider}/toggle', [SliderController::class, 'toggleActive'])->name('admin.slider.toggle');
    Route::delete('/slider/{slider}', [SliderController::class, 'destroy'])->name('admin.slider.destroy');
    Route::resource('/orders', AdminOrderController::class)->only(['index', 'show'])->names('admin.orders');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
    Route::patch('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('admin.orders.payment-status');
    
    Route::resource('/reviews', ReviewController::class)->only(['index', 'destroy'])->names('admin.reviews');
    Route::post('/reviews/{review}/approve', [ReviewController::class, 'approve'])->name('admin.reviews.approve');
    
    Route::resource('/coupons', CouponController::class)->names('admin.coupons');
    Route::resource('/users', UserController::class)->only(['index', 'show'])->names('admin.users');
});

Route::get('/search', [BookController::class, 'index'])->name('search');
