<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/hello', function () {
    return "Hello Laravel!";
});

Route::get('/about', function () {
    return "Nama: Hasan Huzaifi - NIM: 245150700111003";
});

Route::get('/home', [HomeController::class, 'index']);