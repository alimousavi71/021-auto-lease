<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Services\CachedSettingService;

class WebsiteController extends Controller
{
    private CachedSettingService $settingService;

    public function __construct(CachedSettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * Display the home page
     */
    public function index()
    {
        $cars = Car::with(['features', 'images'])
                   ->active()
                   ->orderBy('created_at', 'desc')
                   ->limit(12)
                   ->get();

        return view('site.index', [
            'cars' => $cars,
        ]);
    }

    /**
     * Display the about page
     */
    public function about()
    {
        return view('site.about', [
            'pageTitle' => 'About Us',
            'pageDescription' => 'Learn more about our auto lease platform and our commitment to providing the best automotive services.',
        ]);
    }

    /**
     * Display the FAQ page
     */
    public function faq()
    {
        $categories = \App\Models\FaqCategory::where('is_active', true)
            ->with(['activeFaqs'])
            ->orderBy('order')
            ->get();

        return view('site.faq', [
            'pageTitle' => 'Frequently Asked Questions',
            'pageDescription' => 'Find answers to commonly asked questions about our auto lease services, policies, and procedures.',
            'categories' => $categories,
        ]);
    }
}
