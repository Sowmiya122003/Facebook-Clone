<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Usercontroller;
use App\Http\Controllers\AuthController;
// Route::get('/', function () {
//     return view('welcome');
// });


Route::middleware('auth')->group(function () {  #checks whether the user is logged in or not


    Route::resource('post',PostController::class);
    Route::resource('user', Usercontroller::class);  #return to the all resource method  of Usercontroller.php
    Route::get("/logout", [AuthController::class, 'logout'])->name('auth.logout');
    });

    Route::get("/", [AuthController::class, 'login'])->name('auth.login');

    Route::prefix('auth')->group(function () {     #prefix as 'auth' for below route

    Route::get('/signup', [AuthController::class, 'register'])->name('user.register');  #if method is get, url name 'signup' it will go to the register method in AuthController it displays the signup form
    Route::POST('/signup-attempt', [AuthController::class, 'registerAttempt'])->name('user.register.attempt'); #if method is post it will take the request to the registerAttempt method Authcontroller
    Route::get("/login", [AuthController::class, 'login'])->name('auth.login'); #it will display the login form
    Route::POST('/login-attempt', [AuthController::class, 'loginAttempt'])->name('auth.attempt'); #it will take the request to the loginattempt method to authenticate the user login details
    Route::get('/forgot-password',[AuthController::class,'passwordResetForm'])->name('password-rest-form');
    Route::POST('/password_reset',[AuthController::class,'emailVerification'])->name('mailverification');
    Route::get("password/reset/{token}",[AuthController::class,'showResetForm'])->name('password.reset');
    Route::POST('password-update',[AuthController::class,'passwordUpdate'])->name('password.update');
});

// Route::get('/dashboard',[AuthController::class,'dashboard'])->name('dashboard');
