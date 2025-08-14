<?php

namespace App\Enums;

enum SettingKey: string
{
    // Meta Site Info
    case SITE_TITLE = 'site_title';
    case SITE_DESCRIPTION = 'site_description';
    case SITE_KEYWORDS = 'site_keywords';
    case SITE_PREVIEW_LINK = 'site_preview_link';

    // Slider Section
    case SLIDER_SUBTITLE = 'slider_subtitle';
    case SLIDER_TITLE = 'slider_title';

    // Listing Section
    case LISTING_TITLE = 'listing_title';

    // Service Section
    case SERVICE_TITLE = 'service_title';
    case SERVICE_DESCRIPTION = 'service_description';
    case SERVICES = 'services';

    // Testimonial Section
    case TESTIMONIAL_TITLE = 'testimonial_title';
    case TESTIMONIAL_DESCRIPTION = 'testimonial_description';
    case TESTIMONIALS = 'testimonials';

    // Social Links & Contact
    case SOCIAL_LINKS = 'social_links';

    // Third-party Integrations
    case CRISP_WEBSITE_ID = 'crisp_website_id';
    case CRISP_ENABLED = 'crisp_enabled';

    // Footer Management
    case FOOTER_MENU = 'footer_menu';

    /**
     * Get all enum values as an array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get the human-readable label for the setting key
     */
    public function label(): string
    {
        return match ($this) {
            self::SITE_TITLE => 'Site Title',
            self::SITE_DESCRIPTION => 'Site Description',
            self::SITE_KEYWORDS => 'Site Keywords',
            self::SITE_PREVIEW_LINK => 'Site Preview Link',
            self::SLIDER_SUBTITLE => 'Slider Subtitle',
            self::SLIDER_TITLE => 'Slider Title',
            self::LISTING_TITLE => 'Listing Title',
            self::SERVICE_TITLE => 'Service Title',
            self::SERVICE_DESCRIPTION => 'Service Description',
            self::SERVICES => 'Services',
            self::TESTIMONIAL_TITLE => 'Testimonial Title',
            self::TESTIMONIAL_DESCRIPTION => 'Testimonial Description',
            self::TESTIMONIALS => 'Testimonials',
            self::SOCIAL_LINKS => 'Social Links',
            self::CRISP_WEBSITE_ID => 'Crisp Website ID',
            self::CRISP_ENABLED => 'Crisp Enabled',
            self::FOOTER_MENU => 'Footer Menu',
        };
    }
}
