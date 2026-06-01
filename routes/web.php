<?php

use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\MuseumController;
use Illuminate\Support\Facades\Route;


Auth::routes();

Route::get('/', function () {
    return redirect()->route('exhibitions.index');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('museums', MuseumController::class);
    Route::resource('exhibitions', ExhibitionController::class);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');
