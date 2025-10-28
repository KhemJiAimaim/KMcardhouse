<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEnd\IndexController;
use App\Http\Controllers\FrontEnd\CardAllController;

Route::get('/', [IndexController::class , 'index']);

Route::get('/card_type',[CardAllController::class , 'index'])->name('card_type');

// Route::get('/card_type/{id}',[CardAllController::class , 'index'])->name('card_type');
Route::get('/card_online',[IndexController::class , 'CardOnline'])->name('card_online');
Route::get('/souvenirs',[CardAllController::class , 'Souvenirs'])->name('souvenirs');
Route::get('/order_print',[IndexController::class , 'OrderPrint'])->name('order_print');
Route::get('/about_us',[IndexController::class , 'AboutUs'])->name('about_us');

