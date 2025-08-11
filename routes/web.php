<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class, 'index'])->name('site.index');
Route::get('/about', [WebsiteController::class, 'about'])->name('site.about');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('site.faq');

// Car routes
Route::prefix('api/cars')->group(function () {
    Route::get('/', [CarController::class, 'index'])->name('cars.index');
    Route::get('/featured', [CarController::class, 'featured'])->name('cars.featured');
    Route::get('/search', [CarController::class, 'search'])->name('cars.search');
    Route::get('/features', [CarController::class, 'features'])->name('cars.features');
    Route::get('/{id}', [CarController::class, 'show'])->name('cars.show');
});
