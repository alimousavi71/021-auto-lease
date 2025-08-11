<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class, 'index'])->name('site.index');
Route::get('/about', [WebsiteController::class, 'about'])->name('site.about');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('site.faq');

// Car routes for frontend
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{slug}', [CarController::class, 'show'])->name('cars.show');
