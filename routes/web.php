<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


//halaman utama langsung ke login
Route::get('/',[AuthController::class,'show_Login'])->name('login');
Route::post('login',[AuthController::class,'login'])->name('login.process');
Route::post('logout',[AuthController::class,'logout'])->name('logout');

//protect halaman products supaya tidk bisa di akses tana login
Route::middleware('auth')->group(function(){
    Route::resource('products',ProductController::class);
});

