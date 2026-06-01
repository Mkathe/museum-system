<?php

use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\MuseumController;
use Illuminate\Support\Facades\Route;


Auth::routes();

Route::get('/', function () {
    return redirect()->route('exhibitions.index');
});

// public access: guests can only view lists
Route::get('/museums', [MuseumController::class, 'index'])->name('museums.index');
Route::get('/exhibitions', [ExhibitionController::class, 'index'])->name('exhibitions.index');

// protected access: only logged in users can manage data
Route::middleware(['auth'])->group(function () {
    Route::resource('museums', MuseumController::class)->except(['index']);
    Route::resource('exhibitions', ExhibitionController::class)->except(['index']);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
