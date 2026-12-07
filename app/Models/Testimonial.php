<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Testimonial extends Model
{
    use HasFactory, LogsActivity;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'customer_name',
        'garment_type',
        'review',
        'photo',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('testimonial')
            ->logOnly(['customer_name', 'garment_type', 'review', 'photo'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'Menambahkan testimoni pelanggan',
                'updated' => 'Memperbarui testimoni pelanggan',
                'deleted' => 'Menghapus testimoni pelanggan',
                default => "Aktivitas {$eventName} pada testimoni",
            });
    }

    /**
     * Resolve the public URL for the optional customer photo.
     */
    public function photoUrl(): ?string
    {
        if ($this->photo === null || $this->photo === '') {
            return null;
        }

        return asset('storage/'.ltrim($this->photo, '/'));
    }
}
