<?php

namespace App\Models;

use App\Enums\SettingKey;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'key' => SettingKey::class,
        'value' => 'json',
    ];

    /**
     * Get a setting value by key.
     */
    public static function getValue(SettingKey $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();

        return $setting?->value ?? $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function setValue(SettingKey $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get all settings as a key-value array.
     */
    public static function getAllSettings(): array
    {
        return static::all()
            ->mapWithKeys(fn ($setting) => [$setting->key->value => $setting->value])
            ->toArray();
    }

    /**
     * Helper method to get social links.
     */
    public static function getSocialLinks(): array
    {
        return static::getValue(SettingKey::SOCIAL_LINKS, []);
    }

    /**
     * Helper method to get site title.
     */
    public static function getSiteTitle(): string
    {
        return static::getValue(SettingKey::SITE_TITLE, 'Auto Lease Platform');
    }

    /**
     * Helper method to get site description.
     */
    public static function getSiteDescription(): string
    {
        return static::getValue(SettingKey::SITE_DESCRIPTION, '');
    }

    /**
     * Helper method to get site keywords.
     */
    public static function getSiteKeywords(): string
    {
        return static::getValue(SettingKey::SITE_KEYWORDS, '');
    }

    /**
     * Helper method to get site preview link.
     */
    public static function getSitePreviewLink(): string
    {
        return static::getValue(SettingKey::SITE_PREVIEW_LINK, '');
    }

    /**
     * Helper method to get listing title.
     */
    public static function getListingTitle(): string
    {
        return static::getValue(SettingKey::LISTING_TITLE, 'Our Premium Vehicle Collection');
    }

    /**
     * Helper method to get service title.
     */
    public static function getServiceTitle(): string
    {
        return static::getValue(SettingKey::SERVICE_TITLE, 'Our Services');
    }

    /**
     * Helper method to get service description.
     */
    public static function getServiceDescription(): string
    {
        return static::getValue(SettingKey::SERVICE_DESCRIPTION, '');
    }

    /**
     * Helper method to get testimonial title.
     */
    public static function getTestimonialTitle(): string
    {
        return static::getValue(SettingKey::TESTIMONIAL_TITLE, 'What Our Customers Say');
    }

    /**
     * Helper method to get testimonial description.
     */
    public static function getTestimonialDescription(): string
    {
        return static::getValue(SettingKey::TESTIMONIAL_DESCRIPTION, '');
    }

    /**
     * Helper method to get Crisp website ID.
     */
    public static function getCrispWebsiteId(): string
    {
        return static::getValue(SettingKey::CRISP_WEBSITE_ID, '');
    }
}
