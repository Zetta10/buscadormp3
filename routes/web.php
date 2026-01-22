<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;

Route::get('/', [App\Http\Controllers\SearchController::class, 'home'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
