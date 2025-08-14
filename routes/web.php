<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CreditApplicationController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\FreeQuoteRequestController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class, 'index'])->name('site.index');
Route::get('/about', [WebsiteController::class, 'about'])->name('site.about');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('site.faq');
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('site.testimonials');

// Page routes - this should be placed before other routes to avoid conflicts
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show')->where('slug', '^(?!admin|cars|credit-application|free-quote-request|testimonials|refresh-captcha).*$');

// Car routes for frontend
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{slug}', [CarController::class, 'show'])->name('cars.show');

// Credit Application routes
Route::get('/credit-application', [CreditApplicationController::class, 'index'])->name('credit-application.index');
Route::post('/credit-application', [CreditApplicationController::class, 'store'])->name('credit-application.store');

// Free Quote Request routes
Route::get('/free-quote-request', [FreeQuoteRequestController::class, 'index'])->name('free-quote-request.index');
Route::post('/free-quote-request', [FreeQuoteRequestController::class, 'store'])->name('free-quote-request.store');

// Protected routes for file downloads (requires authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/files/download/credit-application', [FileDownloadController::class, 'downloadCreditApplicationFile'])->name('credit-application.download');
});

// CAPTCHA refresh route
Route::get('/refresh-captcha', function () {
    return response()->json(['captcha_img' => captcha_img('clean')]);
})->name('refresh-captcha');
