<?php

namespace App\View\Composers;

use App\Services\CachedSettingService;
use Illuminate\View\View;

class SettingsComposer
{
    public function __construct(
        private CachedSettingService $settingService
    ) {}

    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $view->with([
            'siteTitle' => $this->settingService->getSiteTitle(),
            'siteDescription' => $this->settingService->getSiteDescription(),
            'siteKeywords' => $this->settingService->getSiteKeywords(),
            'sitePreviewLink' => $this->settingService->getSitePreviewLink(),
            'sliderSubtitle' => $this->settingService->getSliderSubtitle(),
            'sliderTitle' => $this->settingService->getSliderTitle(),
            'socialLinks' => $this->settingService->getSocialLinks(),
            'listingTitle' => $this->settingService->getListingTitle(),
            'serviceTitle' => $this->settingService->getServiceTitle(),
            'serviceDescription' => $this->settingService->getServiceDescription(),
            'services' => $this->settingService->getServices(),
            'testimonialTitle' => $this->settingService->getTestimonialTitle(),
            'testimonialDescription' => $this->settingService->getTestimonialDescription(),
            'testimonials' => $this->settingService->getTestimonials(),
            'crispWebsiteId' => $this->settingService->getCrispWebsiteId(),
            'crispEnabled' => $this->settingService->getCrispEnabled(),
            'footerMenu' => $this->settingService->getFooterMenu(),
        ]);
    }
}
