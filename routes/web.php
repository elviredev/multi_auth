<?php

use App\Http\Controllers\Front\FrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'home'])->name('home');
Route::get('/about', [FrontController::class, 'about'])->name('about');

Route::get('/login', [FrontController::class, 'login'])->name('login');
Route::get('/register', [FrontController::class, 'register'])->name('register');
Route::get('/forget-password', [FrontController::class, 'forget_password'])->name('forget_password');
Route::get('/reset-password', [FrontController::class, 'reset_password'])->name('reset_password');