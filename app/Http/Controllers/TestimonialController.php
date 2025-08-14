<?php

namespace App\Http\Controllers;

use App\Services\CachedSettingService;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $settingService = app(CachedSettingService::class);

        $testimonials = $settingService->getTestimonials();
        $testimonialTitle = $settingService->getTestimonialTitle();
        $testimonialDescription = $settingService->getTestimonialDescription();

        return view('site.testimonials', compact('testimonials', 'testimonialTitle', 'testimonialDescription'));
    }
}
