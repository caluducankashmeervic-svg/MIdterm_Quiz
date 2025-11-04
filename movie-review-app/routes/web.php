<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Redirect root to movies index
Route::get('/', function () {
    return redirect()->route('movies.index');
});

// Movie resource routes
Route::resource('movies', MovieController::class);

// Review routes
Route::post('movies/{movie}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
