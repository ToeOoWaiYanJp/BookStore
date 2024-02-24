<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\AuthorController;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ReviewController;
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

Route::name('user.')->middleware('updateOnlineStatus')->group(function () {

    //Login

    Route::middleware('guest')->group(function () {

        Route::get('/login', [AuthController::class, 'login'])->name('login');

        Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');

        Route::get('/register', [AuthController::class, 'register'])->name('register');

        Route::post('/register', [AuthController::class, 'create'])->name('create');
    });

    Route::get('/', [DashboardController::class, 'index'])->name('index');

    //Book 

    Route::name('book.')->prefix('book')->group(function () {
        Route::get('/', [UserBookController::class, 'index'])->name('index');

        Route::get('/{book}', [UserBookController::class, 'show'])->name('show');
    });

    //Authors 

    Route::name('author.')->prefix('author')->group(function() {
        Route::get('/',[AuthorController::class, 'index'])->name('index');

        Route::get('/{author}',[AuthorController::class, 'show'])->name('show');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

        //Profile

        Route::resource('/profile', ProfileController::class)->parameters(['profile' => 'user'])->only(['show', 'edit', 'update']);

        Route::patch('/profile/image/{user}', [ProfileController::class, 'updateImage'])->name('profile.image');

        Route::patch('/profile/password/{user}', [ProfileController::class, 'updatePassword'])->name('profile.password');


        //Review

        Route::name('review.')->prefix('review')->group(function () {
            Route::post('/store', [ReviewController::class, 'store'])->name('store');
        });
    });
});
