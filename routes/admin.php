<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->prefix('admin')->group(function() {

    //Login

    Route::middleware('guestAdmin')->group(function() {

        Route::get('/login',[AuthController::class, 'login'])->name('login');

        Route::post('/login',[AuthController::class, 'authenticate'])->name('authenticate');

    });
    
    Route::middleware('admin')->group(function() {
        Route::get('/logout',[AuthController::class, 'logout'])->name('logout');

        Route::get('/',function() {
            return view('Admin.index');
        })->name('index');

        Route::resource('/book', BookController::class);

        Route::get('/book/{book}/id',[BookController::class, 'viewPDF'])->name('book.pdf');
    });

});
