<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChartController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SubadminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->prefix('admin')->group(function () {

    //Login

    Route::middleware('guestAdmin')->group(function () {

        Route::get('/login', [AuthController::class, 'login'])->name('login');

        Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
    });

    Route::middleware(['admin'])->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('index');

        //Book Page

        Route::resource('/book', BookController::class)->except('show');

        Route::get('/book/{book}/id', [BookController::class, 'viewPDF'])->name('book.pdf');

        Route::get('/book/getCategories', [BookController::class, 'getCategories']);

        //Author Page

        Route::resource('/author', AuthorController::class)->except(['create', 'show']);

        //User Page

        Route::get('/user', [UserController::class, 'index'])->name('user.index');

        Route::patch('/user/{user}/ban', [UserController::class, 'ban'])->name('user.ban');


        //Subadmin Page
        Route::resource('/subadmin', SubadminController::class)->parameters(['subadmin' => 'admin']);

        Route::patch('/subadmin/{admin}/email', [SubadminController::class, 'updateEmail'])->name('subadmin.update.email');

        Route::middleware(['role:root'])->group(function () {

            Route::post('/subadmin/{admin}/edit-subadmin/update', [SubadminController::class, 'updateSubadmin'])->name('subadmin.edit-subadmin.update');

            Route::post('/subadmin/{admin}/ban', [SubadminController::class, 'ban'])->name('subadmin.ban');

            Route::get('/subadmin/{admin}/edit-subadmin', [SubadminController::class, 'editSubadmin'])->name('subadmin.edit-subadmin');
        });


        //Category Page

        Route::resource('/category', CategoryController::class);

        //Orders

        Route::get('/orders', [OrderController::class, 'index'])->name('order.index');

        Route::get('/order/{order}/details', [OrderController::class, 'getOrderDetails'])->name('order.details');

        Route::post('/order/{order}/update-status', [OrderController::class, 'updateStatus'])->name('order.status.update');

        Route::post('/order/{order}/delete', [OrderController::class, 'delete'])->name('order.delete');

        //Charts (Not authorized yet)

        Route::get('/users/chart', [ChartController::class, 'userChart'])->name('user.chart');

        Route::get('/orders/chart', [ChartController::class, 'orderChart'])->name('order.chart');

        Route::get('/books-sold/chart', [ChartController::class, 'booksSoldChart'])->name('books-sold.chart');

        Route::get('/reviews/chart', [ChartController::class, 'reviewChart'])->name('review.chart');

        //Coupons

        Route::get('/coupons', [CouponController::class, 'index'])->name('coupon.index');

        Route::get('/coupons/delete', [CouponController::class, 'destroy'])->name('coupon.destroy');

        Route::post('/coupons/store', [CouponController::class, 'store'])->name('coupon.store');
    });
});
