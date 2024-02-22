<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\ProfileController;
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

Route::name('user.')->middleware('updateOnlineStatus')->group(function() {

    //Login

    Route::middleware('guest')->group(function() {

        Route::get('/login',[AuthController::class,'login'])->name('login');

        Route::post('/login',[AuthController::class, 'authenticate'])->name('authenticate');

        Route::get('/register',[AuthController::class,'register'])->name('register');

        Route::post('/register',[AuthController::class, 'create'])->name('create');

    });
    
    Route::get('/', function () {
        return view('User.index');
    })->name('index');

    

    Route::middleware('auth')->group(function() {
        Route::get('/logout',[AuthController::class, 'logout'])->name('logout');

        //Profile

        Route::resource('/profile',ProfileController::class)->parameters(['profile' => 'user'])->only(['show','edit','update']);

        Route::patch('/profile/image/{user}',[ProfileController::class, 'updateImage'])->name('profile.image');

        Route::patch('/profile/password/{user}',[ProfileController::class, 'updatePassword'])->name('profile.password');

    });
});
