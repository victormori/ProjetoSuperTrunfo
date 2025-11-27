<?php

use App\Http\Controllers\CardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware('auth')->group(function() {
    Route::get('/card/create', [CardController::class, 'create'])
    ->name('card.create');
    Route::post('/card/create', [CardController::class, 'store']);
    Route::get('/cards', [CardController::class, 'index'])
    ->name('cards');
});