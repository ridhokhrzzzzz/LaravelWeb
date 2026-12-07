<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Setting extends Model
{
    use HasFactory, LogsActivity;

    public const SITE_LOGO_KEY = 'site_logo';

    /**
     * Default boutique profile & location settings.
     *
     * @var array<string, string>
     */
    public const BOUTIQUE_DEFAULTS = [
        'boutique_address' => 'Jl. Nuri No. 6, RT.01/RW.04 (Masuk Gang Al Hanif, dekat Masjid Attaqorrub), Kel. Tugu Kecil, Kec. Prabumulih Timur, Kota Prabumulih, Sumatera Selatan 31111',
        'boutique_hours' => 'Setiap Hari (Menyesuaikan Jadwal dengan Customer melalui WhatsApp)',
        'instagram_handle' => '@alya_official29',
        'instagram_url' => 'https://www.instagram.com/alya_official29?hvrq=ZmNkMTNmcmNxOThq',
        'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=-3.427054,104.243676',
        'google_maps_embed_url' => 'https://maps.google.com/maps?q=-3.427054,104.243676&hl=id&z=16&output=embed',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('setting')
            ->logOnly(['key', 'value'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'Menyimpan pengaturan Alya',
                'updated' => 'Memperbarui pengaturan Alya',
                'deleted' => 'Menghapus pengaturan Alya',
                default => "Aktivitas {$eventName} pada pengaturan",
            });
    }

    /**
     * Resolve the active site logo URL with fallback to the default Alya logo.
     */
    public static function logoUrl(): string
    {
        $path = static::query()
            ->where('key', self::SITE_LOGO_KEY)
            ->value('value');

        if (is_string($path) && $path !== '') {
            return asset('storage/'.ltrim($path, '/'));
        }

        return asset('images/logo-alya.png');
    }

    /**
     * Determine whether a custom uploaded logo is currently active.
     */
    public static function hasCustomLogo(): bool
    {
        $path = static::query()
            ->where('key', self::SITE_LOGO_KEY)
            ->value('value');

        return is_string($path) && $path !== '';
    }

    /**
     * Resolve the boutique profile and location settings with defaults.
     *
     * @return array<string, string>
     */
    public static function boutiqueProfile(): array
    {
        $stored = static::query()
            ->whereIn('key', array_keys(self::BOUTIQUE_DEFAULTS))
            ->pluck('value', 'key')
            ->all();

        $profile = [];
        foreach (self::BOUTIQUE_DEFAULTS as $key => $default) {
            $value = $stored[$key] ?? null;
            $profile[$key] = (is_string($value) && trim($value) !== '') ? $value : $default;
        }

        return $profile;
    }
}
