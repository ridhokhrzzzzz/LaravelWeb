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
            ->dontSubmitEmptyLogs();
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
}
