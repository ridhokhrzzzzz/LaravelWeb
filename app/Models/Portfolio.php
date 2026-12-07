<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Portfolio extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'title',
        'fabric_type',
        'description',
        'image',
        'is_featured',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('portfolio')
            ->logOnly(['category_id', 'title', 'fabric_type', 'description', 'image', 'is_featured'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName): string => match ($eventName) {
                'created' => 'Menambahkan karya portofolio',
                'updated' => 'Memperbarui karya portofolio',
                'deleted' => 'Menghapus karya portofolio',
                'restored' => 'Memulihkan karya portofolio',
                default => "Aktivitas {$eventName} pada portofolio",
            });
    }

    /**
     * Get the category that owns this portfolio item.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope a query to only include featured portfolios.
     *
     * @param  Builder<Portfolio>  $query
     * @return Builder<Portfolio>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Resolve the public URL for the stored garment image.
     */
    public function imageUrl(): string
    {
        $path = ltrim($this->image, '/');

        return asset('storage/'.$path);
    }

    public const DEFAULT_WHATSAPP_NUMBER = '6288286492777';

    /**
     * Resolve and sanitize the configured WhatsApp number into digits only.
     */
    public static function resolvedWhatsappNumber(): string
    {
        $cleaned = preg_replace('/\D+/', '', (string) config('atelier.whatsapp_number'));

        return ($cleaned !== null && $cleaned !== '') ? $cleaned : self::DEFAULT_WHATSAPP_NUMBER;
    }

    /**
     * Build a valid wa.me link with a pre-filled UTF-8 message.
     */
    public static function whatsappLink(string $message): string
    {
        return 'https://wa.me/'.static::resolvedWhatsappNumber().'?text='.rawurlencode($message);
    }

    /**
     * Build a pre-filled WhatsApp consultation URL for this garment.
     */
    public function whatsappUrl(?string $detailUrl = null): string
    {
        $categoryName = $this->category?->name ?? 'Jahit Custom';

        $lines = [
            'Halo '.config('atelier.brand_name').', saya tertarik memesan jahit custom seperti karya berikut:',
            '',
            '*Judul Karya:* '.$this->title,
            '*Kategori:* '.$categoryName,
            '*Jenis Kain:* '.$this->fabric_type,
        ];

        if ($detailUrl !== null && $detailUrl !== '') {
            $lines[] = '*Tautan Referensi:* '.$detailUrl;
        }

        $lines[] = '';
        $lines[] = 'Mohon informasi estimasi pengerjaan, pilihan bahan, dan jadwal konsultasi pengukuran. Terima kasih.';

        return static::whatsappLink(implode("\n", $lines));
    }
}
