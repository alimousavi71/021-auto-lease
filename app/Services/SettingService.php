<?php

namespace App\Services;

use App\Enums\SettingKey;
use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingService
{
    /**
     * Get a setting value by key with optional default.
     */
    public function get(SettingKey $key, mixed $default = null): mixed
    {
        return Setting::getValue($key, $default);
    }

    /**
     * Set a setting value by key.
     */
    public function set(SettingKey $key, mixed $value): void
    {
        Setting::setValue($key, $value);
    }

    /**
     * Get multiple settings by keys.
     */
    public function getMultiple(array $keys): Collection
    {
        return Setting::whereIn('key', $keys)->get();
    }

    /**
     * Get all settings as a collection.
     */
    public function all(): Collection
    {
        return Setting::all();
    }

    /**
     * Get all settings as a key-value array.
     */
    public function allAsArray(): array
    {
        return Setting::getAllSettings();
    }

    /**
     * Set multiple settings at once.
     */
    public function setMultiple(array $settings): void
    {
        foreach ($settings as $key => $value) {
            if ($key instanceof SettingKey) {
                $this->set($key, $value);
            } elseif (is_string($key)) {
                $enumKey = SettingKey::from($key);
                $this->set($enumKey, $value);
            }
        }
    }

    /**
     * Check if a setting exists.
     */
    public function exists(SettingKey $key): bool
    {
        return Setting::where('key', $key)->exists();
    }

    /**
     * Delete a setting.
     */
    public function delete(SettingKey $key): bool
    {
        return Setting::where('key', $key)->delete();
    }

    /**
     * Get settings by category (based on key prefix).
     * For example, get all 'theme_' or 'seo_' related settings.
     */
    public function getByCategory(string $category): Collection
    {
        return Setting::where('key', 'like', $category . '%')->get();
    }
}
