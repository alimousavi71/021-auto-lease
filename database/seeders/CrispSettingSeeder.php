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
            ['value' => '']
        );
    }
}
