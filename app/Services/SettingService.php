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

    /**
     * Retrieve the current boutique profile settings.
     *
     * @return array<string, string>
     */
    public function getBoutiqueProfile(): array
    {
        return Setting::boutiqueProfile();
    }

    /**
     * Update boutique profile and location settings, extracting iframe src if needed.
     *
     * @param  array<string, string>  $data
     */
    public function updateBoutiqueProfile(array $data): void
    {
        if (isset($data['google_maps_embed_url'])) {
            $data['google_maps_embed_url'] = $this->extractEmbedSrc($data['google_maps_embed_url']);
        }

        foreach (array_keys(Setting::BOUTIQUE_DEFAULTS) as $key) {
            if (! array_key_exists($key, $data)) {
                continue;
            }

            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => trim((string) $data[$key])]
            );
        }
    }

    /**
     * Extract the src URL when an admin pastes a full <iframe> embed snippet.
     */
    private function extractEmbedSrc(string $input): string
    {
        $trimmed = trim($input);

        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $trimmed, $matches) === 1) {
            return trim($matches[1]);
        }

        return $trimmed;
    }
}
