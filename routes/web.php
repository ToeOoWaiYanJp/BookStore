<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\AuthorController;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\GiftCardController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\WishListController;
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

Route::name('user.')->middleware(['updateOnlineStatus', 'verifyEmail'])->group(function () {

    //Login And Register (Only for unauthorized users)

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'login'])->name('login');

        Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');

        Route::get('/register', [AuthController::class, 'register'])->name('register');

        Route::post('/register', [AuthController::class, 'create'])->name('create');
    });

    Route::get('/', [DashboardController::class, 'index'])->name('index');

    //Cart

    Route::name('cart.')->prefix('cart')->group(function () {
        Route::get('book/{book}', [CartController::class, 'addBookToCart'])->name('store');

        Route::get('/', [CartController::class, 'index'])->name('index');

        Route::post('/update-quantity', [CartController::class, 'update'])->name('update');

        Route::get('/destroy', [CartController::class, 'destroy'])->name('destroy');

        Route::get('/item/destroy', [CartController::class, 'destroy_item'])->name('item.destroy');

        Route::get('/checkout/success', [CartController::class, 'success'])->name('checkout.success');

        Route::get('/checkout/cancel', [CartController::class, 'cancel'])->name('checkout.cancel');

        Route::get('/create-coupon', [CartController::class, 'tempCoupon'])->name('coupon.store');

        Route::get('/checkout-details', [CartController::class, 'checkoutIndex'])->name('checkout.detail');
    });

    //Get Banner Details

    Route::post('/getBanner', [GiftCardController::class, 'getBanner'])->withoutMiddleware('verifyEmail');

    //Book 

    Route::name('book.')->prefix('book')->group(function () {
        Route::get('/', [UserBookController::class, 'index'])->name('index');

        Route::get('/{book}', [UserBookController::class, 'show'])->name('show');

        Route::get('/{book}/pdf', [UserBookController::class, 'samplePDF'])->name('show.pdf');

        Route::get('/{book}/pdfDownload', [UserBookController::class, 'downloadPdf'])->middleware('auth')->name('download.pdf');
    });

    //Authors 

    Route::name('author.')->prefix('author')->group(function () {
        Route::get('/', [AuthorController::class, 'index'])->name('index');

        Route::get('/{author}', [AuthorController::class, 'show'])->name('show');
    });

    //About Us

    Route::name('aboutus.')->prefix('about-us')->group(function () {
        Route::get('/', function () {
            return view('User.About.index');
        })->name('index');
    });

    //Only for login users

    Route::middleware(['auth'])->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->withoutMiddleware('verifyEmail')->name('logout');

        //Profile

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

        Route::get('/profile-edit', [ProfileController::class, 'edit'])->name('profile.edit');

        Route::patch('/profile-update', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/myBooks', [ProfileController::class, 'myBooks'])->name('profile.mybooks');

        Route::patch('/profile/image/{user}', [ProfileController::class, 'updateImage'])->name('profile.image');

        Route::patch('/profile/password/{user}', [ProfileController::class, 'updatePassword'])->name('profile.password');

        //GiftCard

        Route::name('giftcard.')->prefix('gift-card')->group(function () {
            Route::get('/', [GiftCardController::class, 'index'])->name('index');

            Route::post('/gift-card', [GiftCardController::class, 'addGiftCardToCart'])->name('store');
        });


        //Review

        Route::name('review.')->prefix('review')->group(function () {
            Route::post('/store', [ReviewController::class, 'store'])->name('store');
        });

        //WishList

        Route::name('wishlist.')->prefix('wishlist')->group(function () {
            Route::get('/', [WishListController::class, 'index'])->name('index');

            Route::get('/toggle/{book}', [WishListController::class, 'toggleWishList'])->name('add');

            Route::get('/remove/{book}', [WishListController::class, 'remove'])->name('remove');
        });

        //Orders

        Route::get('/order/history', [ProfileController::class, 'getOrders'])->name('order.completed');

        Route::get('/order/{order}/details',[ProfileController::class, 'getOrderDetails'])->name('order.details');

        //Verify Email

        Route::get('/verify-email', [AuthController::class, 'verifyEmailIndex'])->withoutMiddleware('verifyEmail')->name('email.verify.index');

        Route::get('/verify-email/generate', [AuthController::class, 'generateURL'])->withoutMiddleware('verifyEmail')->name('email.url.generate');

        Route::get('/verify-email/{user}', [AuthController::class, 'verifyEmail'])->withoutMiddleware('verifyEmail')->name('email.verify');

        Route::get('/verified-email', [AuthController::class, 'verifiedEmail'])->name('email.verified');

        //Notification 

        Route::get('/notifications',[NotificationController::class, 'index'])->name('notifications.index');

        Route::get('/notifications/get',[NotificationController::class, 'getNotification'])->name('notifications.get');
    });
});
