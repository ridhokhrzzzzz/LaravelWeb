<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'customer_name',
        'garment_type',
        'review',
        'photo',
    ];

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

