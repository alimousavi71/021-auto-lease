<?php

namespace Database\Seeders;

use App\Enums\SettingKey;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class FooterMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add footer menu setting if it doesn't exist
        Setting::updateOrCreate(
            ['key' => SettingKey::FOOTER_MENU],
            ['value' => [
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
            ]]
        );
    }
}
