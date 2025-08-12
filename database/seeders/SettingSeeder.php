<?php

namespace Database\Seeders;

use App\Enums\SettingKey;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultSettings = [
            // Meta Site Info
            SettingKey::SITE_TITLE->value => 'Auto Lease Platform - Premium Car Rental & Leasing',
            SettingKey::SITE_DESCRIPTION->value => 'Find the perfect car for lease or rental at competitive prices. Professional auto leasing and rental platform with wide selection of vehicles.',
            SettingKey::SITE_KEYWORDS->value => 'car lease, auto rental, vehicle leasing, car rental, auto lease, luxury cars',
            SettingKey::SITE_PREVIEW_LINK->value => 'https://example.com/preview-image.jpg',

            // Listing Section
            SettingKey::LISTING_TITLE->value => 'Our Premium Vehicle Collection',

            // Service Section
            SettingKey::SERVICE_TITLE->value => 'Our Services',
            SettingKey::SERVICE_DESCRIPTION->value => 'We provide comprehensive auto leasing and rental services to meet all your transportation needs.',
            SettingKey::SERVICES->value => [
                [
                    'service_title' => 'Long-term Leasing',
                    'service_description' => 'Flexible long-term vehicle leasing options with competitive rates and comprehensive maintenance packages.',
                    'service_icon' => 'fas fa-calendar-alt',
                ],
                [
                    'service_title' => 'Short-term Rental',
                    'service_description' => 'Daily, weekly, and monthly rental options for all your temporary transportation needs.',
                    'service_icon' => 'fas fa-clock',
                ],
                [
                    'service_title' => 'Corporate Fleet',
                    'service_description' => 'Customized fleet solutions for businesses with special rates and dedicated support.',
                    'service_icon' => 'fas fa-building',
                ],
                [
                    'service_title' => 'Lease to Own',
                    'service_description' => 'Flexible lease-to-own options with the opportunity to own the vehicle at the end of the lease.',
                    'service_icon' => 'fas fa-handshake',
                ],
            ],

            // Testimonial Section
            SettingKey::TESTIMONIAL_TITLE->value => 'What Our Customers Say',
            SettingKey::TESTIMONIAL_DESCRIPTION->value => 'Read testimonials from our satisfied customers who have experienced our exceptional service.',
            SettingKey::TESTIMONIALS->value => [
                [
                    'comment' => 'Excellent service and amazing car selection. The leasing process was smooth and professional.',
                    'customer_name' => 'John Smith',
                    'customer_description' => 'Business Owner',
                    'customer_avatar' => null,
                ],
                [
                    'comment' => 'Great experience with their rental service. Clean cars and fair pricing.',
                    'customer_name' => 'Sarah Johnson',
                    'customer_description' => 'Marketing Manager',
                    'customer_avatar' => null,
                ],
                [
                    'comment' => 'I had a great experience with their rental service. Clean cars and fair pricing.',
                    'customer_name' => 'Jane Doe',
                    'customer_description' => 'Software Engineer',
                    'customer_avatar' => null,
                ],
            ],

            // Social Links & Contact
            SettingKey::SOCIAL_LINKS->value => [
                'tel' => '+1-234-567-8900',
                'email' => 'info@autolease.com',
                'address' => '123 Main Street, City, Country',
                'facebook' => 'https://facebook.com/autolease',
                'twitter' => 'https://twitter.com/autolease',
                'instagram' => 'https://instagram.com/autolease',
                'linkedin' => 'https://linkedin.com/company/autolease',
                'youtube' => 'https://youtube.com/autolease',
            ],
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
