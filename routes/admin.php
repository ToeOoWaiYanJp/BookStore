<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubadminController;
use App\Http\Controllers\Admin\UserController;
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

        //Book Page

        Route::resource('/book', BookController::class)->except('show');

        Route::get('/book/{book}/id',[BookController::class, 'viewPDF'])->name('book.pdf');

        Route::get('/book/getCategories',[BookController::class, 'getCategories']);

        //Author Page

        Route::resource('/author',AuthorController::class)->except(['create','show']);

        //User Page

        Route::get('/user',[UserController::class, 'index'])->name('user.index');

        Route::patch('/user/{user}/ban',[UserController::class, 'ban'])->name('user.ban');

        //Subadmin Page

        Route::resource('/subadmin',SubadminController::class)->parameters(['subadmin' => 'admin']);

        //Category Page

        Route::resource('/category',CategoryController::class);
    });

});
