<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tarifs', [HomeController::class, 'tarifs'])->name('tarifs');
Route::get('/realisations', [HomeController::class, 'realisations'])->name('realisations');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');


Route::get('/login', function () {
    return "login page";
})->name('login');
