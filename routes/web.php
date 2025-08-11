<?php

use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class, 'index'])->name('site.index');
Route::get('/about', [WebsiteController::class, 'about'])->name('site.about');
Route::get('/faq', [WebsiteController::class, 'faq'])->name('site.faq');
