<?php

namespace App\Services;

use App\Enums\SettingKey;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CachedSettingService
{
    private const CACHE_KEY = 'app_settings';

    private const CACHE_TTL = 3600; // 1 hour

    private ?Collection $settings = null;

    /**
     * Get all settings from cache or database
     */
    private function getSettings(): Collection
    {
        if ($this->settings === null) {
            $this->settings = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
                return Setting::all()->keyBy(fn ($setting) => $setting->key->value);
            });
        }

        return $this->settings;
    }

    /**
     * Get a specific setting value with caching
     */
    public function get(SettingKey $key, mixed $default = null): mixed
    {
        $settings = $this->getSettings();
        $setting = $settings->get($key->value);

        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value and update cache
     */
    public function set(SettingKey $key, mixed $value): void
    {
        Setting::setValue($key, $value);
        $this->clearCache();
    }

    /**
     * Get multiple settings at once
     */
    public function getMultiple(array $keys): array
    {
        $settings = $this->getSettings();
        $result = [];

        foreach ($keys as $key) {
            $keyValue = $key instanceof SettingKey ? $key->value : $key;
            $setting = $settings->get($keyValue);
            $result[$keyValue] = $setting ? $setting->value : null;
        }

        return $result;
    }

    /**
     * Get all settings as array
     */
    public function all(): array
    {
        return $this->getSettings()
            ->mapWithKeys(fn ($setting) => [$setting->key->value => $setting->value])
            ->toArray();
    }

    /**
     * Clear the settings cache
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->settings = null;
    }

    /**
     * Refresh cache with fresh data
     */
    public function refreshCache(): void
    {
        $this->clearCache();
        $this->getSettings();
    }

    // Convenience methods for common settings
    public function getSiteTitle(): string
    {
        return $this->get(SettingKey::SITE_TITLE, 'Auto Lease Platform');
    }

    public function getSiteDescription(): string
    {
        return $this->get(SettingKey::SITE_DESCRIPTION, '');
    }

    public function getSiteKeywords(): string
    {
        return $this->get(SettingKey::SITE_KEYWORDS, '');
    }

    public function getSitePreviewLink(): string
    {
        return $this->get(SettingKey::SITE_PREVIEW_LINK, '');
    }

    public function getSliderSubtitle(): string
    {
        return $this->get(SettingKey::SLIDER_SUBTITLE, 'Over 95,000 classified ads listing');
    }

    public function getSliderTitle(): string
    {
        return $this->get(SettingKey::SLIDER_TITLE, 'Find what are you looking for');
    }

    public function getSocialLinks(): array
    {
        return $this->get(SettingKey::SOCIAL_LINKS, []);
    }

    public function getListingTitle(): string
    {
        return $this->get(SettingKey::LISTING_TITLE, 'Our Premium Vehicle Collection');
    }

    public function getServiceTitle(): string
    {
        return $this->get(SettingKey::SERVICE_TITLE, 'Our Services');
    }

    public function getServiceDescription(): string
    {
        return $this->get(SettingKey::SERVICE_DESCRIPTION, '');
    }

    public function getServices(): array
    {
        return $this->get(SettingKey::SERVICES, []);
    }

    public function getTestimonialTitle(): string
    {
        return $this->get(SettingKey::TESTIMONIAL_TITLE, 'What Our Customers Say');
    }

    public function getTestimonialDescription(): string
    {
        return $this->get(SettingKey::TESTIMONIAL_DESCRIPTION, '');
    }

    public function getTestimonials(): array
    {
        return $this->get(SettingKey::TESTIMONIALS, []);
    }

    public function getCrispWebsiteId(): string
    {
        return $this->get(SettingKey::CRISP_WEBSITE_ID, '');
    }

    public function getCrispEnabled(): bool
    {
        return (bool) $this->get(SettingKey::CRISP_ENABLED, false);
    }

    public function getFooterMenu(): array
    {
        return $this->get(SettingKey::FOOTER_MENU, [
            'about' => [
                'title' => 'About 021 Auto Leasing',
                'links' => [
                    ['text' => 'About Us', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Our Story', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Careers', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'News & Press', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Investors', 'url' => '#', 'type' => 'custom'],
                ]
            ],
            'services' => [
                'title' => 'Services',
                'links' => [
                    ['text' => 'Browse Inventory', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Get Trade-in Value', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Apply for Financing', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Schedule Service', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Vehicle History', 'url' => '#', 'type' => 'custom'],
                ]
            ],
            'support' => [
                'title' => 'Support',
                'links' => [
                    ['text' => 'Help Center', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'FAQ', 'url' => '/faq', 'type' => 'custom'],
                    ['text' => 'Contact Support', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Terms & Conditions', 'url' => '#', 'type' => 'custom'],
                    ['text' => 'Privacy Policy', 'url' => '#', 'type' => 'custom'],
                ]
            ]
        ]);
    }
}
