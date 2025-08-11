<?php

namespace App\Http\Controllers;

use App\Services\CachedSettingService;
use Illuminate\Http\Request;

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
        return view('site.index');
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
        return view('site.faq', [
            'pageTitle' => 'Frequently Asked Questions',
            'pageDescription' => 'Find answers to commonly asked questions about our auto lease services, policies, and procedures.',
        ]);
    }
}
