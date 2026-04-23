<?php

use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'home'])->name('home');
Route::get('/about', [FrontController::class, 'about'])->name('about');

Route::get('/login', [FrontController::class, 'login'])->name('login');
Route::post('/login',[FrontController::class,'login_submit'])->name('login_submit');

Route::get('/register', [FrontController::class, 'register'])->name('register');
Route::post('/register_submit',[FrontController::class,'register_submit'])->name('register_submit');
Route::get('/register_verify/{token}/{email}',[FrontController::class,'register_verify'])->name('register_verify');

Route::get('/forget-password',[FrontController::class,'forget_password'])->name('forget_password');
Route::post('/forget-password',[FrontController::class,'forget_password_submit'])->name('forget_password_submit');
Route::get('/reset-password/{token}/{email}',[FrontController::class,'reset_password'])->name('reset_password');
Route::post('/reset-password/{token}/{email}',[FrontController::class,'reset_password_submit'])->name('reset_password_submit');


Route::middleware('auth')->group(function () {
  Route::get('/dashboard',[UserController::class,'dashboard'])->name('dashboard');
  Route::post('/logout',[UserController::class,'logout'])->name('logout');
});
