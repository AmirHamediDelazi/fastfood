<?php

use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\CommentController;
use App\Http\Controllers\admin\CouponController;
use App\Http\Controllers\admin\PostController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\TagController;
use App\Http\Controllers\site\CartController;
use App\Http\Controllers\site\PaymentController;
use App\Http\Controllers\site\SiteController;
use App\Http\Controllers\site\WishlistController;
use App\Http\Middleware\AuthCheck;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/panel/')->name('admin.')->group(function () {
    Route::view('/', 'admin.master')->name('master');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('posts', PostController::class);
    Route::resource('comments', CommentController::class);
    Route::resource('coupons', CouponController::class);
    Route::get('comments/{comment}/state', [CommentController::class, 'state'])->name('comments.state');
    Route::resource('tags', TagController::class);
});

Route::view('/', 'site.index')->name('siteHome');
Route::get('/menu/{category?}', [SiteController::class, 'menu'])->name('menu');
Route::get('/shop/{category?}', [SiteController::class, 'shop'])->name('shop');
Route::get('/product/{product}', [SiteController::class, 'showProduct'])->name('showProduct');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/{post}', [SiteController::class, 'blogDetails'])->name('blogDetails');
Route::get('/logout', function () {
    auth()->logout();
    return redirect()->route('login');
});

Route::post('/site/comments', [SiteController::class, 'commentStore'])->name('site.comments.store');
Route::get('/addToWishlist/{product}', [WishlistController::class, 'add'])->name('site.addToWishlist');
Route::get('/removeFromWishlist/{product}', [WishlistController::class, 'remove'])->name('site.removeFromWishlist');
Route::get('/addToCart/{product}', [CartController::class, 'add'])->name('site.addToCart');
Route::get('/cart', [CartController::class, 'cart'])->name('site.cart');
Route::put('/cart/update', [CartController::class, 'update'])->name('site.cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('site.cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('site.cart.clear');
Route::post('/coupon/check', [SiteController::class, 'couponCheck'])->name('site.coupon.check');
Route::get('/checkout', [SiteController::class, 'checkout'])->name('site.checkout')->middleware(AuthCheck::class);
Route::post('/payment', [PaymentController::class, 'payment'])->name('site.payment');
Route::get('/payment-verify', [PaymentController::class, 'paymentVerify'])->name('site.payment.verify');
