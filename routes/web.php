<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CreditApplicationController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class, 'index'])->name('site.index');
Route::get('/about', [WebsiteController::class, 'about'])->name('site.about');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('site.faq');

// Car routes for frontend
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{slug}', [CarController::class, 'show'])->name('cars.show');

// Credit Application routes
Route::get('/credit-application', [CreditApplicationController::class, 'index'])->name('credit-application.index');
Route::post('/credit-application', [CreditApplicationController::class, 'store'])->name('credit-application.store');

// Protected routes for file downloads (requires authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/files/download/credit-application', [FileDownloadController::class, 'downloadCreditApplicationFile'])->name('credit-application.download');
});

// CAPTCHA refresh route
Route::get('/refresh-captcha', function () {
    return response()->json(['captcha_img' => captcha_img('clean')]);
})->name('refresh-captcha');
