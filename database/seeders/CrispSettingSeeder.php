<?php

namespace Database\Seeders;

use App\Enums\SettingKey;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CrispSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add Crisp website ID setting if it doesn't exist
        Setting::updateOrCreate(
            ['key' => SettingKey::CRISP_WEBSITE_ID],
            ['value' => '38ac3621-7887-489c-9eae-56d245934e4b']
        );

        // Add Crisp enabled setting if it doesn't exist
        Setting::updateOrCreate(
            ['key' => SettingKey::CRISP_ENABLED],
            ['value' => true]
        );
    }
}
