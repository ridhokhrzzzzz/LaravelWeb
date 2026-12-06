<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    /**
     * Store a new custom site logo and remove the previous uploaded logo if present.
     */
    public function updateLogo(UploadedFile $file): Setting
    {
        $setting = Setting::query()->firstOrNew(['key' => Setting::SITE_LOGO_KEY]);

        if (is_string($setting->value) && $setting->value !== '' && Storage::disk('public')->exists($setting->value)) {
            Storage::disk('public')->delete($setting->value);
        }

        $setting->value = $file->store('logos', 'public');
        $setting->save();

        return $setting;
    }

    /**
     * Delete the custom site logo from storage and revert to the default logo.
     */
    public function deleteLogo(): void
    {
        $setting = Setting::query()->where('key', Setting::SITE_LOGO_KEY)->first();

        if ($setting === null) {
            return;
        }

        if (is_string($setting->value) && $setting->value !== '' && Storage::disk('public')->exists($setting->value)) {
            Storage::disk('public')->delete($setting->value);
        }

        $setting->update(['value' => null]);
    }
}
